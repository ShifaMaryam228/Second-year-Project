<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_and_admin_login_pages_link_to_password_recovery(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('password.request'), false);

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee(route('password.request'), false);

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee(route('password.email'), false)
            ->assertSee('name="email"', false);
    }

    public function test_reset_link_request_sends_email_without_revealing_if_account_exists(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Student User',
            'email' => 'student@example.test',
            'password' => 'old-password',
            'role' => 'STUDENT',
            'status' => 'ACTIVE',
        ]);

        $knownEmailResponse = $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => $user->email]);

        $knownEmailResponse->assertRedirect(route('password.request'))
            ->assertSessionHas('status', $this->genericResetMessage());
        Notification::assertSentTo($user, ResetPassword::class);

        $unknownEmailResponse = $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'unknown@example.test']);

        $unknownEmailResponse->assertRedirect(route('password.request'))
            ->assertSessionHas('status', $this->genericResetMessage());
        Notification::assertCount(1);
    }

    public function test_reset_link_is_throttled_and_still_uses_the_generic_response(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Student User',
            'email' => 'student@example.test',
            'password' => 'old-password',
            'role' => 'STUDENT',
            'status' => 'ACTIVE',
        ]);

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('status', $this->genericResetMessage());

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('status', $this->genericResetMessage());

        Notification::assertCount(1);
    }

    public function test_valid_reset_token_updates_password_and_cannot_be_reused(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Student User',
            'email' => 'student@example.test',
            'password' => 'old-password',
            'role' => 'STUDENT',
            'status' => 'ACTIVE',
        ]);
        $user->setRememberToken('old-remember-token');
        $user->save();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect();

        $notification = Notification::sent($user, ResetPassword::class)->first();
        $this->assertNotNull($notification);

        $this->get(route('password.reset', [
            'token' => $notification->token,
            'email' => $user->email,
        ]))->assertOk()
            ->assertSee('Choose a new password')
            ->assertSee('name="token"', false);

        $this->post(route('password.update'), [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('success', 'Your password has been reset. You can now sign in with your new password.');

        $user->refresh();
        $this->assertTrue(Hash::check('new-secure-password', $user->password));
        $this->assertNotSame('old-remember-token', $user->getRememberToken());

        $this->post(route('password.update'), [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'another-password',
            'password_confirmation' => 'another-password',
        ])->assertRedirect()
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('new-secure-password', $user->fresh()->password));
    }

    public function test_expired_reset_token_is_rejected(): void
    {
        Notification::fake();
        config(['auth.passwords.users.expire' => 1]);

        $user = User::create([
            'name' => 'Student User',
            'email' => 'student@example.test',
            'password' => 'old-password',
            'role' => 'STUDENT',
            'status' => 'ACTIVE',
        ]);

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect();

        $notification = Notification::sent($user, ResetPassword::class)->first();
        $this->assertNotNull($notification);

        $this->travel(61)->minutes();

        $this->post(route('password.update'), [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])->assertRedirect()
            ->assertSessionHasErrors([
                'email' => 'This reset link is invalid or expired. Request a new one.',
            ]);

        $this->assertTrue(Hash::check('old-password', $user->fresh()->password));
    }

    private function genericResetMessage(): string
    {
        return 'If an account exists for that email, a password reset link will be sent. If you recently requested a link, wait a minute before trying again.';
    }
}

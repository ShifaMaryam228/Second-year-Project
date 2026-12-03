<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Institute;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_homepage_displays_certificate_verification(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Verify a certificate')
            ->assertSee('How it works')
            ->assertSee('WHY EDUVERIFY NEPAL?');
    }

    public function test_register_page_keeps_its_fields_in_the_shared_auth_theme(): void
    {
        $response = $this->get('/register');

        $response->assertOk()
            ->assertSee('Your hard work.')
            ->assertSee('Create your account')
            ->assertSee('name="account_type"', false)
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="institute_name"', false)
            ->assertSee('name="address"', false)
            ->assertSee('name="phone"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_login_page_only_offers_student_and_institute_roles(): void
    {
        $response = $this->get('/login');

        $response->assertOk()
            ->assertSee('value="INSTITUTE_STAFF"', false)
            ->assertSee('value="STUDENT"', false)
            ->assertDontSee('System Admin')
            ->assertDontSee('value="SYSTEM_ADMIN"', false);
    }

    public function test_system_admin_cannot_sign_in_even_with_a_direct_login_request(): void
    {
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@example.test',
            'password' => 'correct-password',
            'role' => 'SYSTEM_ADMIN',
            'status' => 'ACTIVE',
        ]);

        $response = $this->post('/login', [
            'role' => 'SYSTEM_ADMIN',
            'email' => 'admin@example.test',
            'password' => 'correct-password',
        ]);

        $response->assertRedirect()
            ->assertSessionHasErrors([
                'role' => 'System administrator sign-in is disabled.',
            ]);

        $this->assertGuest();
    }

    public function test_student_cannot_access_the_system_admin_dashboard(): void
    {
        $student = User::create([
            'name' => 'Student User',
            'email' => 'student@example.test',
            'password' => 'student-password',
            'role' => 'STUDENT',
            'status' => 'ACTIVE',
        ]);

        $response = $this->actingAs($student)->get('/admin/dashboard');

        $response->assertForbidden();
    }

    public function test_certificate_verification_requires_an_id(): void
    {
        $response = $this->post('/verify', []);

        $response->assertRedirect()
            ->assertSessionHasErrors('certificate_code');
    }

    public function test_certificate_code_verification_returns_and_logs_a_valid_record(): void
    {
        $certificate = $this->createCertificate();

        $response = $this->post('/verify', [
            'certificate_code' => $certificate->certificate_code,
            'verification_method' => 'MANUAL_ID',
        ]);

        $response->assertOk()
            ->assertSee('Certificate verified')
            ->assertSee($certificate->certificate_title)
            ->assertSee($certificate->institute->institute_name);

        $this->assertDatabaseHas('verification_logs', [
            'certificate_id' => $certificate->id,
            'verification_method' => 'MANUAL_ID',
            'result' => 'VALID',
        ]);
    }

    public function test_qr_token_verification_returns_a_revoked_result(): void
    {
        $certificate = $this->createCertificate('REVOKED');

        $response = $this->post('/verify', [
            'certificate_code' => $certificate->verification_token,
            'verification_method' => 'QR_CODE',
        ]);

        $response->assertOk()
            ->assertSee('Certificate revoked');

        $this->assertDatabaseHas('verification_logs', [
            'certificate_id' => $certificate->id,
            'verification_method' => 'QR_CODE',
            'result' => 'REVOKED',
        ]);
    }

    public function test_unknown_certificate_is_reported_and_logged(): void
    {
        $response = $this->post('/verify', [
            'certificate_code' => 'UNKNOWN-123',
            'verification_method' => 'MANUAL_ID',
        ]);

        $response->assertOk()
            ->assertSee('Certificate not found');

        $this->assertDatabaseHas('verification_logs', [
            'certificate_id' => null,
            'searched_certificate_code' => 'UNKNOWN-123',
            'result' => 'NOT_FOUND',
        ]);
    }

    private function createCertificate(string $status = 'VALID'): Certificate
    {
        $institute = Institute::create([
            'institute_name' => 'Example University',
            'email' => 'university@example.test',
            'address' => 'Kathmandu',
            'status' => 'APPROVED',
        ]);

        $issuer = User::create([
            'name' => 'Certificate Issuer',
            'email' => 'issuer@example.test',
            'password' => 'password',
            'role' => 'INSTITUTE_STAFF',
            'status' => 'ACTIVE',
        ]);

        $student = Student::create([
            'institute_id' => $institute->id,
            'student_number' => 'STU-001',
            'full_name' => 'Test Student',
            'course' => 'Bachelor of Science',
            'graduation_year' => 2024,
        ]);

        return Certificate::create([
            'student_id' => $student->id,
            'institute_id' => $institute->id,
            'issued_by_user_id' => $issuer->id,
            'certificate_code' => 'CERT-2024-001',
            'verification_token' => 'verify-token-001',
            'certificate_title' => 'Bachelor of Science',
            'graduation_year' => 2024,
            'issue_date' => '2024-06-15',
            'status' => $status,
            'source_type' => 'NEW',
        ]);
    }
}

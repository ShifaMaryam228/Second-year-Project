<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Institute;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_signs_in_through_the_separate_admin_page(): void
    {
        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@example.test',
            'password' => 'correct-password',
            'role' => 'SYSTEM_ADMIN',
            'status' => 'ACTIVE',
        ]);

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Administrator email');

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.test',
            'password' => 'correct-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_student_cannot_sign_in_on_the_admin_page_or_open_admin_routes(): void
    {
        User::create([
            'name' => 'Student User',
            'email' => 'student@example.test',
            'password' => 'correct-password',
            'role' => 'STUDENT',
            'status' => 'ACTIVE',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'student@example.test',
            'password' => 'correct-password',
        ])->assertRedirect()
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_authenticated_homepage_shows_a_link_to_the_users_dashboard(): void
    {
        $student = User::create([
            'name' => 'Student User',
            'email' => 'student@example.test',
            'password' => 'student-password',
            'role' => 'STUDENT',
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($student)
            ->get('/')
            ->assertOk()
            ->assertSee(route('student.dashboard'), false)
            ->assertDontSee(route('login'), false);
    }

    public function test_authenticated_visitors_are_redirected_to_their_dashboard_from_login(): void
    {
        $student = User::create([
            'name' => 'Student User',
            'email' => 'student@example.test',
            'password' => 'student-password',
            'role' => 'STUDENT',
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($student)
            ->get(route('login'))
            ->assertRedirect(route('student.dashboard'));

        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_inactive_admin_is_not_authenticated(): void
    {
        User::create([
            'name' => 'Inactive Administrator',
            'email' => 'inactive-admin@example.test',
            'password' => 'correct-password',
            'role' => 'SYSTEM_ADMIN',
            'status' => 'INACTIVE',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'inactive-admin@example.test',
            'password' => 'correct-password',
        ])->assertRedirect()
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_approval_activates_institute_staff_and_records_the_action(): void
    {
        $institute = $this->createInstitute('pending@example.test', 'PENDING');
        $staff = $this->createStaff($institute, 'staff@example.test', 'INACTIVE');
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.institutes.approve', $institute))
            ->assertRedirect();

        $this->assertDatabaseHas('institutes', [
            'id' => $institute->id,
            'status' => 'APPROVED',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $staff->id,
            'status' => 'ACTIVE',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'INSTITUTE_APPROVED',
            'entity_id' => $institute->id,
        ]);
    }

    public function test_admin_can_download_a_streamed_certificate_report(): void
    {
        $admin = $this->createAdmin();
        $institute = $this->createInstitute('report-school@example.test', 'APPROVED');
        $student = $this->createStudent($institute, 'report-student@example.test');
        $certificate = $this->createCertificate($institute, $student);
        $certificate->update(['certificate_title' => '=1+1']);

        $response = $this->actingAs($admin)
            ->get(route('admin.reports.certificates'));

        $response->assertDownload('certificates-report.csv')
            ->assertStreamedContent(
                "\"Certificate ID\",Title,Institute,Student,\"Graduation year\",\"Issue date\",Status\n".
                $certificate->certificate_code.",'=1+1,\"Institute report-school@example.test\",\"Test Student\",2024,2024-06-15,VALID\n"
            );
    }

    public function test_institute_staff_cannot_read_another_institutes_student_record(): void
    {
        $institute = $this->createInstitute('first@example.test', 'APPROVED');
        $otherInstitute = $this->createInstitute('other@example.test', 'APPROVED');
        $staff = $this->createStaff($institute, 'staff@example.test');
        $student = $this->createStudent($otherInstitute, 'other-student@example.test');

        $this->actingAs($staff)
            ->get(route('institute.students.edit', $student))
            ->assertNotFound();
    }

    public function test_institute_cannot_issue_a_certificate_for_another_institutes_student(): void
    {
        $institute = $this->createInstitute('issuer@example.test', 'APPROVED');
        $otherInstitute = $this->createInstitute('other-school@example.test', 'APPROVED');
        $staff = $this->createStaff($institute, 'issuer-staff@example.test');
        $student = $this->createStudent($otherInstitute, 'other-student@example.test');

        $this->actingAs($staff)
            ->post(route('institute.certificates.store'), [
                'student_id' => $student->id,
                'certificate_title' => 'Bachelor of Science',
                'issue_date' => today()->toDateString(),
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('certificates', 0);
    }

    public function test_institute_can_issue_and_revoke_its_certificate(): void
    {
        $institute = $this->createInstitute('issuer@example.test', 'APPROVED');
        $staff = $this->createStaff($institute, 'issuer-staff@example.test');
        $student = $this->createStudent($institute, 'student@example.test');

        $this->actingAs($staff)
            ->post(route('institute.certificates.store'), [
                'student_id' => $student->id,
                'certificate_title' => 'Bachelor of Science',
                'issue_date' => today()->toDateString(),
            ])
            ->assertRedirect(route('institute.certificates.index'));

        $certificate = Certificate::where('student_id', $student->id)->firstOrFail();

        $this->assertDatabaseHas('certificates', [
            'id' => $certificate->id,
            'institute_id' => $institute->id,
            'issued_by_user_id' => $staff->id,
            'status' => 'VALID',
        ]);

        $this->post(route('institute.certificates.revoke', $certificate))
            ->assertRedirect();

        $this->assertDatabaseHas('certificates', [
            'id' => $certificate->id,
            'status' => 'REVOKED',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $staff->id,
            'action' => 'CERTIFICATE_REVOKED',
            'entity_id' => $certificate->id,
        ]);
    }

    public function test_student_claim_code_links_only_matching_account_and_is_single_use(): void
    {
        $institute = $this->createInstitute('school@example.test', 'APPROVED');
        $student = $this->createStudent($institute, 'student@example.test', hash('sha256', 'one-time-code'));
        $user = User::create([
            'name' => 'Student Account',
            'email' => 'student@example.test',
            'password' => 'student-password',
            'role' => 'STUDENT',
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($user)
            ->post(route('student.claim'), ['claim_code' => 'one-time-code'])
            ->assertRedirect(route('student.dashboard'));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'user_id' => $user->id,
            'claim_token' => null,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'STUDENT_RECORD_CLAIMED',
            'entity_id' => $student->id,
        ]);

        $this->post(route('student.claim'), ['claim_code' => 'one-time-code'])
            ->assertRedirect()
            ->assertSessionHasErrors('claim_code');
    }

    public function test_student_cannot_claim_a_record_with_a_different_email(): void
    {
        $institute = $this->createInstitute('school@example.test', 'APPROVED');
        $student = $this->createStudent($institute, 'record-owner@example.test', hash('sha256', 'one-time-code'));
        $user = User::create([
            'name' => 'Different Account',
            'email' => 'different@example.test',
            'password' => 'student-password',
            'role' => 'STUDENT',
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($user)
            ->post(route('student.claim'), ['claim_code' => 'one-time-code'])
            ->assertRedirect()
            ->assertSessionHasErrors('claim_code');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'user_id' => null,
            'claim_token' => hash('sha256', 'one-time-code'),
        ]);
        $this->assertDatabaseMissing('audit_logs', [
            'action' => 'STUDENT_RECORD_CLAIMED',
            'entity_id' => $student->id,
        ]);
    }

    public function test_student_cannot_view_another_students_certificate(): void
    {
        $institute = $this->createInstitute('school@example.test', 'APPROVED');
        $owner = User::create([
            'name' => 'Certificate Owner',
            'email' => 'owner@example.test',
            'password' => 'student-password',
            'role' => 'STUDENT',
            'status' => 'ACTIVE',
        ]);
        $student = $this->createStudent($institute, 'owner@example.test');
        $student->update(['user_id' => $owner->id]);
        $otherUser = User::create([
            'name' => 'Other Student',
            'email' => 'other@example.test',
            'password' => 'student-password',
            'role' => 'STUDENT',
            'status' => 'ACTIVE',
        ]);
        $otherStudent = $this->createStudent($institute, 'other@example.test');
        $otherStudent->update(['user_id' => $otherUser->id]);
        $certificate = $this->createCertificate($institute, $otherStudent);

        $this->actingAs($owner)
            ->get(route('student.certificates.show', $certificate))
            ->assertNotFound();
    }

    public function test_inactive_users_cannot_continue_using_dashboard_sessions(): void
    {
        $institute = $this->createInstitute('school@example.test', 'APPROVED');
        $staff = $this->createStaff($institute, 'staff@example.test', 'INACTIVE');

        $this->actingAs($staff)
            ->get(route('institute.dashboard'))
            ->assertForbidden();
    }

    public function test_dashboard_pages_render_for_each_authorized_role(): void
    {
        $admin = $this->createAdmin();

        foreach ([
            'admin.dashboard',
            'admin.institutes.index',
            'admin.users.index',
            'admin.activity',
            'admin.audit-logs',
            'admin.reports',
            'admin.settings',
        ] as $routeName) {
            $this->actingAs($admin)->get(route($routeName))->assertOk();
        }

        $institute = $this->createInstitute('school@example.test', 'APPROVED');
        $staff = $this->createStaff($institute, 'staff@example.test');

        foreach ([
            'institute.dashboard',
            'institute.students.index',
            'institute.certificates.index',
            'institute.certificates.create',
            'institute.verifications',
            'institute.settings',
        ] as $routeName) {
            $this->actingAs($staff)->get(route($routeName))->assertOk();
        }

        $student = User::create([
            'name' => 'Student Account',
            'email' => 'student@example.test',
            'password' => 'student-password',
            'role' => 'STUDENT',
            'status' => 'ACTIVE',
        ]);

        foreach (['student.dashboard', 'student.certificates', 'student.profile'] as $routeName) {
            $this->actingAs($student)->get(route($routeName))->assertOk();
        }
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'System Administrator',
            'email' => 'admin@example.test',
            'password' => 'admin-password',
            'role' => 'SYSTEM_ADMIN',
            'status' => 'ACTIVE',
        ]);
    }

    private function createInstitute(string $email, string $status): Institute
    {
        return Institute::create([
            'institute_name' => 'Institute '.$email,
            'email' => $email,
            'address' => 'Kathmandu',
            'status' => $status,
            'submitted_at' => now(),
        ]);
    }

    private function createStaff(Institute $institute, string $email, string $status = 'ACTIVE'): User
    {
        return User::create([
            'name' => 'Institute Staff',
            'email' => $email,
            'password' => 'staff-password',
            'role' => 'INSTITUTE_STAFF',
            'status' => $status,
            'institute_id' => $institute->id,
        ]);
    }

    private function createStudent(Institute $institute, string $email, ?string $claimToken = null): Student
    {
        return Student::create([
            'institute_id' => $institute->id,
            'student_number' => 'STU-'.substr(sha1($email), 0, 8),
            'full_name' => 'Test Student',
            'email' => $email,
            'claim_token' => $claimToken,
            'course' => 'Bachelor of Science',
            'graduation_year' => 2024,
        ]);
    }

    private function createCertificate(Institute $institute, Student $student): Certificate
    {
        $issuer = $this->createStaff($institute, 'certificate-issuer@example.test');

        return Certificate::create([
            'student_id' => $student->id,
            'institute_id' => $institute->id,
            'issued_by_user_id' => $issuer->id,
            'certificate_code' => 'CERT-'.substr(sha1($student->email), 0, 12),
            'verification_token' => 'TOKEN-'.substr(sha1($student->email), 0, 16),
            'certificate_title' => 'Bachelor of Science',
            'graduation_year' => 2024,
            'issue_date' => '2024-06-15',
            'status' => 'VALID',
            'source_type' => 'NEW',
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\RequirementDocument;
use App\Models\Student;
use App\Models\StudentSubmission;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class GraduationPhase1Test extends TestCase
{
    private function makeUser(array $overrides = []): User
    {
        $user = new User(array_merge([
            'name' => 'Staff Test',
            'email' => 'staff@feb.unj.ac.id',
            'username' => 'stafftest',
            'role' => 'operator',
            'is_active' => true,
            'can_access_graduation' => false,
        ], $overrides));
        $user->id = $overrides['id'] ?? 100;

        return $user;
    }

    private function makeStudent(array $overrides = []): Student
    {
        $student = new Student(array_merge([
            'nim' => '1705621001',
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'gender' => 'L',
            'entry_type' => 'reguler',
            'must_change_password' => false,
            'is_active' => true,
            'wisuda_status' => Student::WISUDA_DRAFT,
            'ijazah_status' => Student::IJAZAH_DRAFT,
        ], $overrides));
        $student->id = $overrides['id'] ?? 500;

        return $student;
    }

    public function test_user_without_graduation_access_gets_403_on_graduation_routes(): void
    {
        $user = $this->makeUser(['can_access_graduation' => false]);

        $this->actingAs($user)
            ->get(route('graduation.dashboard'))
            ->assertForbidden();
    }

    public function test_non_admin_with_graduation_access_is_blocked_from_admin_only_master_routes(): void
    {
        $operator = $this->makeUser([
            'role' => 'operator',
            'can_access_graduation' => true,
        ]);

        foreach (['graduation.study-programs.index', 'graduation.documents.index'] as $routeName) {
            $this->actingAs($operator)
                ->get(route($routeName))
                ->assertRedirect(route('switcher'));

            $this->actingAs($operator)
                ->getJson(route($routeName))
                ->assertForbidden();
        }
    }

    public function test_student_guard_routes_exist_and_guest_redirects_to_student_login(): void
    {
        $this->get(route('student.dashboard'))
            ->assertRedirect(route('student.login'));
    }

    public function test_graduation_card_in_module_switcher_is_hidden_without_access_except_for_admin(): void
    {
        $operatorWithoutAccess = $this->makeUser([
            'role' => 'operator',
            'can_access_graduation' => false,
        ]);

        $operatorWithAccess = $this->makeUser([
            'role' => 'operator',
            'can_access_graduation' => true,
        ]);

        $admin = $this->makeUser([
            'role' => 'admin',
            'can_access_graduation' => false,
        ]);

        $this->actingAs($operatorWithoutAccess)
            ->get(route('switcher'))
            ->assertOk()
            ->assertDontSee('Wisuda &amp; Pengambilan Ijazah', false)
            ->assertDontSee('data-module-id="graduation"', false);

        $this->actingAs($operatorWithAccess)
            ->get(route('switcher'))
            ->assertOk()
            ->assertSee('data-module-id="graduation"', false);

        $this->actingAs($admin)
            ->get(route('switcher'))
            ->assertOk()
            ->assertSee('data-module-id="graduation"', false);
    }

    public function test_inactive_student_is_logged_out_and_blocked(): void
    {
        $student = $this->makeStudent(['is_active' => false]);

        $this->actingAs($student, 'student')
            ->get(route('student.dashboard'))
            ->assertRedirect(route('student.login'))
            ->assertSessionHasErrors('nim');

        $this->assertGuest('student');
    }

    public function test_student_needing_onboarding_is_redirected_to_profile_completion(): void
    {
        $student = $this->makeStudent([
            'must_change_password' => true,
            'phone' => null,
        ]);

        $this->actingAs($student, 'student')
            ->get(route('student.dashboard'))
            ->assertRedirect(route('student.onboarding.show'));
    }

    public function test_active_onboarded_student_passes_student_middleware_stack(): void
    {
        Route::middleware(['web', 'auth:student', 'student.active', 'student.profile'])
            ->get('/_test/student-ok', fn () => response('ok', 200));

        $student = $this->makeStudent();

        $this->actingAs($student, 'student')
            ->get('/_test/student-ok')
            ->assertOk()
            ->assertSee('ok');
    }

    public function test_requirement_document_upload_and_hardcopy_requires_both_verifications(): void
    {
        $doc = new RequirementDocument([
            'submission_type' => RequirementDocument::TYPE_UPLOAD_AND_HARDCOPY,
            'condition_type' => RequirementDocument::CONDITION_ALWAYS,
            'requires_admin_signature' => false,
        ]);

        $submission = new StudentSubmission([
            'softcopy_status' => StudentSubmission::SOFTCOPY_APPROVED,
            'hardcopy_status' => StudentSubmission::HARDCOPY_NOT_SUBMITTED,
            'is_signed' => false,
        ]);

        $this->assertFalse($submission->isFullyApproved($doc));

        $submission->hardcopy_status = StudentSubmission::HARDCOPY_APPROVED;
        $this->assertTrue($submission->isFullyApproved($doc));
    }

    public function test_requirement_document_with_admin_signature_requires_signed_flag(): void
    {
        $doc = new RequirementDocument([
            'submission_type' => RequirementDocument::TYPE_UPLOAD_ONLY,
            'condition_type' => RequirementDocument::CONDITION_ALWAYS,
            'requires_admin_signature' => true,
        ]);

        $submission = new StudentSubmission([
            'softcopy_status' => StudentSubmission::SOFTCOPY_APPROVED,
            'is_signed' => false,
        ]);

        $this->assertFalse($submission->isFullyApproved($doc));

        $submission->is_signed = true;
        $this->assertTrue($submission->isFullyApproved($doc));
    }

    public function test_rpl_condition_only_applies_to_rpl_or_transfer_students(): void
    {
        $doc = new RequirementDocument([
            'condition_type' => RequirementDocument::CONDITION_RPL_ONLY,
        ]);

        $reguler = $this->makeStudent(['entry_type' => 'reguler']);
        $rpl = $this->makeStudent(['entry_type' => 'rpl']);
        $pindahan = $this->makeStudent(['entry_type' => 'pindahan']);

        $this->assertFalse($doc->isApplicableFor($reguler));
        $this->assertTrue($doc->isApplicableFor($rpl));
        $this->assertTrue($doc->isApplicableFor($pindahan));
    }
}

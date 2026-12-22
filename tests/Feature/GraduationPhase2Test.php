<?php

namespace Tests\Feature;

use App\Exports\StudentImportTemplateExport;
use App\Models\Student;
use App\Models\User;
use Tests\TestCase;

class GraduationPhase2Test extends TestCase
{
    public function test_student_login_page_renders_correctly(): void
    {
        $this->get(route('student.login'))
            ->assertOk()
            ->assertSee('Nomor Induk Mahasiswa (NIM)')
            ->assertSee('Password');
    }

    public function test_student_import_template_has_expected_mandatory_and_optional_columns(): void
    {
        $export = new StudentImportTemplateExport();

        $this->assertSame([
            'nim',
            'nama',
            'program_studi',
            'jenjang',
            'lulusan_semester',
            'tanggal_lulus',
            'no_hp',
            'gender',
        ], $export->headings());

        $rows = $export->array();
        $this->assertNotEmpty($rows);
        $this->assertCount(8, $rows[0]);
    }

    public function test_student_onboarding_rejects_password_equal_to_nim(): void
    {
        $student = new Student([
            'nim' => '1705621001',
            'name' => 'Budi Santoso',
            'must_change_password' => true,
            'is_active' => true,
        ]);
        $student->id = 501;

        $this->actingAs($student, 'student')
            ->post(route('student.onboarding.store'), [
                'phone' => '081234567890',
                'gender' => 'L',
                'entry_type' => 'reguler',
                'password' => '1705621001',
                'password_confirmation' => '1705621001',
            ])
            ->assertSessionHasErrors('password');
    }

    public function test_student_stage_lock_and_receipt_helpers_behave_correctly(): void
    {
        $student = new Student([
            'wisuda_status' => Student::WISUDA_DRAFT,
            'ijazah_status' => Student::IJAZAH_DRAFT,
            'ijazah_receipt_code' => null,
        ]);

        $this->assertFalse($student->isWisudaLocked());
        $this->assertFalse($student->isIjazahLocked());
        $this->assertFalse($student->canDownloadIjazahReceipt());

        $student->wisuda_status = Student::WISUDA_COMPLETED;
        $this->assertTrue($student->isWisudaLocked());

        $student->ijazah_status = Student::IJAZAH_VERIFIED_DONE;
        $student->ijazah_receipt_code = 'IJZ-2026-0001';
        $this->assertTrue($student->isIjazahLocked());
        $this->assertTrue($student->canDownloadIjazahReceipt());

        $student->ijazah_status = Student::IJAZAH_PICKED_UP;
        $this->assertTrue($student->isIjazahLocked());
        $this->assertFalse($student->canDownloadIjazahReceipt());
    }

    public function test_admin_without_graduation_access_cannot_download_student_template(): void
    {
        $user = new User([
            'name' => 'Operator Biasa',
            'role' => 'operator',
            'is_active' => true,
            'can_access_graduation' => false,
        ]);
        $user->id = 200;

        $this->actingAs($user)
            ->get(route('graduation.students.template'))
            ->assertForbidden();
    }
}

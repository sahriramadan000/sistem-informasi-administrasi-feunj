<?php

namespace Tests\Feature;

use App\Models\GraduationPeriod;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Models\User;
use Tests\TestCase;

class GraduationStudentStageAccessTest extends TestCase
{
    private array $createdStudentIds = [];

    protected function tearDown(): void
    {
        if (!empty($this->createdStudentIds)) {
            Student::whereIn('id', $this->createdStudentIds)->delete();
        }
        parent::tearDown();
    }

    private function adminUser(): User
    {
        return User::where('role', 'admin')->firstOrFail();
    }

    private function makeStudent(string $graduationDate, bool $wisudaEnabled = true, bool $ijazahEnabled = false): Student
    {
        $period = GraduationPeriod::firstOrFail();
        $prodi = StudyProgram::firstOrFail();

        $student = Student::create([
            'nim' => '88888' . random_int(10000, 99999),
            'name' => 'Test Lulusan ' . $graduationDate,
            'phone' => '081234567890',
            'gender' => 'L',
            'entry_type' => 'reguler',
            'graduation_period_id' => $period->id,
            'study_program_id' => $prodi->id,
            'degree_level' => $prodi->degree_label,
            'graduation_date' => $graduationDate,
            'password' => bcrypt('Secret123!'),
            'must_change_password' => false,
            'is_active' => true,
            'wisuda_enabled' => $wisudaEnabled,
            'ijazah_enabled' => $ijazahEnabled,
        ]);

        $this->createdStudentIds[] = $student->id;

        return $student;
    }

    public function test_create_and_edit_pages_render_for_admin(): void
    {
        $student = $this->makeStudent('2026-08-15');

        $this->actingAs($this->adminUser())
            ->get(route('graduation.students.create'))
            ->assertOk()
            ->assertSee('Tambah Mahasiswa')
            ->assertSee('Akses Dashboard Portal Mahasiswa');

        $this->actingAs($this->adminUser())
            ->get(route('graduation.students.edit', $student))
            ->assertOk()
            ->assertSee('Edit Data Mahasiswa')
            ->assertSee($student->nim);
    }

    public function test_month_range_filter_filters_students_by_graduation_month(): void
    {
        $augStudent = $this->makeStudent('2026-08-20');
        $novStudent = $this->makeStudent('2026-11-10');

        $response = $this->actingAs($this->adminUser())
            ->get(route('graduation.students.index', [
                'graduated_month_from' => '2026-08',
                'graduated_month_to' => '2026-09',
            ]));

        $response->assertOk()
            ->assertSee($augStudent->nim)
            ->assertDontSee($novStudent->nim);

        // Flatpickr Indonesian range format ("Y-m-d sampai Y-m-d")
        $rangeResponse = $this->actingAs($this->adminUser())
            ->get(route('graduation.students.index', [
                'graduation_date_range' => '2026-08-01 sampai 2026-08-31',
            ]));

        $rangeResponse->assertOk()
            ->assertSee($augStudent->nim)
            ->assertDontSee($novStudent->nim);
    }

    public function test_bulk_stage_endpoint_toggles_wisuda_and_ijazah_for_selected_students(): void
    {
        $s1 = $this->makeStudent('2026-08-15', true, false);
        $s2 = $this->makeStudent('2026-08-18', true, false);
        $untouched = $this->makeStudent('2026-09-01', true, false);

        // Aktifkan Ijazah untuk s1 & s2
        $this->actingAs($this->adminUser())
            ->post(route('graduation.students.bulk-stage'), [
                'student_ids' => [$s1->id, $s2->id],
                'stage' => 'ijazah',
                'enabled' => 1,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertTrue($s1->fresh()->ijazah_enabled);
        $this->assertTrue($s2->fresh()->ijazah_enabled);
        $this->assertFalse($untouched->fresh()->ijazah_enabled);

        // Nonaktifkan Wisuda untuk s1
        $this->actingAs($this->adminUser())
            ->post(route('graduation.students.bulk-stage'), [
                'student_ids' => [$s1->id],
                'stage' => 'wisuda',
                'enabled' => 0,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertFalse($s1->fresh()->wisuda_enabled);
        $this->assertTrue($s2->fresh()->wisuda_enabled);
    }

    public function test_student_portal_hides_and_blocks_disabled_ijazah_stage(): void
    {
        $student = $this->makeStudent('2026-08-15', true, false);

        // Dashboard only shows Wisuda, NOT Ijazah
        $this->actingAs($student, 'student')
            ->get(route('student.dashboard'))
            ->assertOk()
            ->assertSee('Pemberkasan Wisuda')
            ->assertDontSee('Pengambilan Ijazah &amp; Transkrip', false);

        // Direct visit to /ijazah redirects back with friendly info message
        $this->actingAs($student, 'student')
            ->get(route('student.ijazah'))
            ->assertRedirect(route('student.dashboard'))
            ->assertSessionHas('info');

        // Once Admin enables ijazah_enabled, student can access /ijazah
        $student->update(['ijazah_enabled' => true]);

        $this->actingAs($student->fresh(), 'student')
            ->get(route('student.ijazah'))
            ->assertOk();
    }

    public function test_verification_queue_hides_students_whose_stage_is_disabled(): void
    {
        $student = $this->makeStudent('2026-08-15', true, false);

        // Tampil di Verifikasi Wisuda, tidak tampil di Verifikasi Ijazah
        $this->actingAs($this->adminUser())
            ->get(route('graduation.verifications.index', ['stage' => 'wisuda']))
            ->assertOk()
            ->assertSee($student->nim);

        $this->actingAs($this->adminUser())
            ->get(route('graduation.verifications.index', ['stage' => 'ijazah']))
            ->assertOk()
            ->assertDontSee($student->nim);

        // Begitu Ijazah diaktifkan, langsung muncul di Verifikasi Ijazah
        $student->update(['ijazah_enabled' => true]);

        $this->actingAs($this->adminUser())
            ->get(route('graduation.verifications.index', ['stage' => 'ijazah']))
            ->assertOk()
            ->assertSee($student->nim);
    }

    public function test_verification_queue_only_displays_active_students(): void
    {
        $activeStudent = $this->makeStudent('2026-08-20', true, true);
        $inactiveStudent = $this->makeStudent('2026-08-21', true, true);
        $inactiveStudent->update(['is_active' => false]);

        $this->actingAs($this->adminUser())
            ->get(route('graduation.verifications.index', ['stage' => 'wisuda']))
            ->assertOk()
            ->assertSee($activeStudent->nim)
            ->assertDontSee($inactiveStudent->nim)
            ->assertSee('mahasiswa aktif');

        $this->actingAs($this->adminUser())
            ->get(route('graduation.verifications.index', ['stage' => 'ijazah']))
            ->assertOk()
            ->assertSee($activeStudent->nim)
            ->assertDontSee($inactiveStudent->nim);
    }
}

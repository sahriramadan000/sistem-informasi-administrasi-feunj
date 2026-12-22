<?php

namespace App\Http\Controllers\Graduation;

use App\Exports\StudentImportTemplateExport;
use App\Http\Controllers\Controller;
use App\Imports\StudentsImport;
use App\Models\GraduationPeriod;
use App\Models\Student;
use App\Models\StudyProgram;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Manajemen Akun Mahasiswa (Import Excel, CRUD satuan, Reset Password ke NIM, Toggle Aktif).
 */
class StudentManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->canAccessGraduation()) {
                abort(403, 'Anda tidak memiliki akses ke Modul Pemberkasan Wisuda & Pengambilan Ijazah.');
            }

            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = Student::with(['studyProgram', 'graduationPeriod']);

        if ($request->filled('period_id')) {
            $query->where('graduation_period_id', $request->period_id);
        }
        if ($request->filled('study_program_id')) {
            $query->where('study_program_id', $request->study_program_id);
        }
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }
        if ($request->filled('graduation_date_range')) {
            $rawRange = trim((string) $request->graduation_date_range);
            $parts = preg_split('/\s+(?:to|sampai|s\.d\.|-)\s+/i', $rawRange);
            $startRaw = trim($parts[0] ?? '');
            $endRaw = trim($parts[1] ?? $startRaw);

            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $startRaw)) {
                $query->whereDate('graduation_date', '>=', $startRaw);
            }
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $endRaw)) {
                $query->whereDate('graduation_date', '<=', $endRaw);
            }
        }
        if ($request->filled('graduated_month_from') && preg_match('/^\d{4}-\d{2}$/', (string) $request->graduated_month_from)) {
            $fromDate = Carbon::createFromFormat('Y-m', $request->graduated_month_from)->startOfMonth()->toDateString();
            $query->whereDate('graduation_date', '>=', $fromDate);
        }
        if ($request->filled('graduated_month_to') && preg_match('/^\d{4}-\d{2}$/', (string) $request->graduated_month_to)) {
            $toDate = Carbon::createFromFormat('Y-m', $request->graduated_month_to)->endOfMonth()->toDateString();
            $query->whereDate('graduation_date', '<=', $toDate);
        }
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        $perPage = in_array((int) $request->get('per_page', 25), [25, 50, 100], true)
            ? (int) $request->get('per_page', 25)
            : 25;

        $students = $query->orderByDesc('graduation_date')->orderByDesc('id')->paginate($perPage)->withQueryString();
        $periods = GraduationPeriod::orderByDesc('is_active')->orderByDesc('id')->get();
        $programs = StudyProgram::active()->orderBy('degree_label')->orderBy('name')->get();

        $summary = [
            'total' => Student::count(),
            'wisuda_enabled' => Student::where('wisuda_enabled', true)->count(),
            'ijazah_enabled' => Student::where('ijazah_enabled', true)->count(),
        ];

        return view('graduation.students.index', compact('students', 'periods', 'programs', 'summary', 'perPage'));
    }

    public function create()
    {
        $periods = GraduationPeriod::orderByDesc('is_active')->orderByDesc('id')->get();
        $programs = StudyProgram::active()->orderBy('degree_label')->orderBy('name')->get();

        return view('graduation.students.create', compact('periods', 'programs'));
    }

    public function edit(Student $student)
    {
        $student->load(['studyProgram', 'graduationPeriod']);
        $periods = GraduationPeriod::orderByDesc('is_active')->orderByDesc('id')->get();
        $programs = StudyProgram::active()->orderBy('degree_label')->orderBy('name')->get();

        return view('graduation.students.edit', compact('student', 'periods', 'programs'));
    }

    /**
     * Aktivasi / Nonaktivasi massal tahap Pemberkasan Wisuda atau Pengambilan Ijazah
     * pada dashboard portal mahasiswa untuk daftar mahasiswa terpilih (checklist).
     */
    public function bulkStage(Request $request)
    {
        $validated = $request->validate([
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'integer|exists:students,id',
            'stage' => ['required', Rule::in(['wisuda', 'ijazah'])],
            'enabled' => 'required|boolean',
        ], [
            'student_ids.required' => 'Pilih minimal 1 mahasiswa terlebih dahulu melalui kotak centang.',
            'student_ids.min' => 'Pilih minimal 1 mahasiswa terlebih dahulu melalui kotak centang.',
        ]);

        $column = $validated['stage'] === 'ijazah' ? 'ijazah_enabled' : 'wisuda_enabled';
        $enabled = (bool) $validated['enabled'];
        $ids = array_values(array_unique($validated['student_ids']));

        $updated = Student::whereIn('id', $ids)->update([$column => $enabled]);

        AuditLogService::log('bulk_toggle_student_stage', 'Student', null, [
            'stage' => $validated['stage'],
            'enabled' => $enabled,
            'count' => $updated,
            'student_ids' => $ids,
        ]);

        $stageLabel = $validated['stage'] === 'ijazah' ? 'Pengambilan Ijazah' : 'Pemberkasan Wisuda';
        $actionLabel = $enabled ? 'diaktifkan (tampil di portal)' : 'dinonaktifkan (disembunyikan di portal)';

        return back()->with('success', "Tahap {$stageLabel} berhasil {$actionLabel} untuk {$updated} mahasiswa terpilih.");
    }

    public function downloadTemplate()
    {
        return Excel::download(
            new StudentImportTemplateExport(),
            'Template_Import_Mahasiswa_Wisuda_FEB_UNJ.xlsx'
        );
    }

    public function import(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
            'graduation_period_id' => 'nullable|exists:graduation_periods,id',
        ]);

        try {
            $import = new StudentsImport(
                $validated['graduation_period_id'] ?? null,
                auth()->id()
            );

            Excel::import($import, $request->file('file'));

            AuditLogService::log('import', 'Student', null, [
                'imported' => $import->importedCount,
                'skipped' => $import->skippedCount,
                'period_id' => $validated['graduation_period_id'] ?? null,
            ]);

            $message = "Import selesai: {$import->importedCount} mahasiswa berhasil ditambahkan";
            if ($import->skippedCount > 0) {
                $message .= ", {$import->skippedCount} baris dilewati.";
            } else {
                $message .= '.';
            }

            return redirect()
                ->route('graduation.students.index')
                ->with('success', $message)
                ->with('import_errors', $import->rowErrors);
        } catch (\Throwable $e) {
            return $this->handleError($e, 'StudentManagementController.import', 'Gagal memproses file Excel mahasiswa.');
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:30|unique:students,nim',
            'name' => 'required|string|max:150',
            'study_program_id' => 'required|exists:study_programs,id',
            'graduation_period_id' => 'required|exists:graduation_periods,id',
            'graduation_date' => 'required|date',
            'phone' => 'nullable|string|max:30',
            'gender' => ['nullable', Rule::in(['L', 'P'])],
            'entry_type' => ['nullable', Rule::in(['reguler', 'rpl', 'pindahan'])],
        ]);

        try {
            $program = StudyProgram::findOrFail($validated['study_program_id']);

            $student = Student::create([
                'nim' => trim($validated['nim']),
                'name' => trim($validated['name']),
                'study_program_id' => $program->id,
                'degree_level' => $program->degree_label,
                'graduation_period_id' => $validated['graduation_period_id'],
                'graduation_date' => $validated['graduation_date'],
                'phone' => $validated['phone'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'entry_type' => $validated['entry_type'] ?? null,
                'password' => Hash::make(trim($validated['nim'])),
                'must_change_password' => true,
                'is_active' => true,
                'wisuda_enabled' => $request->boolean('wisuda_enabled', true),
                'ijazah_enabled' => $request->boolean('ijazah_enabled', false),
                'created_by' => auth()->id(),
            ]);

            AuditLogService::log('create', 'Student', $student->id, [
                'nim' => $student->nim,
                'name' => $student->name,
            ]);

            return redirect()
                ->route('graduation.students.index')
                ->with('success', "Akun mahasiswa {$student->name} ({$student->nim}) berhasil dibuat. Password awal = NIM.");
        } catch (\Throwable $e) {
            return $this->handleError($e, 'StudentManagementController.store', 'Gagal menambahkan akun mahasiswa.');
        }
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:30', Rule::unique('students', 'nim')->ignore($student->id)],
            'name' => 'required|string|max:150',
            'study_program_id' => 'required|exists:study_programs,id',
            'graduation_period_id' => 'required|exists:graduation_periods,id',
            'graduation_date' => 'required|date',
            'phone' => 'nullable|string|max:30',
            'gender' => ['nullable', Rule::in(['L', 'P'])],
            'entry_type' => ['nullable', Rule::in(['reguler', 'rpl', 'pindahan'])],
        ]);

        try {
            $program = StudyProgram::findOrFail($validated['study_program_id']);
            $validated['degree_level'] = $program->degree_label;
            $validated['wisuda_enabled'] = $request->boolean('wisuda_enabled');
            $validated['ijazah_enabled'] = $request->boolean('ijazah_enabled');
            if ($request->has('is_active')) {
                $validated['is_active'] = $request->boolean('is_active');
            }

            $student->update($validated);

            AuditLogService::log('update', 'Student', $student->id, [
                'nim' => $student->nim,
                'name' => $student->name,
            ]);

            return redirect()
                ->route('graduation.students.index')
                ->with('success', "Data mahasiswa {$student->name} berhasil diperbarui.");
        } catch (\Throwable $e) {
            return $this->handleError($e, 'StudentManagementController.update', 'Gagal memperbarui data mahasiswa.');
        }
    }

    public function resetPassword(Student $student)
    {
        $student->update([
            'password' => Hash::make($student->nim),
            'must_change_password' => true,
        ]);

        AuditLogService::log('update', 'Student', $student->id, [
            'action' => 'reset_password_to_nim',
            'nim' => $student->nim,
        ]);

        return back()->with('success', "Password {$student->name} berhasil direset kembali ke NIM ({$student->nim}).");
    }

    public function toggleActive(Student $student)
    {
        $student->update(['is_active' => !$student->is_active]);

        AuditLogService::log('update', 'Student', $student->id, [
            'action' => 'toggle_active',
            'is_active' => $student->is_active,
        ]);

        return back()->with('success', "Status akun {$student->name} diubah menjadi " . ($student->is_active ? 'Aktif' : 'Nonaktif') . '.');
    }

    public function destroy(Student $student)
    {
        if ($student->submissions()->exists()) {
            return back()->with('error', 'Akun mahasiswa tidak dapat dihapus karena sudah memiliki berkas unggahan. Nonaktifkan akun saja.');
        }

        try {
            $label = "{$student->name} ({$student->nim})";
            $id = $student->id;
            $student->delete();

            AuditLogService::log('delete', 'Student', $id, ['label' => $label]);

            return redirect()
                ->route('graduation.students.index')
                ->with('success', "Akun mahasiswa {$label} berhasil dihapus.");
        } catch (\Throwable $e) {
            return $this->handleError($e, 'StudentManagementController.destroy', 'Gagal menghapus akun mahasiswa.');
        }
    }
}

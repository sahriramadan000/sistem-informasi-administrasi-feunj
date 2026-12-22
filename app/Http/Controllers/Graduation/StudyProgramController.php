<?php

namespace App\Http\Controllers\Graduation;

use App\Http\Controllers\Controller;
use App\Models\EducationLevel;
use App\Models\StudyProgram;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD Master Program Studi untuk Pemberkasan Wisuda & Pengambilan Ijazah.
 */
class StudyProgramController extends Controller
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
        $query = StudyProgram::with('educationLevel')->withCount('students');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('degree_label', 'like', "%{$search}%");
            });
        }

        if ($request->filled('degree_label')) {
            $query->where('degree_label', $request->degree_label);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $perPage = in_array((int) $request->get('per_page', 15), [15, 25, 50], true)
            ? (int) $request->get('per_page', 15)
            : 15;

        $programs = $query->orderBy('degree_label')->orderBy('name')->paginate($perPage)->withQueryString();
        $educationLevels = EducationLevel::orderBy('name')->get();

        return view('graduation.study_programs.index', compact('programs', 'educationLevels', 'perPage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:30|unique:study_programs,code',
            'name' => 'required|string|max:150',
            'degree_label' => 'required|string|max:20',
            'education_level_id' => 'nullable|exists:education_levels,id',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            $validated['is_active'] = $request->has('is_active');
            $program = StudyProgram::create($validated);

            AuditLogService::log('create', 'StudyProgram', $program->id, [
                'name' => $program->full_label,
            ]);

            return redirect()
                ->route('graduation.study-programs.index')
                ->with('success', "Program Studi {$program->full_label} berhasil ditambahkan.");
        } catch (\Throwable $e) {
            return $this->handleError($e, 'StudyProgramController.store', 'Gagal menambahkan program studi.');
        }
    }

    public function update(Request $request, StudyProgram $studyProgram)
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:30', Rule::unique('study_programs', 'code')->ignore($studyProgram->id)],
            'name' => 'required|string|max:150',
            'degree_label' => 'required|string|max:20',
            'education_level_id' => 'nullable|exists:education_levels,id',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            $validated['is_active'] = $request->has('is_active');
            $studyProgram->update($validated);

            AuditLogService::log('update', 'StudyProgram', $studyProgram->id, [
                'name' => $studyProgram->full_label,
            ]);

            return redirect()
                ->route('graduation.study-programs.index')
                ->with('success', "Program Studi {$studyProgram->full_label} berhasil diperbarui.");
        } catch (\Throwable $e) {
            return $this->handleError($e, 'StudyProgramController.update', 'Gagal memperbarui program studi.');
        }
    }

    public function destroy(StudyProgram $studyProgram)
    {
        if ($studyProgram->students()->exists()) {
            return back()->with('error', 'Program studi tidak dapat dihapus karena masih digunakan oleh data mahasiswa. Nonaktifkan saja.');
        }

        try {
            $label = $studyProgram->full_label;
            $id = $studyProgram->id;
            $studyProgram->delete();

            AuditLogService::log('delete', 'StudyProgram', $id, ['name' => $label]);

            return redirect()
                ->route('graduation.study-programs.index')
                ->with('success', "Program Studi {$label} berhasil dihapus.");
        } catch (\Throwable $e) {
            return $this->handleError($e, 'StudyProgramController.destroy', 'Gagal menghapus program studi.');
        }
    }
}

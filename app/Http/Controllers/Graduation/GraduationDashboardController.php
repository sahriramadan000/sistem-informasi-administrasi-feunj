<?php

namespace App\Http\Controllers\Graduation;

use App\Http\Controllers\Controller;
use App\Models\GraduationPeriod;
use App\Models\RequirementDocument;
use App\Models\Student;
use App\Models\StudentSubmission;
use App\Models\StudyProgram;
use Illuminate\Http\Request;

/**
 * Dashboard utama Modul Pemberkasan Wisuda & Pengambilan Ijazah (SIADMIN).
 * Menyajikan ringkasan operasional, pipeline 2 tahap, antrean prioritas, dan sebaran prodi.
 */
class GraduationDashboardController extends Controller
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
        $periods = GraduationPeriod::withCount('students')
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->get();

        $requestedPeriod = $request->query('period_id');
        if ($requestedPeriod === 'all') {
            $selectedPeriod = null;
        } elseif ($requestedPeriod) {
            $selectedPeriod = $periods->firstWhere('id', (int) $requestedPeriod);
        } else {
            $selectedPeriod = $periods->firstWhere('is_active', true) ?? $periods->first();
        }

        $studentScope = Student::query();
        if ($selectedPeriod) {
            $studentScope->where('graduation_period_id', $selectedPeriod->id);
        }

        $totalStudents = (clone $studentScope)->count();
        $wisudaActiveTotal = (clone $studentScope)->where('wisuda_enabled', true)->count();
        $ijazahActiveTotal = (clone $studentScope)->where('ijazah_enabled', true)->count();

        $wisudaCounts = (clone $studentScope)
            ->where('wisuda_enabled', true)
            ->selectRaw('wisuda_status, COUNT(*) as total')
            ->groupBy('wisuda_status')
            ->pluck('total', 'wisuda_status');

        $ijazahCounts = (clone $studentScope)
            ->where('ijazah_enabled', true)
            ->selectRaw('ijazah_status, COUNT(*) as total')
            ->groupBy('ijazah_status')
            ->pluck('total', 'ijazah_status');

        $wisudaPending = (int) (($wisudaCounts[Student::WISUDA_SUBMITTED] ?? 0) + ($wisudaCounts[Student::WISUDA_RESUBMITTED] ?? 0));
        $wisudaRevision = (int) ($wisudaCounts[Student::WISUDA_REVISION] ?? 0);
        $wisudaCompleted = (int) ($wisudaCounts[Student::WISUDA_COMPLETED] ?? 0);
        $wisudaDraft = (int) ($wisudaCounts[Student::WISUDA_DRAFT] ?? 0);

        $ijazahPending = (int) (($ijazahCounts[Student::IJAZAH_SUBMITTED] ?? 0) + ($ijazahCounts[Student::IJAZAH_RESUBMITTED] ?? 0));
        $ijazahRevision = (int) ($ijazahCounts[Student::IJAZAH_REVISION] ?? 0);
        $ijazahReady = (int) ($ijazahCounts[Student::IJAZAH_VERIFIED_DONE] ?? 0);
        $ijazahPickedUp = (int) ($ijazahCounts[Student::IJAZAH_PICKED_UP] ?? 0);
        $ijazahDraft = (int) ($ijazahCounts[Student::IJAZAH_DRAFT] ?? 0);

        $submissionScope = StudentSubmission::query();
        if ($selectedPeriod) {
            $submissionScope->whereHas('student', fn ($q) => $q->where('graduation_period_id', $selectedPeriod->id));
        }

        $stats = [
            'students_total' => $totalStudents,
            'students_active' => (clone $studentScope)->where('is_active', true)->count(),
            'students_onboarded' => (clone $studentScope)->whereNotNull('profile_completed_at')->count(),
            'wisuda_active_total' => $wisudaActiveTotal,
            'ijazah_active_total' => $ijazahActiveTotal,
            'wisuda_draft' => $wisudaDraft,
            'wisuda_pending' => $wisudaPending,
            'wisuda_revision' => $wisudaRevision,
            'wisuda_completed' => $wisudaCompleted,
            'ijazah_draft' => $ijazahDraft,
            'ijazah_pending' => $ijazahPending,
            'ijazah_revision' => $ijazahRevision,
            'ijazah_ready' => $ijazahReady,
            'ijazah_picked_up' => $ijazahPickedUp,
            'sync_failed' => (clone $submissionScope)->where('sync_status', StudentSubmission::SYNC_FAILED)->count(),
            'sync_pending' => (clone $submissionScope)->where('sync_status', StudentSubmission::SYNC_PENDING)->count(),
            // Master data summary
            'active_periods' => $periods->where('is_active', true)->count(),
            'study_programs' => StudyProgram::active()->count(),
            'documents_total' => RequirementDocument::active()->count(),
        ];

        // Antrean prioritas: mahasiswa yang baru unggah / perbaikan ulang di tahap Wisuda atau Ijazah yang aktif
        $pendingQuery = (clone $studentScope)->where(function ($q) {
            $q->where(function ($w) {
                $w->where('wisuda_enabled', true)
                    ->whereIn('wisuda_status', [Student::WISUDA_SUBMITTED, Student::WISUDA_RESUBMITTED]);
            })->orWhere(function ($i) {
                $i->where('ijazah_enabled', true)
                    ->whereIn('ijazah_status', [Student::IJAZAH_SUBMITTED, Student::IJAZAH_RESUBMITTED]);
            });
        });

        $stats['pending_students'] = (clone $pendingQuery)->count();

        $priorityQueue = (clone $pendingQuery)
            ->with(['studyProgram', 'graduationPeriod'])
            ->orderByDesc('updated_at')
            ->limit(6)
            ->get();

        // Sebaran & progres per Program Studi pada periode terpilih (hanya menghitung tahap yang aktif)
        $prodiRaw = (clone $studentScope)
            ->selectRaw('study_program_id, COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN wisuda_enabled = 1 THEN 1 ELSE 0 END) as wisuda_eligible')
            ->selectRaw("SUM(CASE WHEN wisuda_enabled = 1 AND wisuda_status = ? THEN 1 ELSE 0 END) as wisuda_done", [Student::WISUDA_COMPLETED])
            ->selectRaw("SUM(CASE WHEN ijazah_enabled = 1 AND ijazah_status = ? THEN 1 ELSE 0 END) as ijazah_done", [Student::IJAZAH_PICKED_UP])
            ->groupBy('study_program_id')
            ->orderByDesc('total')
            ->get();

        $prodiMap = StudyProgram::whereIn('id', $prodiRaw->pluck('study_program_id')->filter())
            ->get()
            ->keyBy('id');

        $prodiBreakdown = $prodiRaw->map(function ($row) use ($prodiMap) {
            $prodi = $prodiMap->get($row->study_program_id);
            $total = (int) $row->total;
            $wisudaEligible = (int) $row->wisuda_eligible;
            $wisudaDone = (int) $row->wisuda_done;
            $ijazahDone = (int) $row->ijazah_done;

            return [
                'name' => $prodi?->full_label ?? 'Belum ditentukan',
                'total' => $total,
                'wisuda_done' => $wisudaDone,
                'ijazah_done' => $ijazahDone,
                'wisuda_pct' => $wisudaEligible > 0 ? (int) round(($wisudaDone / $wisudaEligible) * 100) : 0,
            ];
        });

        $portalUrl = config('portal.student_domain')
            ? 'https://' . config('portal.student_domain')
            : url('/' . config('portal.student_prefix', 'portal-wisuda'));

        return view('graduation.dashboard', compact(
            'stats',
            'periods',
            'selectedPeriod',
            'priorityQueue',
            'prodiBreakdown',
            'portalUrl'
        ));
    }
}

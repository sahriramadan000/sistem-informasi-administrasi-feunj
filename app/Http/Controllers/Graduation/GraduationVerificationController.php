<?php

namespace App\Http\Controllers\Graduation;

use App\Exports\GraduationAccreditationExport;
use App\Http\Controllers\Controller;
use App\Jobs\SyncStudentSubmissionToDrive;
use App\Models\GraduationPeriod;
use App\Models\RequirementDocument;
use App\Models\Student;
use App\Models\StudentSubmission;
use App\Models\StudyProgram;
use App\Services\AuditLogService;
use App\Services\ErrorTrackingService;
use App\Services\GraduationDriveService;
use App\Services\GraduationReceiptCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Panel Verifikasi Admin SIADMIN untuk Pemberkasan Wisuda & Pengambilan Ijazah.
 * Mendukung 2 verifikasi (softcopy & hardcopy), komentar revisi, antrean review ulang,
 * finalisasi/penguncian tahap, dan konfirmasi pengambilan fisik ijazah (auto-nonaktifkan akun).
 */
class GraduationVerificationController extends Controller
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

    /**
     * Daftar antrean verifikasi mahasiswa (Tab Wisuda / Tab Pengambilan Ijazah).
     */
    public function index(Request $request)
    {
        $stage = $request->get('stage') === 'ijazah' ? 'ijazah' : 'wisuda';
        $statusColumn = $stage === 'ijazah' ? 'ijazah_status' : 'wisuda_status';
        $enabledColumn = $stage === 'ijazah' ? 'ijazah_enabled' : 'wisuda_enabled';
        $perPage = in_array((int) $request->input('per_page', 25), [25, 50, 100], true)
            ? (int) $request->input('per_page', 25)
            : 25;

        $query = Student::with(['studyProgram', 'graduationPeriod'])
            ->withCount('submissions')
            ->where('is_active', true)
            ->where($enabledColumn, true);

        if ($request->filled('period_id')) {
            $query->where('graduation_period_id', $request->period_id);
        }
        if ($request->filled('study_program_id')) {
            $query->where('study_program_id', $request->study_program_id);
        }
        if ($request->filled('status')) {
            if ($request->status === 'needs_review') {
                $query->whereIn($statusColumn, ['submitted', 'resubmitted']);
            } else {
                $query->where($statusColumn, $request->status);
            }
        }
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('ijazah_receipt_code', 'like', "%{$search}%");
            });
        }

        // Prioritaskan antrean Review Ulang & Menunggu Verifikasi di urutan atas
        $students = $query
            ->orderByRaw("CASE WHEN {$statusColumn} = 'resubmitted' THEN 0 WHEN {$statusColumn} = 'submitted' THEN 1 WHEN {$statusColumn} = 'revision_needed' THEN 2 ELSE 3 END")
            ->orderByDesc('updated_at')
            ->paginate($perPage)
            ->withQueryString();

        $periods = GraduationPeriod::orderByDesc('is_active')->orderByDesc('id')->get();
        $programs = StudyProgram::active()->orderBy('degree_label')->orderBy('name')->get();

        $counts = [
            'wisuda_review' => Student::where('is_active', true)->where('wisuda_enabled', true)->whereIn('wisuda_status', [Student::WISUDA_SUBMITTED, Student::WISUDA_RESUBMITTED])->count(),
            'ijazah_review' => Student::where('is_active', true)->where('ijazah_enabled', true)->whereIn('ijazah_status', [Student::IJAZAH_SUBMITTED, Student::IJAZAH_RESUBMITTED])->count(),
            'ijazah_ready' => Student::where('is_active', true)->where('ijazah_enabled', true)->where('ijazah_status', Student::IJAZAH_VERIFIED_DONE)->count(),
            'pending_drive' => StudentSubmission::unsyncedLocal()->count(),
        ];

        return view('graduation.verifications.index', compact(
            'stage',
            'students',
            'periods',
            'programs',
            'counts',
            'perPage'
        ));
    }

    /**
     * Halaman review detail berkas 1 mahasiswa (split-screen preview + aksi verifikasi).
     */
    public function show(Student $student, Request $request)
    {
        $stage = $request->get('stage') === 'ijazah' ? 'ijazah' : 'wisuda';
        $student->load([
            'studyProgram',
            'graduationPeriod',
            'wisudaFinalizer',
            'ijazahFinalizer',
            'ijazahHandoverBy',
        ]);

        $documents = $this->getApplicableDocuments($student, $stage);
        $submissions = $student->submissions()
            ->with(['softcopyVerifier', 'hardcopyVerifier', 'signer', 'signatory'])
            ->get()
            ->keyBy('requirement_document_id');

        $allMandatoryApproved = $this->areAllMandatoryApproved($student, $documents, $submissions);

        return view('graduation.verifications.show', compact(
            'student',
            'stage',
            'documents',
            'submissions',
            'allMandatoryApproved'
        ));
    }

    /**
     * Verifikasi Softcopy (File Upload): Sesuai / Tidak Sesuai + Komentar.
     */
    public function verifySoftcopy(Request $request, StudentSubmission $submission)
    {
        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'revision_needed'])],
            'note' => 'nullable|string|max:1000',
        ]);

        if ($validated['decision'] === 'revision_needed' && empty(trim((string) ($validated['note'] ?? '')))) {
            return back()->with('error', 'Komentar alasan revisi wajib diisi jika dokumen ditandai Tidak Sesuai.');
        }

        $submission->loadMissing(['student', 'document']);

        if ($this->isDocumentLockedForStudent($submission->student, $submission->document)) {
            return back()->with('error', "Tahap untuk \"{$submission->document->name}\" sudah difinalisasi (terkunci) sehingga status berkas tidak dapat diubah.");
        }

        if ($submission->softcopy_status === StudentSubmission::SOFTCOPY_APPROVED) {
            return back()->with('info', "Softcopy \"{$submission->document->name}\" sudah disetujui. Gunakan tombol Buka Verifikasi terlebih dahulu jika ingin menilai ulang.");
        }

        $submission->update([
            'softcopy_status' => $validated['decision'],
            'softcopy_note' => $validated['decision'] === 'revision_needed' ? trim($validated['note']) : null,
            'softcopy_verified_by' => auth()->id(),
            'softcopy_verified_at' => now(),
        ]);

        $this->recalculateStageStatuses($submission->student);

        AuditLogService::log('verify_softcopy', 'StudentSubmission', $submission->id, [
            'student_nim' => $submission->student->nim,
            'document' => $submission->document->code,
            'decision' => $validated['decision'],
        ]);

        return back()->with(
            'success',
            $validated['decision'] === 'approved'
                ? "Softcopy \"{$submission->document->name}\" disetujui."
                : "Softcopy \"{$submission->document->name}\" ditandai Perlu Revisi."
        );
    }

    /**
     * Verifikasi Hardcopy (Fisik di Loket): Diterima / Perlu Perbaikan + Catatan.
     */
    public function verifyHardcopy(Request $request, Student $student, RequirementDocument $document)
    {
        if (!$document->requiresHardcopy()) {
            return back()->with('error', 'Dokumen ini tidak memerlukan verifikasi hardcopy.');
        }

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'revision_needed'])],
            'note' => 'nullable|string|max:1000',
        ]);

        if ($validated['decision'] === 'revision_needed' && empty(trim((string) ($validated['note'] ?? '')))) {
            return back()->with('error', 'Catatan perbaikan wajib diisi jika hardcopy ditandai Perlu Perbaikan.');
        }

        if ($this->isDocumentLockedForStudent($student, $document)) {
            return back()->with('error', "Tahap untuk \"{$document->name}\" sudah difinalisasi (terkunci) sehingga status hardcopy tidak dapat diubah.");
        }

        $existing = StudentSubmission::where('student_id', $student->id)
            ->where('requirement_document_id', $document->id)
            ->first();

        if ($existing && $existing->hardcopy_status === StudentSubmission::HARDCOPY_APPROVED) {
            return back()->with('info', "Hardcopy \"{$document->name}\" sudah diterima. Gunakan tombol Buka Verifikasi terlebih dahulu jika ingin menilai ulang.");
        }

        $submission = StudentSubmission::updateOrCreate(
            [
                'student_id' => $student->id,
                'requirement_document_id' => $document->id,
            ],
            [
                'hardcopy_status' => $validated['decision'],
                'hardcopy_note' => $validated['decision'] === 'revision_needed' ? trim($validated['note']) : null,
                'hardcopy_verified_by' => auth()->id(),
                'hardcopy_verified_at' => now(),
            ]
        );

        $this->recalculateStageStatuses($student);

        AuditLogService::log('verify_hardcopy', 'StudentSubmission', $submission->id, [
            'student_nim' => $student->nim,
            'document' => $document->code,
            'decision' => $validated['decision'],
        ]);

        return back()->with(
            'success',
            $validated['decision'] === 'approved'
                ? "Hardcopy \"{$document->name}\" ditandai Sudah Diterima."
                : "Hardcopy \"{$document->name}\" ditandai Perlu Perbaikan."
        );
    }

    /**
     * Buka kembali (Un-verify) status persetujuan softcopy selama tahap mahasiswa belum difinalisasi.
     */
    public function unverifySoftcopy(StudentSubmission $submission)
    {
        $submission->loadMissing(['student', 'document']);
        $student = $submission->student;
        $document = $submission->document;

        if (!$student || !$document) {
            abort(404, 'Data berkas mahasiswa tidak ditemukan.');
        }

        if ($this->isDocumentLockedForStudent($student, $document)) {
            return back()->with(
                'error',
                "Tidak dapat membuka verifikasi \"{$document->name}\" karena tahap pemberkasan terkait sudah difinalisasi (terkunci)."
            );
        }

        if ($submission->softcopy_status !== StudentSubmission::SOFTCOPY_APPROVED) {
            return back()->with('info', "Softcopy \"{$document->name}\" belum berstatus disetujui.");
        }

        $hasFile = !empty($submission->local_temp_path)
            || !empty($submission->gdrive_file_id)
            || !empty($submission->gdrive_web_view_link);

        $submission->update([
            'softcopy_status' => $hasFile
                ? StudentSubmission::SOFTCOPY_PENDING
                : StudentSubmission::SOFTCOPY_NOT_UPLOADED,
            'softcopy_note' => null,
            'softcopy_verified_by' => null,
            'softcopy_verified_at' => null,
        ]);

        $this->recalculateStageStatuses($student);

        AuditLogService::log('unverify_softcopy', 'StudentSubmission', $submission->id, [
            'student_nim' => $student->nim,
            'document' => $document->code,
            'previous_status' => StudentSubmission::SOFTCOPY_APPROVED,
            'new_status' => $submission->softcopy_status,
        ]);

        return back()->with(
            'success',
            "Verifikasi softcopy \"{$document->name}\" berhasil dibuka kembali. Anda dapat menilai ulang (Setujui / Tolak Revisi)."
        );
    }

    /**
     * Buka kembali (Un-verify) status penerimaan hardcopy selama tahap mahasiswa belum difinalisasi.
     */
    public function unverifyHardcopy(Student $student, RequirementDocument $document)
    {
        if (!$document->requiresHardcopy()) {
            return back()->with('error', 'Dokumen ini tidak memerlukan verifikasi hardcopy.');
        }

        if ($this->isDocumentLockedForStudent($student, $document)) {
            return back()->with(
                'error',
                "Tidak dapat membuka verifikasi hardcopy \"{$document->name}\" karena tahap pemberkasan terkait sudah difinalisasi (terkunci)."
            );
        }

        $submission = StudentSubmission::where('student_id', $student->id)
            ->where('requirement_document_id', $document->id)
            ->first();

        if (!$submission || $submission->hardcopy_status !== StudentSubmission::HARDCOPY_APPROVED) {
            return back()->with('info', "Hardcopy \"{$document->name}\" belum berstatus diterima.");
        }

        $submission->update([
            'hardcopy_status' => StudentSubmission::HARDCOPY_NOT_SUBMITTED,
            'hardcopy_note' => null,
            'hardcopy_verified_by' => null,
            'hardcopy_verified_at' => null,
        ]);

        $this->recalculateStageStatuses($student);

        AuditLogService::log('unverify_hardcopy', 'StudentSubmission', $submission->id, [
            'student_nim' => $student->nim,
            'document' => $document->code,
            'previous_status' => StudentSubmission::HARDCOPY_APPROVED,
            'new_status' => StudentSubmission::HARDCOPY_NOT_SUBMITTED,
        ]);

        return back()->with(
            'success',
            "Verifikasi hardcopy \"{$document->name}\" berhasil dibuka kembali. Anda dapat menilai ulang berkas fisik."
        );
    }

    /**
     * Preview berkas mahasiswa oleh Admin (dari GDrive atau fallback temp lokal).
     */
    public function previewFile(StudentSubmission $submission)
    {
        if ($submission->gdrive_web_view_link && $submission->sync_status === StudentSubmission::SYNC_SYNCED) {
            return redirect()->away($submission->gdrive_web_view_link);
        }

        if ($submission->local_temp_path && Storage::disk('local')->exists($submission->local_temp_path)) {
            return Storage::disk('local')->response(
                $submission->local_temp_path,
                $submission->original_filename ?: basename($submission->local_temp_path)
            );
        }

        abort(404, 'File dokumen tidak ditemukan.');
    }

    /**
     * Cek koneksi Google Drive lalu masukkan semua berkas lokal yang masih pending/gagal ke antrean queue.
     * Tersedia di menu Verifikasi Wisuda maupun Verifikasi Ijazah.
     */
    public function syncPendingDrive(Request $request, GraduationDriveService $driveService)
    {
        $pendingSubmissions = StudentSubmission::unsyncedLocal()->orderBy('updated_at')->get();

        if ($pendingSubmissions->isEmpty()) {
            return back()->with('info', 'Semua berkas mahasiswa sudah tersinkronisasi dengan aman ke Google Drive. Tidak ada berkas lokal yang tertunda.');
        }

        // Pastikan koneksi Google Drive aman sebelum memasukkan dokumen ke queue
        $health = $driveService->checkConnection();
        if (!$health['ok']) {
            return back()->with('error', $health['message']);
        }

        $queued = 0;
        $alreadyQueued = 0;

        foreach ($pendingSubmissions as $submission) {
            $submission->update([
                'sync_status' => StudentSubmission::SYNC_PENDING,
                'sync_attempts' => 0,
                'sync_error' => null,
            ]);

            $lockKey = SyncStudentSubmissionToDrive::queueLockKey($submission->id);
            if (!Cache::add($lockKey, true, now()->addMinutes(5))) {
                $alreadyQueued++;
                continue;
            }

            SyncStudentSubmissionToDrive::dispatch($submission->id);
            $queued++;
        }

        AuditLogService::log('queue_pending_graduation_drive', 'StudentSubmission', null, [
            'queued' => $queued,
            'already_queued' => $alreadyQueued,
            'gdrive_email' => $health['email'],
            'stage' => $request->input('stage', 'wisuda'),
        ]);

        if ($queued === 0 && $alreadyQueued > 0) {
            return back()->with(
                'info',
                "Koneksi Google Drive aman ({$health['email']}). {$alreadyQueued} berkas tertunda saat ini sudah berada dalam antrean sinkronisasi."
            );
        }

        return back()->with(
            'success',
            "Koneksi Google Drive aman ({$health['email']}). {$queued} berkas yang tertunda berhasil dimasukkan ke antrean sinkronisasi otomatis."
        );
    }

    /**
     * Fallback sinkronisasi manual 1-klik ke Google Drive.
     */
    public function syncDriveNow(StudentSubmission $submission, GraduationDriveService $driveService)
    {
        try {
            $driveService->syncSubmissionFromLocal($submission);

            return back()->with('success', 'Berkas berhasil disinkronkan ke Google Drive.');
        } catch (\Throwable $e) {
            $errorId = ErrorTrackingService::logError($e, 'GraduationVerificationController.syncDriveNow', [
                'submission_id' => $submission->id,
            ]);

            return back()->with('error', "Sinkronisasi ke Google Drive belum berhasil. Silakan coba kembali beberapa saat lagi. (Kode: {$errorId})");
        }
    }

    /**
     * Verifikasi Terakhir Tahap 1: Finalisasi & Kunci Pemberkasan Wisuda.
     */
    public function finalizeWisuda(Student $student)
    {
        if ($student->isWisudaLocked()) {
            return back()->with('info', 'Pemberkasan Wisuda mahasiswa ini sudah disahkan sebelumnya.');
        }

        $documents = $this->getApplicableDocuments($student, RequirementDocument::STAGE_WISUDA);
        $submissions = $student->submissions()->get()->keyBy('requirement_document_id');

        if (!$this->areAllMandatoryApproved($student, $documents, $submissions)) {
            return back()->with('error', 'Belum dapat difinalisasi: masih ada dokumen wajib Wisuda yang belum disetujui (atau belum di-TTD admin).');
        }

        $student->update([
            'wisuda_status' => Student::WISUDA_COMPLETED,
            'wisuda_finalized_at' => now(),
            'wisuda_finalized_by' => auth()->id(),
        ]);

        AuditLogService::log('finalize_wisuda', 'Student', $student->id, [
            'nim' => $student->nim,
            'name' => $student->name,
        ]);

        return back()->with('success', "Pemberkasan Wisuda {$student->name} resmi disahkan & dikunci (Selesai).");
    }

    /**
     * Verifikasi Terakhir Tahap 2: Finalisasi Berkas Pengambilan Ijazah + Terbitkan Kode Tanda Terima Digital.
     */
    public function finalizeIjazah(Student $student)
    {
        if ($student->isIjazahLocked()) {
            return back()->with('info', 'Berkas Pengambilan Ijazah mahasiswa ini sudah disahkan sebelumnya.');
        }

        $documents = $this->getApplicableDocuments($student, RequirementDocument::STAGE_IJAZAH);
        $submissions = $student->submissions()->get()->keyBy('requirement_document_id');

        if (!$this->areAllMandatoryApproved($student, $documents, $submissions)) {
            return back()->with('error', 'Belum dapat difinalisasi: masih ada dokumen wajib Pengambilan Ijazah yang belum disetujui.');
        }

        $finalizedAt = now();
        $receiptCode = DB::transaction(function () use ($student, $finalizedAt) {
            $lockedStudent = Student::where('id', $student->id)->lockForUpdate()->firstOrFail();
            $code = app(GraduationReceiptCodeService::class)->generateForStudent($lockedStudent, $finalizedAt);

            $lockedStudent->update([
                'ijazah_status' => Student::IJAZAH_VERIFIED_DONE,
                'ijazah_finalized_at' => $finalizedAt,
                'ijazah_finalized_by' => auth()->id(),
                'ijazah_receipt_code' => $code,
            ]);

            return $code;
        });

        $student->refresh();

        AuditLogService::log('finalize_ijazah', 'Student', $student->id, [
            'nim' => $student->nim,
            'receipt_code' => $receiptCode,
        ]);

        return back()->with('success', "Berkas Ijazah {$student->name} disahkan! Tanda Terima Digital ({$receiptCode}) kini tersedia di dashboard mahasiswa.");
    }

    /**
     * Konfirmasi Penyerahan Fisik Ijazah -> OTOMATIS NONAKTIFKAN AKUN MAHASISWA.
     */
    public function confirmIjazahPickup(Student $student)
    {
        if ($student->ijazah_status !== Student::IJAZAH_VERIFIED_DONE) {
            return back()->with('error', 'Ijazah hanya dapat dikonfirmasi diambil setelah berkas ijazah difinalisasi.');
        }

        $student->update([
            'ijazah_status' => Student::IJAZAH_PICKED_UP,
            'ijazah_picked_up_at' => now(),
            'ijazah_handover_by' => auth()->id(),
            'is_active' => false,
        ]);

        AuditLogService::log('confirm_ijazah_pickup', 'Student', $student->id, [
            'nim' => $student->nim,
            'name' => $student->name,
            'account_deactivated' => true,
        ]);

        return back()->with('success', "Pengambilan fisik ijazah {$student->name} dikonfirmasi. Akun mahasiswa otomatis dinonaktifkan.");
    }

    /**
     * Buka kunci tahap darurat (hanya Administrator).
     */
    public function unlockStage(Student $student, string $stage)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang dapat membuka kunci tahap.');
        }

        if ($stage === 'wisuda') {
            $student->update([
                'wisuda_status' => Student::WISUDA_SUBMITTED,
                'wisuda_finalized_at' => null,
                'wisuda_finalized_by' => null,
            ]);
        } elseif ($stage === 'ijazah') {
            $student->update([
                'ijazah_status' => Student::IJAZAH_SUBMITTED,
                'ijazah_finalized_at' => null,
                'ijazah_finalized_by' => null,
                'ijazah_picked_up_at' => null,
                'ijazah_handover_by' => null,
                'is_active' => true,
            ]);
        } else {
            abort(404);
        }

        AuditLogService::log('unlock_graduation_stage', 'Student', $student->id, [
            'nim' => $student->nim,
            'stage' => $stage,
        ]);

        return back()->with('success', "Kunci tahap {$stage} untuk {$student->name} berhasil dibuka kembali.");
    }

    /**
     * Export Excel Rekap Kelengkapan & Data Publikasi Jurnal untuk Akreditasi.
     */
    public function exportAccreditation(Request $request)
    {
        $query = Student::with(['studyProgram', 'graduationPeriod', 'submissions']);

        if ($request->filled('period_id')) {
            $query->where('graduation_period_id', $request->period_id);
        }
        if ($request->filled('study_program_id')) {
            $query->where('study_program_id', $request->study_program_id);
        }

        $students = $query->orderBy('nim')->get();
        $filename = 'Rekap_Wisuda_Ijazah_Jurnal_' . now()->format('Ymd_His') . '.xlsx';

        AuditLogService::log('export', 'GraduationAccreditation', null, [
            'count' => $students->count(),
            'period_id' => $request->period_id,
            'study_program_id' => $request->study_program_id,
        ]);

        return Excel::download(new GraduationAccreditationExport($students), $filename);
    }

    private function getApplicableDocuments(Student $student, string $stage)
    {
        return RequirementDocument::active()
            ->forStage($stage)
            ->orderedForStage($stage)
            ->get()
            ->filter(fn (RequirementDocument $doc) => $doc->isApplicableFor($student))
            ->values();
    }

    private function areAllMandatoryApproved(Student $student, $documents, $submissions): bool
    {
        $mandatory = $documents->filter(fn (RequirementDocument $d) => $d->isMandatoryFor($student));
        if ($mandatory->isEmpty()) {
            return false;
        }

        foreach ($mandatory as $doc) {
            $sub = $submissions->get($doc->id);
            if (!$sub || !$sub->isFullyApproved($doc)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Cek apakah dokumen sudah terkunci oleh finalisasi tahap mahasiswa.
     * Dokumen bersama ('both') terkunci bila salah satu tahap (Wisuda atau Ijazah) sudah disahkan.
     */
    private function isDocumentLockedForStudent(Student $student, RequirementDocument $document): bool
    {
        if ($document->stage === RequirementDocument::STAGE_WISUDA) {
            return $student->isWisudaLocked();
        }

        if ($document->stage === RequirementDocument::STAGE_IJAZAH) {
            return $student->isIjazahLocked();
        }

        return $student->isWisudaLocked() || $student->isIjazahLocked();
    }

    private function recalculateStageStatuses(Student $student): void
    {
        $submissions = $student->submissions()->get()->keyBy('requirement_document_id');

        foreach (['wisuda', 'ijazah'] as $stage) {
            if (($stage === 'wisuda' && $student->isWisudaLocked()) || ($stage === 'ijazah' && $student->isIjazahLocked())) {
                continue;
            }

            $docs = $this->getApplicableDocuments($student, $stage);
            $hasRevision = false;
            $hasResubmitted = false;
            $hasAnyActivity = false;

            foreach ($docs as $doc) {
                $sub = $submissions->get($doc->id);
                if (!$sub) {
                    continue;
                }
                if ($sub->needsRevision($doc)) {
                    $hasRevision = true;
                }
                if ($doc->requiresUpload() && $sub->softcopy_status === StudentSubmission::SOFTCOPY_RESUBMITTED) {
                    $hasResubmitted = true;
                }
                if ($sub->softcopy_status !== StudentSubmission::SOFTCOPY_NOT_UPLOADED || $sub->hardcopy_status !== StudentSubmission::HARDCOPY_NOT_SUBMITTED) {
                    $hasAnyActivity = true;
                }
            }

            $newStatus = $hasRevision
                ? 'revision_needed'
                : ($hasResubmitted ? 'resubmitted' : ($hasAnyActivity ? 'submitted' : 'draft'));

            $column = $stage === 'wisuda' ? 'wisuda_status' : 'ijazah_status';
            if ($student->{$column} !== $newStatus) {
                $student->update([$column => $newStatus]);
            }
        }
    }
}

<?php

namespace App\Http\Controllers\StudentPortal;

use App\Http\Controllers\Controller;
use App\Models\RequirementDocument;
use App\Models\Student;
use App\Models\StudentSubmission;
use App\Models\StudioLetterhead;
use App\Services\ErrorTrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Controller utama Portal Mahasiswa (Beranda, Pemberkasan Wisuda, Pengambilan Ijazah, Template, Profil).
 */
class StudentPortalController extends Controller
{
    public function dashboard()
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();
        $student->load(['studyProgram', 'graduationPeriod']);

        $submissions = $student->submissions()->get()->keyBy('requirement_document_id');

        $wisudaDocs = $this->getApplicableDocuments($student, RequirementDocument::STAGE_WISUDA);
        $ijazahDocs = $this->getApplicableDocuments($student, RequirementDocument::STAGE_IJAZAH);

        $wisudaProgress = $this->calculateProgress($wisudaDocs, $submissions, $student);
        $ijazahProgress = $this->calculateProgress($ijazahDocs, $submissions, $student);

        // Kumpulkan dokumen yang perlu revisi hanya dari tahap yang aktif untuk akun mahasiswa ini
        $activeStageDocs = collect();
        if ($student->canAccessWisuda()) {
            $activeStageDocs = $activeStageDocs->merge($wisudaDocs);
        }
        if ($student->canAccessIjazah()) {
            $activeStageDocs = $activeStageDocs->merge($ijazahDocs);
        }

        $revisions = collect();
        foreach ($activeStageDocs->unique('id') as $doc) {
            $sub = $submissions->get($doc->id);
            if ($sub && $sub->needsRevision($doc)) {
                $revisions->push(['doc' => $doc, 'submission' => $sub]);
            }
        }

        $templateDocs = $activeStageDocs
            ->unique('id')
            ->filter(fn (RequirementDocument $doc) => !empty($doc->template_path))
            ->values();

        return view('student_portal.dashboard', compact(
            'student',
            'wisudaProgress',
            'ijazahProgress',
            'revisions',
            'templateDocs'
        ));
    }

    /**
     * Halaman khusus Tahap 1: Pemberkasan Wisuda.
     */
    public function wisuda()
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();
        if (!$student->canAccessWisuda()) {
            return redirect()->route('student.dashboard')
                ->with('info', 'Tahap Pemberkasan Wisuda saat ini belum dibuka atau sedang dinonaktifkan oleh Bagian Akademik FEB UNJ.');
        }

        $student->load(['studyProgram', 'graduationPeriod']);

        $documents = $this->getApplicableDocuments($student, RequirementDocument::STAGE_WISUDA);
        $submissions = $student->submissions()->get()->keyBy('requirement_document_id');
        $progress = $this->calculateProgress($documents, $submissions, $student);
        $isLocked = $student->isWisudaLocked();

        return view('student_portal.wisuda', compact(
            'student',
            'documents',
            'submissions',
            'progress',
            'isLocked'
        ));
    }

    /**
     * Halaman khusus Tahap 2: Pengambilan Ijazah (terpisah dari Wisuda, auto-reuse berkas bersama).
     */
    public function ijazah()
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();
        if (!$student->canAccessIjazah()) {
            return redirect()->route('student.dashboard')
                ->with('info', 'Tahap Pemberkasan Pengambilan Ijazah belum dibuka untuk akun Anda. Silakan selesaikan tahap wisuda atau tunggu pengumuman Bagian Akademik FEB UNJ.');
        }

        $student->load(['studyProgram', 'graduationPeriod']);

        $allIjazahDocs = $this->getApplicableDocuments($student, RequirementDocument::STAGE_IJAZAH);
        $submissions = $student->submissions()->get()->keyBy('requirement_document_id');
        $progress = $this->calculateProgress($allIjazahDocs, $submissions, $student);
        $isLocked = $student->isIjazahLocked();

        // Pisahkan dokumen 'both' yang sudah terpenuhi dari Wisuda (Auto-Reuse) agar mahasiswa fokus ke dokumen tambahan
        $reusedDocs = $allIjazahDocs->filter(function (RequirementDocument $doc) use ($submissions) {
            if ($doc->stage !== RequirementDocument::STAGE_BOTH) {
                return false;
            }
            $sub = $submissions->get($doc->id);

            return $sub && $sub->isFullyApproved($doc);
        });

        $activeDocs = $allIjazahDocs->reject(fn (RequirementDocument $doc) => $reusedDocs->contains('id', $doc->id));

        return view('student_portal.ijazah', compact(
            'student',
            'reusedDocs',
            'activeDocs',
            'submissions',
            'progress',
            'isLocked'
        ));
    }

    /**
     * Upload / Re-upload dokumen mahasiswa beserta metadata dinamis.
     */
    public function uploadSubmission(Request $request, RequirementDocument $document)
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();

        if (!$document->is_active || !$document->isApplicableFor($student)) {
            abort(403, 'Dokumen ini tidak berlaku untuk akun Anda.');
        }

        if (!$document->requiresUpload()) {
            return back()->with('error', 'Dokumen ini bertipe Hardcopy Saja dan tidak memerlukan unggahan file.');
        }

        // Cek apakah tahap dokumen ini diaktifkan untuk akun mahasiswa
        $stageAllowed = match ($document->stage) {
            RequirementDocument::STAGE_WISUDA => $student->canAccessWisuda(),
            RequirementDocument::STAGE_IJAZAH => $student->canAccessIjazah(),
            default => $student->canAccessWisuda() || $student->canAccessIjazah(),
        };
        if (!$stageAllowed) {
            return redirect()->route('student.dashboard')
                ->with('info', 'Tahap pemberkasan untuk dokumen ini belum dibuka bagi akun Anda.');
        }

        // Cek apakah tahap dokumen sudah dikunci final
        if ($this->isDocumentLockedForStudent($student, $document)) {
            return back()->with('error', 'Tahap pemberkasan untuk dokumen ini sudah disahkan & dikunci oleh Admin.');
        }

        $existing = StudentSubmission::where('student_id', $student->id)
            ->where('requirement_document_id', $document->id)
            ->first();

        if ($existing && $existing->softcopy_status === StudentSubmission::SOFTCOPY_APPROVED) {
            return back()->with('error', 'Dokumen ini sudah berstatus Sesuai (Disetujui) dan tidak dapat diubah.');
        }

        // Validasi dinamis file + blokir ekstensi berbahaya (anti-XSS / anti-RCE)
        $blockedMimes = ['php', 'phtml', 'phar', 'svg', 'html', 'htm', 'js', 'exe', 'sh', 'bat', 'cmd'];
        $allowedList = array_filter(
            explode(',', strtolower(preg_replace('/\s+/', '', (string) ($document->allowed_mimes ?: 'pdf,jpg,jpeg,png')))),
            fn ($ext) => $ext !== '' && !in_array($ext, $blockedMimes, true)
        );
        $mimes = !empty($allowedList) ? implode(',', $allowedList) : 'pdf,jpg,jpeg,png';
        $maxKb = max(1, (int) ($document->max_size_mb ?: 2)) * 1024;

        $rules = [
            'file' => "required|file|mimes:{$mimes}|max:{$maxKb}",
        ];
        $messages = [
            'file.required' => 'Silakan pilih file dokumen terlebih dahulu.',
            'file.mimes' => "Format file harus berupa: {$mimes}.",
            'file.max' => "Ukuran file maksimal {$document->max_size_mb} MB.",
        ];

        $metaFields = is_array($document->metadata_fields) ? $document->metadata_fields : [];
        foreach ($metaFields as $field) {
            $key = $field['key'] ?? null;
            if (!$key) {
                continue;
            }
            $fieldRules = [!empty($field['required']) ? 'required' : 'nullable'];
            if (($field['type'] ?? 'text') === 'url') {
                $fieldRules[] = 'url:http,https';
                $fieldRules[] = 'max:500';
            } elseif (($field['type'] ?? 'text') === 'date') {
                $fieldRules[] = 'date';
            } else {
                $fieldRules[] = 'string';
                $fieldRules[] = 'max:500';
            }
            $rules["meta.{$key}"] = $fieldRules;
            $messages["meta.{$key}.required"] = ($field['label'] ?? $key) . ' wajib diisi.';
            $messages["meta.{$key}.url"] = ($field['label'] ?? $key) . ' harus berupa URL/link yang valid (diawali https://).';
        }

        $validated = $request->validate($rules, $messages);

        $tempPath = null;

        try {
            // Simpan cepat ke temp lokal (akan disinkronkan ke Google Drive via Queue)
            $file = $request->file('file');
            $detectedExt = strtolower((string) $file->extension());
            $clientExt = strtolower((string) $file->getClientOriginalExtension());
            $ext = ($detectedExt !== '' && !in_array($detectedExt, $blockedMimes, true))
                ? $detectedExt
                : (($clientExt !== '' && !in_array($clientExt, $blockedMimes, true)) ? $clientExt : 'bin');

            if (in_array($ext, $blockedMimes, true)) {
                return back()->with('error', 'Format file tidak diizinkan demi keamanan.');
            }

            $safeFilename = Str::slug($document->code) . '_' . $student->nim . '_' . Str::uuid()->toString() . '.' . $ext;
            $tempPath = $file->storeAs("graduation_temp/{$student->id}", $safeFilename, 'local');

            $metadata = [];
            foreach ($metaFields as $field) {
                $key = $field['key'] ?? null;
                if ($key && isset($validated['meta'][$key])) {
                    $metadata[$key] = trim((string) $validated['meta'][$key]);
                }
            }

            $oldLocalTemp = null;
            $wasRevision = false;
            $rejectionMessage = null;

            DB::transaction(function () use (
                $student,
                $document,
                $file,
                $tempPath,
                $metadata,
                &$oldLocalTemp,
                &$wasRevision,
                &$rejectionMessage
            ) {
                /** @var Student $lockedStudent */
                $lockedStudent = Student::whereKey($student->id)->lockForUpdate()->firstOrFail();

                if ($this->isDocumentLockedForStudent($lockedStudent, $document)) {
                    $rejectionMessage = 'Tahap pemberkasan untuk dokumen ini sudah disahkan & dikunci oleh Admin.';
                    return;
                }

                $lockedExisting = StudentSubmission::where('student_id', $lockedStudent->id)
                    ->where('requirement_document_id', $document->id)
                    ->lockForUpdate()
                    ->first();

                if ($lockedExisting && $lockedExisting->softcopy_status === StudentSubmission::SOFTCOPY_APPROVED) {
                    $rejectionMessage = 'Dokumen ini sudah berstatus Sesuai (Disetujui) dan tidak dapat diubah.';
                    return;
                }

                $oldLocalTemp = $lockedExisting?->local_temp_path;
                $wasRevision = $lockedExisting && $lockedExisting->softcopy_status === StudentSubmission::SOFTCOPY_REVISION;

                StudentSubmission::updateOrCreate(
                    [
                        'student_id' => $lockedStudent->id,
                        'requirement_document_id' => $document->id,
                    ],
                    [
                        'local_temp_path' => $tempPath,
                        'original_filename' => $file->getClientOriginalName(),
                        'file_size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                        'sync_status' => StudentSubmission::SYNC_PENDING,
                        'sync_attempts' => 0,
                        'sync_error' => null,
                        'metadata' => !empty($metadata) ? $metadata : null,
                        'softcopy_status' => $wasRevision
                            ? StudentSubmission::SOFTCOPY_RESUBMITTED
                            : StudentSubmission::SOFTCOPY_PENDING,
                        'softcopy_note' => $wasRevision ? null : ($lockedExisting?->softcopy_note),
                        'is_signed' => false,
                        'uploaded_at' => now(),
                    ]
                );

                // Perbarui status tahap mahasiswa agar masuk antrean Review / Review Ulang di Admin
                $this->refreshStudentStageStatus($lockedStudent, $document, $wasRevision);
            });

            if ($rejectionMessage !== null) {
                if ($tempPath && Storage::disk('local')->exists($tempPath)) {
                    Storage::disk('local')->delete($tempPath);
                }

                return back()->with('error', $rejectionMessage);
            }

            // Hapus file temp lokal lama setelah transaksi sukses jika path berbeda
            if ($oldLocalTemp && $oldLocalTemp !== $tempPath && Storage::disk('local')->exists($oldLocalTemp)) {
                Storage::disk('local')->delete($oldLocalTemp);
            }

            // Upload mahasiswa cukup disimpan di server lokal; background scheduler per 1 menit
            // (graduation:sync-drive) akan mengecek & mengantrekan sinkronisasi ke Google Drive.

            return back()->with(
                'success',
                $wasRevision
                    ? "Perbaikan dokumen \"{$document->name}\" berhasil diunggah dan masuk antrean Review Ulang Admin."
                    : "Dokumen \"{$document->name}\" berhasil diunggah dan menunggu verifikasi Admin."
            );
        } catch (\Throwable $e) {
            if ($tempPath && Storage::disk('local')->exists($tempPath)) {
                Storage::disk('local')->delete($tempPath);
            }

            $errorId = ErrorTrackingService::logError($e, 'StudentPortalController.uploadSubmission', [
                'portal' => 'student',
                'student_id' => $student->id,
                'document_id' => $document->id,
            ]);

            return back()->with('error', "Maaf, berkas gagal diunggah karena kendala sementara. Silakan coba beberapa saat lagi. (Kode: {$errorId})");
        }
    }

    /**
     * Tanda Terima Digital (Print/PDF A4) khusus Pengambilan Ijazah setelah disahkan Admin.
     */
    public function ijazahReceipt()
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();

        if (!$student->canDownloadIjazahReceipt()) {
            return redirect()
                ->route('student.ijazah')
                ->with('error', 'Tanda Terima Pengambilan Ijazah hanya tersedia setelah seluruh berkas Anda disahkan oleh Admin.');
        }

        $student->load(['studyProgram', 'graduationPeriod', 'ijazahFinalizer']);
        $documents = $this->getApplicableDocuments($student, RequirementDocument::STAGE_IJAZAH);
        $submissions = $student->submissions()->get()->keyBy('requirement_document_id');

        $receiptLetterhead = StudioLetterhead::getActiveReceiptLetterhead();
        $receiptLetterheadMode = $receiptLetterhead?->getReceiptLayoutMode();

        return view('student_portal.ijazah_receipt', compact(
            'student',
            'documents',
            'submissions',
            'receiptLetterhead',
            'receiptLetterheadMode'
        ));
    }

    /**
     * Preview/unduh file yang sudah diunggah oleh mahasiswa sendiri.
     */
    public function previewSubmission(StudentSubmission $submission)
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();

        if ($submission->student_id !== $student->id) {
            abort(403);
        }

        if ($submission->gdrive_web_view_link && $submission->sync_status === StudentSubmission::SYNC_SYNCED) {
            return redirect()->away($submission->gdrive_web_view_link);
        }

        if ($submission->local_temp_path && Storage::disk('local')->exists($submission->local_temp_path)) {
            $response = Storage::disk('local')->response(
                $submission->local_temp_path,
                $submission->original_filename ?: basename($submission->local_temp_path)
            );
            $response->headers->set('X-Content-Type-Options', 'nosniff');
            $response->headers->set('Content-Security-Policy', "default-src 'none'; img-src 'self' data:; style-src 'unsafe-inline'; frame-ancestors 'self';");

            return $response;
        }

        abort(404, 'Berkas dokumen tidak ditemukan.');
    }

    /**
     * Pusat Unduhan Template Dokumen (otomatis diambil dari Master Jenis Dokumen
     * sesuai tahap yang aktif untuk akun mahasiswa).
     */
    public function templates()
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();

        $templates = collect();

        if ($student->canAccessWisuda()) {
            $templates = $templates->merge(
                RequirementDocument::active()
                    ->forStage(RequirementDocument::STAGE_WISUDA)
                    ->whereNotNull('template_path')
                    ->orderedForStage(RequirementDocument::STAGE_WISUDA)
                    ->get()
            );
        }

        if ($student->canAccessIjazah()) {
            $templates = $templates->merge(
                RequirementDocument::active()
                    ->forStage(RequirementDocument::STAGE_IJAZAH)
                    ->whereNotNull('template_path')
                    ->orderedForStage(RequirementDocument::STAGE_IJAZAH)
                    ->get()
            );
        }

        $templates = $templates->unique('id')->values();

        return view('student_portal.templates', compact('student', 'templates'));
    }

    public function previewDocumentTemplate(RequirementDocument $document)
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();
        $this->authorizeTemplateAccess($student, $document);

        if (!$document->template_path || !Storage::disk('local')->exists($document->template_path)) {
            abort(404, 'Template dokumen tidak ditemukan.');
        }

        $response = Storage::disk('local')->response(
            $document->template_path,
            $document->template_original_name ?: basename($document->template_path)
        );
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Content-Security-Policy', "default-src 'none'; img-src 'self' data:; style-src 'unsafe-inline'; frame-ancestors 'self';");

        return $response;
    }

    public function downloadDocumentTemplate(RequirementDocument $document)
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();
        $this->authorizeTemplateAccess($student, $document);

        if (!$document->template_path || !Storage::disk('local')->exists($document->template_path)) {
            abort(404, 'Template dokumen tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $document->template_path,
            $document->template_original_name ?: basename($document->template_path)
        );
    }

    /**
     * Halaman Profil & Ganti Password Mahasiswa.
     */
    public function profile()
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();
        $student->load(['studyProgram', 'graduationPeriod']);
        $canEditEntryType = $this->canStudentEditEntryType($student);

        return view('student_portal.profile', compact('student', 'canEditEntryType'));
    }

    public function updateProfile(Request $request)
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();
        $canEditEntryType = $this->canStudentEditEntryType($student);

        $rules = [
            'phone' => 'required|string|min:9|max:25',
            'gender' => ['required', Rule::in(['L', 'P'])],
            'email' => 'nullable|email|max:150',
            'thesis_title' => 'nullable|string|max:500',
        ];
        if ($canEditEntryType) {
            $rules['entry_type'] = ['required', Rule::in(['reguler', 'rpl', 'pindahan'])];
        }

        $validated = $request->validate($rules);

        $updateData = [
            'phone' => trim($validated['phone']),
            'gender' => $validated['gender'],
            'email' => !empty($validated['email']) ? trim($validated['email']) : null,
            'thesis_title' => !empty($validated['thesis_title']) ? trim($validated['thesis_title']) : null,
        ];
        if ($canEditEntryType) {
            $updateData['entry_type'] = $validated['entry_type'];
        }

        $student->update($updateData);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                function ($attribute, $value, $fail) use ($student) {
                    if (trim((string) $value) === $student->nim) {
                        $fail('Password baru tidak boleh sama dengan NIM Anda.');
                    }
                },
            ],
        ]);

        if (!Hash::check($validated['current_password'], $student->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $student->update([
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
        ]);

        $request->session()->regenerate();

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    private function canStudentEditEntryType(Student $student): bool
    {
        return !$student->isWisudaLocked()
            && !$student->isIjazahLocked()
            && !$student->submissions()->exists();
    }

    private function authorizeTemplateAccess(Student $student, RequirementDocument $document): void
    {
        $stageAllowed = match ($document->stage) {
            RequirementDocument::STAGE_WISUDA => $student->canAccessWisuda(),
            RequirementDocument::STAGE_IJAZAH => $student->canAccessIjazah(),
            default => $student->canAccessWisuda() || $student->canAccessIjazah(),
        };

        if (!$document->is_active || !$stageAllowed || !$document->isApplicableFor($student)) {
            abort(403, 'Template dokumen ini tidak berlaku untuk akun Anda.');
        }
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

    private function calculateProgress($documents, $submissions, Student $student): array
    {
        $mandatory = $documents->filter(fn (RequirementDocument $d) => $d->isMandatoryFor($student));
        $total = $mandatory->count();
        $approved = 0;
        $submitted = 0;
        $revisions = 0;

        foreach ($mandatory as $doc) {
            $sub = $submissions->get($doc->id);
            if ($sub && $sub->isFullyApproved($doc)) {
                $approved++;
                $submitted++;
            } elseif ($sub && $sub->needsRevision($doc)) {
                $revisions++;
            } elseif ($sub && $doc->requiresUpload() && $sub->softcopy_status !== StudentSubmission::SOFTCOPY_NOT_UPLOADED) {
                $submitted++;
            }
        }

        $percent = $total > 0 ? (int) round(($approved / $total) * 100) : 0;

        return compact('total', 'approved', 'submitted', 'revisions', 'percent');
    }

    private function isDocumentLockedForStudent(Student $student, RequirementDocument $doc): bool
    {
        if ($doc->stage === RequirementDocument::STAGE_WISUDA) {
            return $student->isWisudaLocked();
        }
        if ($doc->stage === RequirementDocument::STAGE_IJAZAH) {
            return $student->isIjazahLocked();
        }

        // stage === both: terkunci jika Wisuda sudah final ATAU Ijazah sudah final
        return $student->isWisudaLocked() || $student->isIjazahLocked();
    }

    private function refreshStudentStageStatus(Student $student, RequirementDocument $doc, bool $wasRevision): void
    {
        $updates = [];

        if (in_array($doc->stage, [RequirementDocument::STAGE_WISUDA, RequirementDocument::STAGE_BOTH], true) && !$student->isWisudaLocked()) {
            $updates['wisuda_status'] = $wasRevision ? Student::WISUDA_RESUBMITTED : Student::WISUDA_SUBMITTED;
        }

        if ($doc->stage === RequirementDocument::STAGE_IJAZAH && !$student->isIjazahLocked()) {
            $updates['ijazah_status'] = $wasRevision ? Student::IJAZAH_RESUBMITTED : Student::IJAZAH_SUBMITTED;
        }

        if (!empty($updates)) {
            $student->update($updates);
        }
    }
}

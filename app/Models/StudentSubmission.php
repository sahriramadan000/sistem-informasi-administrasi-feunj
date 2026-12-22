<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Catatan unggahan & verifikasi 1 dokumen milik 1 mahasiswa.
 * Mendukung verifikasi softcopy, hardcopy, metadata dinamis, dan TTD digital admin.
 */
class StudentSubmission extends Model
{
    use HasFactory;

    public const SOFTCOPY_NOT_UPLOADED = 'not_uploaded';
    public const SOFTCOPY_PENDING = 'pending_review';
    public const SOFTCOPY_REVISION = 'revision_needed';
    public const SOFTCOPY_RESUBMITTED = 'resubmitted';
    public const SOFTCOPY_APPROVED = 'approved';

    public const HARDCOPY_NOT_SUBMITTED = 'not_submitted';
    public const HARDCOPY_REVISION = 'revision_needed';
    public const HARDCOPY_APPROVED = 'approved';

    public const SYNC_NONE = 'none';
    public const SYNC_PENDING = 'pending';
    public const SYNC_SYNCED = 'synced';
    public const SYNC_FAILED = 'failed';
    public const MAX_SYNC_ATTEMPTS = 3;

    protected $fillable = [
        'student_id',
        'requirement_document_id',
        'local_temp_path',
        'gdrive_file_id',
        'gdrive_web_view_link',
        'original_filename',
        'file_size',
        'mime_type',
        'sync_status',
        'sync_attempts',
        'sync_error',
        'metadata',
        'softcopy_status',
        'softcopy_note',
        'softcopy_verified_by',
        'softcopy_verified_at',
        'hardcopy_status',
        'hardcopy_note',
        'hardcopy_verified_by',
        'hardcopy_verified_at',
        'is_signed',
        'signed_by',
        'signatory_id',
        'signed_at',
        'uploaded_at',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'sync_attempts' => 'integer',
        'metadata' => 'array',
        'softcopy_verified_at' => 'datetime',
        'hardcopy_verified_at' => 'datetime',
        'is_signed' => 'boolean',
        'signed_at' => 'datetime',
        'uploaded_at' => 'datetime',
    ];

    /**
     * Scope berkas lokal yang belum tersinkronisasi ke Google Drive (pending / failed).
     */
    public function scopeUnsyncedLocal($query)
    {
        return $query->whereNotNull('local_temp_path')
            ->where('local_temp_path', '!=', '')
            ->whereIn('sync_status', [self::SYNC_PENDING, self::SYNC_FAILED]);
    }
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function document()
    {
        return $this->belongsTo(RequirementDocument::class, 'requirement_document_id');
    }

    public function softcopyVerifier()
    {
        return $this->belongsTo(User::class, 'softcopy_verified_by');
    }

    public function hardcopyVerifier()
    {
        return $this->belongsTo(User::class, 'hardcopy_verified_by');
    }

    public function signer()
    {
        return $this->belongsTo(User::class, 'signed_by');
    }

    public function signatory()
    {
        return $this->belongsTo(Signatory::class);
    }

    /**
     * Cek apakah dokumen sudah 100% terverifikasi sesuai tipe pengumpulannya.
     */
    public function isFullyApproved(?RequirementDocument $doc = null): bool
    {
        $doc = $doc ?? $this->document;
        if (!$doc) {
            return false;
        }

        if ($doc->requiresUpload() && $this->softcopy_status !== self::SOFTCOPY_APPROVED) {
            return false;
        }

        if ($doc->requiresHardcopy() && $this->hardcopy_status !== self::HARDCOPY_APPROVED) {
            return false;
        }

        if ($doc->requires_admin_signature && !$this->is_signed) {
            return false;
        }

        return true;
    }

    public function needsRevision(?RequirementDocument $doc = null): bool
    {
        $doc = $doc ?? $this->document;
        if (!$doc) {
            return false;
        }

        return ($doc->requiresUpload() && $this->softcopy_status === self::SOFTCOPY_REVISION)
            || ($doc->requiresHardcopy() && $this->hardcopy_status === self::HARDCOPY_REVISION);
    }
}

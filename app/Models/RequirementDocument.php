<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Master Jenis Dokumen Dinamis untuk Pemberkasan Wisuda & Pengambilan Ijazah.
 */
class RequirementDocument extends Model
{
    use HasFactory;

    public const STAGE_WISUDA = 'wisuda';
    public const STAGE_IJAZAH = 'ijazah';
    public const STAGE_BOTH = 'both';

    public const TYPE_UPLOAD_ONLY = 'upload_only';
    public const TYPE_HARDCOPY_ONLY = 'hardcopy_only';
    public const TYPE_UPLOAD_AND_HARDCOPY = 'upload_and_hardcopy';

    public const CONDITION_ALWAYS = 'always';
    public const CONDITION_RPL_ONLY = 'rpl_only';
    public const CONDITION_OPTIONAL = 'optional';

    protected $fillable = [
        'code',
        'name',
        'description',
        'stage',
        'submission_type',
        'condition_type',
        'metadata_fields',
        'requires_admin_signature',
        'default_signatory_id',
        'template_path',
        'template_original_name',
        'allowed_mimes',
        'max_size_mb',
        'sort_order',
        'wisuda_sort_order',
        'ijazah_sort_order',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'metadata_fields' => 'array',
        'requires_admin_signature' => 'boolean',
        'max_size_mb' => 'integer',
        'sort_order' => 'integer',
        'wisuda_sort_order' => 'integer',
        'ijazah_sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function defaultSignatory()
    {
        return $this->belongsTo(Signatory::class, 'default_signatory_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submissions()
    {
        return $this->hasMany(StudentSubmission::class);
    }

    public function templates()
    {
        return $this->hasMany(GraduationTemplate::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Urutkan dokumen berdasarkan urutan khusus tahap (Wisuda / Ijazah).
     */
    public function scopeOrderedForStage($query, string $stage)
    {
        $col = $stage === self::STAGE_IJAZAH ? 'ijazah_sort_order' : 'wisuda_sort_order';

        return $query->orderByRaw("CASE WHEN {$col} > 0 THEN 0 ELSE 1 END")
            ->orderBy($col)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function scopeForStage($query, string $stage)
    {
        return $query->whereIn('stage', [$stage, self::STAGE_BOTH]);
    }

    public function requiresUpload(): bool
    {
        return in_array($this->submission_type, [
            self::TYPE_UPLOAD_ONLY,
            self::TYPE_UPLOAD_AND_HARDCOPY,
        ], true);
    }

    public function requiresHardcopy(): bool
    {
        return in_array($this->submission_type, [
            self::TYPE_HARDCOPY_ONLY,
            self::TYPE_UPLOAD_AND_HARDCOPY,
        ], true);
    }

    public function isMandatoryFor(Student $student): bool
    {
        if ($this->condition_type === self::CONDITION_OPTIONAL) {
            return false;
        }

        if ($this->condition_type === self::CONDITION_RPL_ONLY) {
            return in_array($student->entry_type, ['rpl', 'pindahan'], true);
        }

        return true;
    }

    public function isApplicableFor(Student $student): bool
    {
        if ($this->condition_type === self::CONDITION_RPL_ONLY) {
            return in_array($student->entry_type, ['rpl', 'pindahan'], true);
        }

        return true;
    }

    public function getStageLabelAttribute(): string
    {
        return match ($this->stage) {
            self::STAGE_WISUDA => 'Pemberkasan Wisuda',
            self::STAGE_IJAZAH => 'Pengambilan Ijazah',
            self::STAGE_BOTH => 'Wisuda & Ijazah (Auto-Reuse)',
            default => ucfirst($this->stage),
        };
    }

    public function getSubmissionTypeLabelAttribute(): string
    {
        return match ($this->submission_type) {
            self::TYPE_UPLOAD_ONLY => 'Upload File',
            self::TYPE_HARDCOPY_ONLY => 'Hardcopy Saja',
            self::TYPE_UPLOAD_AND_HARDCOPY => 'Upload File + Hardcopy',
            default => $this->submission_type,
        };
    }
}

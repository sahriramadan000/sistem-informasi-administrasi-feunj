<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model Akun Mahasiswa untuk Portal Pemberkasan Wisuda & Pengambilan Ijazah.
 * Menggunakan guard terpisah ('student') dan tidak bercampur dengan tabel users SIADMIN.
 */
class Student extends Authenticatable
{
    use HasFactory, Notifiable;

    public const WISUDA_DRAFT = 'draft';
    public const WISUDA_SUBMITTED = 'submitted';
    public const WISUDA_REVISION = 'revision_needed';
    public const WISUDA_RESUBMITTED = 'resubmitted';
    public const WISUDA_COMPLETED = 'completed';

    public const IJAZAH_DRAFT = 'draft';
    public const IJAZAH_SUBMITTED = 'submitted';
    public const IJAZAH_REVISION = 'revision_needed';
    public const IJAZAH_RESUBMITTED = 'resubmitted';
    public const IJAZAH_VERIFIED_DONE = 'verified_done';
    public const IJAZAH_PICKED_UP = 'picked_up';

    protected $fillable = [
        'nim',
        'name',
        'email',
        'phone',
        'gender',
        'study_program_id',
        'degree_level',
        'graduation_period_id',
        'graduation_date',
        'entry_type',
        'thesis_title',
        'password',
        'must_change_password',
        'profile_completed_at',
        'is_active',
        'wisuda_enabled',
        'ijazah_enabled',
        'gdrive_folder_id',
        'wisuda_status',
        'wisuda_finalized_at',
        'wisuda_finalized_by',
        'ijazah_status',
        'ijazah_finalized_at',
        'ijazah_finalized_by',
        'ijazah_receipt_code',
        'ijazah_picked_up_at',
        'ijazah_handover_by',
        'created_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'graduation_date' => 'date',
        'must_change_password' => 'boolean',
        'profile_completed_at' => 'datetime',
        'is_active' => 'boolean',
        'wisuda_enabled' => 'boolean',
        'ijazah_enabled' => 'boolean',
        'wisuda_finalized_at' => 'datetime',
        'ijazah_finalized_at' => 'datetime',
        'ijazah_picked_up_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function studyProgram()
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function graduationPeriod()
    {
        return $this->belongsTo(GraduationPeriod::class);
    }

    public function submissions()
    {
        return $this->hasMany(StudentSubmission::class);
    }

    public function wisudaFinalizer()
    {
        return $this->belongsTo(User::class, 'wisuda_finalized_by');
    }

    public function ijazahFinalizer()
    {
        return $this->belongsTo(User::class, 'ijazah_finalized_by');
    }

    public function ijazahHandoverBy()
    {
        return $this->belongsTo(User::class, 'ijazah_handover_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Cek apakah mahasiswa wajib melengkapi profil / ganti password awal.
     */
    public function needsOnboarding(): bool
    {
        return $this->must_change_password
            || empty($this->phone)
            || empty($this->gender)
            || empty($this->entry_type);
    }

    public function canAccessWisuda(): bool
    {
        return (bool) ($this->wisuda_enabled ?? true);
    }

    public function canAccessIjazah(): bool
    {
        return (bool) ($this->ijazah_enabled ?? false);
    }
    public function isWisudaLocked(): bool
    {
        return $this->wisuda_status === self::WISUDA_COMPLETED;
    }

    public function isIjazahLocked(): bool
    {
        return in_array($this->ijazah_status, [
            self::IJAZAH_VERIFIED_DONE,
            self::IJAZAH_PICKED_UP,
        ], true);
    }

    public function canDownloadIjazahReceipt(): bool
    {
        return $this->ijazah_status === self::IJAZAH_VERIFIED_DONE
            && !empty($this->ijazah_receipt_code);
    }
}

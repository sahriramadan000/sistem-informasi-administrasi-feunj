<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Master Periode / Semester Wisuda & Pengambilan Ijazah.
 */
class GraduationPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'academic_year',
        'semester',
        'submission_open_at',
        'submission_close_at',
        'is_active',
        'gdrive_folder_id',
        'created_by',
    ];

    protected $casts = [
        'submission_open_at' => 'datetime',
        'submission_close_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Cek apakah periode sedang terbuka untuk unggah berkas.
     */
    public function isSubmissionOpen(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();
        if ($this->submission_open_at && $now->lt($this->submission_open_at)) {
            return false;
        }
        if ($this->submission_close_at && $now->gt($this->submission_close_at)) {
            return false;
        }

        return true;
    }
}

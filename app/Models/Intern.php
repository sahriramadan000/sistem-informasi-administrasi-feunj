<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intern extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'student_id_number',
        'intern_school_id',
        'school_name',
        'major',
        'phone',
        'intern_placement_id',
        'placement_unit',
        'supervisor_name',
        'supervisor_nip',
        'start_date',
        'end_date',
        'active_months',
        'is_cancelled',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'active_months' => 'array',
        'is_cancelled' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function school()
    {
        return $this->belongsTo(InternSchool::class, 'intern_school_id');
    }

    public function placement()
    {
        return $this->belongsTo(InternPlacement::class, 'intern_placement_id');
    }

    /**
     * Anak magang yang aktif pada bulan & tahun tertentu.
     * Mendukung daftar bulan spesifik (active_months) maupun rentang start_date..end_date.
     */
    public function scopeActiveInMonth(Builder $query, int $year, int $month): Builder
    {
        $ym = sprintf('%04d-%02d', $year, $month);
        $startOfMonth = Carbon::create($year, $month, 1)->startOfDay()->toDateString();
        $endOfMonth = Carbon::create($year, $month, 1)->endOfMonth()->toDateString();

        return $query->where('is_cancelled', false)
            ->where(function (Builder $q) use ($ym, $startOfMonth, $endOfMonth) {
                $q->whereJsonContains('active_months', $ym)
                  ->orWhere(function (Builder $q2) use ($startOfMonth, $endOfMonth) {
                      $q2->whereNull('active_months')
                         ->whereDate('start_date', '<=', $endOfMonth)
                         ->whereDate('end_date', '>=', $startOfMonth);
                  });
            });
    }

    public function scopeCurrentlyActive(Builder $query): Builder
    {
        return $query->activeInMonth(now()->year, now()->month);
    }

    public function isActiveInMonth(int $year, int $month): bool
    {
        if ($this->is_cancelled) {
            return false;
        }

        $ym = sprintf('%04d-%02d', $year, $month);
        if (is_array($this->active_months) && count($this->active_months) > 0) {
            return in_array($ym, $this->active_months, true);
        }

        if (!$this->start_date || !$this->end_date) {
            return false;
        }

        $startOfMonth = Carbon::create($year, $month, 1)->startOfDay();
        $endOfMonth = Carbon::create($year, $month, 1)->endOfMonth()->endOfDay();

        return $this->start_date->lte($endOfMonth) && $this->end_date->gte($startOfMonth);
    }

    public function getDurationDaysAttribute(): int
    {
        if (!$this->start_date || !$this->end_date) {
            return 0;
        }

        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public function getDurationLabelAttribute(): string
    {
        if (is_array($this->active_months) && count($this->active_months) > 0) {
            $cnt = count($this->active_months);
            return "{$cnt} Bulan Aktif";
        }

        $days = $this->duration_days;
        if ($days <= 0) {
            return '-';
        }

        $months = (int) floor($days / 30);
        $remDays = $days % 30;

        if ($months >= 1) {
            return $remDays > 0
                ? "{$months} Bln {$remDays} Hr ({$days} hari)"
                : "{$months} Bulan ({$days} hari)";
        }

        return "{$days} Hari";
    }

    public function getComputedStatusAttribute(): string
    {
        if ($this->is_cancelled) {
            return 'cancelled';
        }

        if ($this->isActiveInMonth(now()->year, now()->month)) {
            return 'active';
        }

        $today = now()->startOfDay();
        if ($this->start_date && $this->start_date->gt($today)) {
            return 'upcoming';
        }

        return 'completed';
    }
}

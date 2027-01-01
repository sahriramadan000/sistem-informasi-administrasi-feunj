<?php

namespace App\Services;

use App\Models\GraduationPeriod;
use App\Models\Student;
use Carbon\CarbonInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

/**
 * Generator kode Tanda Terima Pengambilan Ijazah & Transkrip Nilai.
 * Format: TTI-{YYYY}-{PERIODE}-{MMM}-{NNNN} (contoh: TTI-2026-125-NOV-0001).
 */
class GraduationReceiptCodeService
{
    private const MONTH_CODES = [
        1 => 'JAN',
        2 => 'FEB',
        3 => 'MAR',
        4 => 'APR',
        5 => 'MEI',
        6 => 'JUN',
        7 => 'JUL',
        8 => 'AGU',
        9 => 'SEP',
        10 => 'OKT',
        11 => 'NOV',
        12 => 'DES',
    ];

    private const MONTH_PATTERNS = [
        1 => '/\b(januari|january|jan)\b/i',
        2 => '/\b(februari|february|feb)\b/i',
        3 => '/\b(maret|march|mar)\b/i',
        4 => '/\b(april|apr)\b/i',
        5 => '/\b(mei|may)\b/i',
        6 => '/\b(juni|june|jun)\b/i',
        7 => '/\b(juli|july|jul)\b/i',
        8 => '/\b(agustus|august|agu|agt|aug)\b/i',
        9 => '/\b(september|sept|sep)\b/i',
        10 => '/\b(oktober|october|okt|oct)\b/i',
        11 => '/\b(november|nov)\b/i',
        12 => '/\b(desember|december|des|dec)\b/i',
    ];

    /**
     * Ekstrak angka periode dari nama/kode periode (contoh: "Semester 125 Bulan November" -> "125").
     */
    public function extractPeriodNumber(?GraduationPeriod $period): string
    {
        if (!$period) {
            return '000';
        }

        $name = (string) ($period->name ?? '');
        if (preg_match('/semester\s*(\d{1,4})/i', $name, $m)) {
            return $m[1];
        }

        if (preg_match('/\b(\d{2,4})\b/', $name, $m)) {
            return $m[1];
        }

        $code = (string) ($period->code ?? '');
        if (preg_match('/(\d{2,4})/', $code, $m)) {
            return $m[1];
        }

        return '000';
    }

    /**
     * Ekstrak singkatan bulan 3 huruf Indonesia dari nama periode (fallback: tanggal lulus -> tanggal terbit).
     */
    public function extractMonthCode(
        ?GraduationPeriod $period,
        ?CarbonInterface $graduationDate,
        CarbonInterface $issuedAt
    ): string {
        $name = (string) ($period?->name ?? '');
        foreach (self::MONTH_PATTERNS as $monthNum => $pattern) {
            if (preg_match($pattern, $name)) {
                return self::MONTH_CODES[$monthNum];
            }
        }

        $month = $graduationDate?->month ?? $issuedAt->month;

        return self::MONTH_CODES[$month] ?? 'JAN';
    }

    /**
     * Susun prefix sequence: TTI-{YYYY}-{PERIODE}-{MMM}-
     */
    public function buildPrefix(Student $student, CarbonInterface $issuedAt): string
    {
        $student->loadMissing('graduationPeriod');

        $year = $issuedAt->format('Y');
        $periodNumber = $this->extractPeriodNumber($student->graduationPeriod);
        $monthCode = $this->extractMonthCode($student->graduationPeriod, $student->graduation_date, $issuedAt);

        return sprintf('TTI-%s-%s-%s-', $year, $periodNumber, $monthCode);
    }

    /**
     * Hasilkan kode tanda terima unik secara atomik (aman dari race condition).
     * Jika mahasiswa sudah memiliki kode (misal re-finalize setelah unlock), kode lama tetap dipertahankan.
     */
    public function generateForStudent(Student $student, ?CarbonInterface $issuedAt = null): string
    {
        if (!empty($student->ijazah_receipt_code)) {
            return $student->ijazah_receipt_code;
        }

        $student->loadMissing('graduationPeriod');
        $issuedAt = $issuedAt ?? $student->ijazah_finalized_at ?? now();
        $prefix = $this->buildPrefix($student, $issuedAt);

        return DB::transaction(function () use ($prefix) {
            $row = DB::table('graduation_receipt_sequences')
                ->where('prefix', $prefix)
                ->lockForUpdate()
                ->first();

            if (!$row) {
                try {
                    DB::table('graduation_receipt_sequences')->insert([
                        'prefix' => $prefix,
                        'last_number' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } catch (QueryException $e) {
                    // Race condition: row inserted by another request just now; lock below.
                }

                $row = DB::table('graduation_receipt_sequences')
                    ->where('prefix', $prefix)
                    ->lockForUpdate()
                    ->first();
            }

            $lastNumber = (int) ($row?->last_number ?? 0);

            if ($lastNumber === 0) {
                $existingCodes = DB::table('students')
                    ->where('ijazah_receipt_code', 'like', $prefix . '%')
                    ->pluck('ijazah_receipt_code');

                foreach ($existingCodes as $code) {
                    $suffix = substr((string) $code, strlen($prefix));
                    if (ctype_digit($suffix)) {
                        $lastNumber = max($lastNumber, (int) $suffix);
                    }
                }
            }

            $next = $lastNumber + 1;

            DB::table('graduation_receipt_sequences')
                ->where('prefix', $prefix)
                ->update([
                    'last_number' => $next,
                    'updated_at' => now(),
                ]);

            return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        });
    }
}

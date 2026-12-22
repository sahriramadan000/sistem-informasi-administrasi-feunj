<?php

namespace App\Exports;

use App\Models\Student;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Export Rekap Kelengkapan Wisuda, Pengambilan Ijazah & Data Publikasi Jurnal (Akreditasi).
 */
class GraduationAccreditationExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function __construct(private readonly Collection $students)
    {
    }

    public function collection(): Collection
    {
        return $this->students;
    }

    public function headings(): array
    {
        return [
            'NIM',
            'Nama Mahasiswa',
            'Program Studi',
            'Jenjang',
            'Periode Semester',
            'Tanggal Lulus',
            'No. HP',
            'Status Wisuda',
            'Status Ijazah',
            'Kode Tanda Terima',
            'Tanggal Ambil Ijazah',
            'Nama Jurnal',
            'Link Jurnal',
        ];
    }

    /**
     * @param Student $student
     */
    public function map($student): array
    {
        // Cari metadata jurnal dari seluruh submission mahasiswa (dinamis berdasarkan key metadata)
        $journalName = '-';
        $journalUrl = '-';

        foreach ($student->submissions as $sub) {
            $meta = is_array($sub->metadata) ? $sub->metadata : [];
            foreach ($meta as $key => $val) {
                if (empty($val)) {
                    continue;
                }
                if (str_contains(strtolower($key), 'nama_jurnal') && $journalName === '-') {
                    $journalName = $val;
                }
                if ((str_contains(strtolower($key), 'link_jurnal') || str_contains(strtolower($key), 'url')) && $journalUrl === '-') {
                    $journalUrl = $val;
                }
            }
        }

        return [
            $student->nim,
            $student->name,
            $student->studyProgram?->name ?? '-',
            $student->degree_level ?? $student->studyProgram?->degree_label ?? '-',
            $student->graduationPeriod?->name ?? '-',
            $student->graduation_date?->format('Y-m-d') ?? '-',
            $student->phone ?? '-',
            strtoupper(str_replace('_', ' ', $student->wisuda_status)),
            strtoupper(str_replace('_', ' ', $student->ijazah_status)),
            $student->ijazah_receipt_code ?? '-',
            $student->ijazah_picked_up_at?->format('Y-m-d H:i') ?? '-',
            $journalName,
            $journalUrl,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'EA580C'],
                ],
            ],
        ];
    }
}

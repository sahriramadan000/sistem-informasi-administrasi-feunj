<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Template Excel untuk Import Akun Mahasiswa Calon Wisudawan / Pengambilan Ijazah.
 * Kolom wajib: nim, nama, program_studi, jenjang, lulusan_semester, tanggal_lulus.
 * Kolom opsional: no_hp, gender (dilengkapi mahasiswa saat login pertama jika kosong).
 */
class StudentImportTemplateExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'nim',
            'nama',
            'program_studi',
            'jenjang',
            'lulusan_semester',
            'tanggal_lulus',
            'no_hp',
            'gender',
        ];
    }

    public function array(): array
    {
        return [
            [
                '1705621001',
                'Budi Santoso',
                'Manajemen',
                'S1',
                '124',
                '2026-08-15',
                '081234567890',
                'L',
            ],
            [
                '1706621012',
                'Siti Rahmawati',
                'Akuntansi',
                'S1',
                '124',
                '2026-08-15',
                '',
                '',
            ],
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

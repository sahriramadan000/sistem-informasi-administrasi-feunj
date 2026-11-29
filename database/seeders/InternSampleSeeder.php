<?php

namespace Database\Seeders;

use App\Models\Intern;
use App\Models\InternPlacement;
use App\Models\InternSchool;
use App\Models\User;
use Illuminate\Database\Seeder;

class InternSampleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('is_active', true)->first();
        $defaultSup = $admin?->name ?? 'Koordinator PKL FEB UNJ';

        // 1. Master Sekolah (dinormalisasi dari Absen PKL.xlsx)
        $schoolNames = [
            'SMK Satya Bakti 2 Jakarta' => 'SMK',
            'SMKN 40 Jakarta' => 'SMK',
            'SMKN 44 Jakarta' => 'SMK',
            'SMK 17 Agustus 1945' => 'SMK',
            'SMK Muhammadiyah 7 Jakarta' => 'SMK',
            'SMKN 14 Jakarta' => 'SMK',
        ];
        $schools = [];
        foreach ($schoolNames as $name => $type) {
            $schools[$name] = InternSchool::firstOrCreate(['name' => $name], ['type' => $type]);
        }

        // 2. Master Penempatan PKL (dari Absen PKL.xlsx)
        $placementNames = [
            'SFD Lantai 2' => $defaultSup,
            'SFD Lantai 10' => $defaultSup,
            'Kartini' => $defaultSup,
        ];
        $placements = [];
        foreach ($placementNames as $name => $sup) {
            $placements[$name] = InternPlacement::firstOrCreate(
                ['name' => $name],
                ['supervisor_name' => $sup]
            );
        }

        // Hapus data contoh lama agar bersih sesuai data Absen PKL.xlsx
        Intern::query()->delete();

        // 3. 30 Siswa PKL sesuai sheet DAFTAR SISWA PKL Monthly
        $rows = [
            // SMK Satya Bakti 2 Jakarta (Jul-Aug 2026: 10 siswa)
            ['Jonathan Alvaro', 'SMK Satya Bakti 2 Jakarta', 'SFD Lantai 2', ['2026-07', '2026-08'], '2026-07-01', '2026-08-31'],
            ['Bayu Nugraha', 'SMK Satya Bakti 2 Jakarta', 'SFD Lantai 2', ['2026-07', '2026-08'], '2026-07-01', '2026-08-31'],
            ['Najwa Kamila', 'SMK Satya Bakti 2 Jakarta', 'SFD Lantai 2', ['2026-07', '2026-08'], '2026-07-01', '2026-08-31'],
            ['Thalita Noviyanti', 'SMK Satya Bakti 2 Jakarta', 'SFD Lantai 2', ['2026-07', '2026-08'], '2026-07-01', '2026-08-31'],
            ['Safhira Ramadhani', 'SMK Satya Bakti 2 Jakarta', 'SFD Lantai 2', ['2026-07', '2026-08'], '2026-07-01', '2026-08-31'],
            ['Khuriel Aini J', 'SMK Satya Bakti 2 Jakarta', 'SFD Lantai 2', ['2026-07', '2026-08'], '2026-07-01', '2026-08-31'],
            ['Ruby Zema R', 'SMK Satya Bakti 2 Jakarta', 'SFD Lantai 2', ['2026-07', '2026-08'], '2026-07-01', '2026-08-31'],
            ['Choirunnisa Aulia P', 'SMK Satya Bakti 2 Jakarta', 'SFD Lantai 2', ['2026-07', '2026-08'], '2026-07-01', '2026-08-31'],
            ['Rizky M. Mansur', 'SMK Satya Bakti 2 Jakarta', 'Kartini', ['2026-07', '2026-08'], '2026-07-01', '2026-08-31'],
            ['Fachry Anggara', 'SMK Satya Bakti 2 Jakarta', 'Kartini', ['2026-07', '2026-08'], '2026-07-01', '2026-08-31'],

            // SMKN 40 Jakarta (Jul-Sep 2026 & Dec 2026-Feb 2027: 4 siswa)
            ['Adinda Aghni Fathtia', 'SMKN 40 Jakarta', 'SFD Lantai 2', ['2026-07', '2026-08', '2026-09', '2026-12', '2027-01', '2027-02'], '2026-07-01', '2027-02-28'],
            ['Allenabell Rante', 'SMKN 40 Jakarta', 'SFD Lantai 2', ['2026-07', '2026-08', '2026-09', '2026-12', '2027-01', '2027-02'], '2026-07-01', '2027-02-28'],
            ['Almira Fitri Ayudia Lestari', 'SMKN 40 Jakarta', 'SFD Lantai 2', ['2026-07', '2026-08', '2026-09', '2026-12', '2027-01', '2027-02'], '2026-07-01', '2027-02-28'],
            ['Aida Zahwa', 'SMKN 40 Jakarta', 'SFD Lantai 10', ['2026-07', '2026-08', '2026-09', '2026-12', '2027-01', '2027-02'], '2026-07-01', '2027-02-28'],

            // SMKN 44 Jakarta (Jul-Dec 2026: 4 siswa)
            ['Caca Aliffia', 'SMKN 44 Jakarta', 'SFD Lantai 2', ['2026-07', '2026-08', '2026-09', '2026-10', '2026-11', '2026-12'], '2026-07-01', '2026-12-31'],
            ['Sivia Aulia Permana', 'SMKN 44 Jakarta', 'SFD Lantai 2', ['2026-07', '2026-08', '2026-09', '2026-10', '2026-11', '2026-12'], '2026-07-01', '2026-12-31'],
            ['Krama Nur Yuda', 'SMKN 44 Jakarta', 'Kartini', ['2026-07', '2026-08', '2026-09', '2026-10', '2026-11', '2026-12'], '2026-07-01', '2026-12-31'],
            ['Endah Nurfadilah', 'SMKN 44 Jakarta', 'Kartini', ['2026-07', '2026-08', '2026-09', '2026-10', '2026-11', '2026-12'], '2026-07-01', '2026-12-31'],

            // SMK 17 Agustus 1945 (Jul-Dec 2026: 5 siswa)
            ['Kiara Maulida Saqeena', 'SMK 17 Agustus 1945', 'SFD Lantai 2', ['2026-07', '2026-08', '2026-09', '2026-10', '2026-11', '2026-12'], '2026-07-01', '2026-12-31'],
            ['Rafhi', 'SMK 17 Agustus 1945', 'SFD Lantai 2', ['2026-07', '2026-08', '2026-09', '2026-10', '2026-11', '2026-12'], '2026-07-01', '2026-12-31'],
            ['Muhammad Hafizh Aldoni', 'SMK 17 Agustus 1945', 'SFD Lantai 2', ['2026-07', '2026-08', '2026-09', '2026-10', '2026-11', '2026-12'], '2026-07-01', '2026-12-31'],
            ['Nesya Shaqila', 'SMK 17 Agustus 1945', 'SFD Lantai 10', ['2026-07', '2026-08', '2026-09', '2026-10', '2026-11', '2026-12'], '2026-07-01', '2026-12-31'],
            ['Meilani Putri Kalalo', 'SMK 17 Agustus 1945', 'SFD Lantai 10', ['2026-07', '2026-08', '2026-09', '2026-10', '2026-11', '2026-12'], '2026-07-01', '2026-12-31'],

            // SMK Muhammadiyah 7 Jakarta (Sep 2026 - Mar 2027: 3 siswa)
            ['Azline Aura Salsabila', 'SMK Muhammadiyah 7 Jakarta', 'SFD Lantai 2', ['2026-09', '2026-10', '2026-11', '2026-12', '2027-01', '2027-02', '2027-03'], '2026-09-01', '2027-03-31'],
            ['Deli Prihatni', 'SMK Muhammadiyah 7 Jakarta', 'SFD Lantai 2', ['2026-09', '2026-10', '2026-11', '2026-12', '2027-01', '2027-02', '2027-03'], '2026-09-01', '2027-03-31'],
            ['Syifa Khairunnisa', 'SMK Muhammadiyah 7 Jakarta', 'SFD Lantai 2', ['2026-09', '2026-10', '2026-11', '2026-12', '2027-01', '2027-02', '2027-03'], '2026-09-01', '2027-03-31'],

            // SMKN 14 Jakarta (Jan - May 2027: 4 siswa)
            ['Aurel Hermalia', 'SMKN 14 Jakarta', 'SFD Lantai 2', ['2027-01', '2027-02', '2027-03', '2027-04', '2027-05'], '2027-01-01', '2027-05-31'],
            ['Karla Humaira', 'SMKN 14 Jakarta', 'SFD Lantai 2', ['2027-01', '2027-02', '2027-03', '2027-04', '2027-05'], '2027-01-01', '2027-05-31'],
            ['Ratu Khanza Purnama', 'SMKN 14 Jakarta', 'SFD Lantai 10', ['2027-01', '2027-02', '2027-03', '2027-04', '2027-05'], '2027-01-01', '2027-05-31'],
            ['Yasmin Zahra', 'SMKN 14 Jakarta', 'Kartini', ['2027-01', '2027-02', '2027-03', '2027-04', '2027-05'], '2027-01-01', '2027-05-31'],
        ];

        foreach ($rows as [$name, $schoolName, $placementName, $months, $start, $end]) {
            $school = $schools[$schoolName];
            $placement = $placements[$placementName];

            Intern::create([
                'name' => $name,
                'intern_school_id' => $school->id,
                'school_name' => $school->name,
                'intern_placement_id' => $placement->id,
                'placement_unit' => $placement->name,
                'supervisor_name' => $placement->supervisor_name,
                'start_date' => $start,
                'end_date' => $end,
                'active_months' => $months,
                'created_by' => $admin?->id,
            ]);
        }
    }
}

<?php

namespace App\Imports;

use App\Models\GraduationPeriod;
use App\Models\Student;
use App\Models\StudyProgram;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * Import akun mahasiswa dari Excel oleh Admin.
 * Password awal otomatis sama dengan NIM (wajib diganti saat login pertama).
 */
class StudentsImport implements ToCollection, WithHeadingRow
{
    public int $importedCount = 0;
    public int $skippedCount = 0;
    public array $rowErrors = [];

    private ?int $defaultPeriodId;
    private ?int $createdBy;

    public function __construct(?int $defaultPeriodId = null, ?int $createdBy = null)
    {
        $this->defaultPeriodId = $defaultPeriodId;
        $this->createdBy = $createdBy;
    }

    public function collection(Collection $rows): void
    {
        $programs = StudyProgram::all();
        $periods = GraduationPeriod::all();

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2; // +1 header, +1 zero-based

            $nim = trim((string) ($row['nim'] ?? ''));
            $name = trim((string) ($row['nama'] ?? ''));
            $prodiRaw = trim((string) ($row['program_studi'] ?? ''));
            $degreeRaw = strtoupper(trim((string) ($row['jenjang'] ?? '')));
            $semesterRaw = trim((string) ($row['lulusan_semester'] ?? ''));
            $gradDateRaw = $row['tanggal_lulus'] ?? null;
            $phone = trim((string) ($row['no_hp'] ?? '')) ?: null;
            $genderRaw = strtoupper(trim((string) ($row['gender'] ?? '')));

            // Lewati baris benar-benar kosong
            if ($nim === '' && $name === '' && $prodiRaw === '') {
                continue;
            }

            // Validasi kolom wajib
            $missing = [];
            if ($nim === '') $missing[] = 'nim';
            if ($name === '') $missing[] = 'nama';
            if ($prodiRaw === '') $missing[] = 'program_studi';
            if ($degreeRaw === '') $missing[] = 'jenjang';
            if ($semesterRaw === '' && !$this->defaultPeriodId) $missing[] = 'lulusan_semester';
            if (empty($gradDateRaw)) $missing[] = 'tanggal_lulus';

            if (!empty($missing)) {
                $this->skippedCount++;
                $this->rowErrors[] = "Baris {$rowNumber}: Kolom wajib kosong (" . implode(', ', $missing) . ').';
                continue;
            }

            if (Student::where('nim', $nim)->exists()) {
                $this->skippedCount++;
                $this->rowErrors[] = "Baris {$rowNumber}: NIM {$nim} sudah terdaftar.";
                continue;
            }

            // Parsing tanggal lulus (dukung serial number Excel maupun string)
            $graduationDate = $this->parseDate($gradDateRaw);
            if (!$graduationDate) {
                $this->skippedCount++;
                $this->rowErrors[] = "Baris {$rowNumber}: Format tanggal_lulus tidak valid ({$gradDateRaw}). Gunakan YYYY-MM-DD.";
                continue;
            }

            // Cocokkan Program Studi (auto-create jika belum ada di master agar import tidak terhambat)
            $program = $programs->first(function (StudyProgram $p) use ($prodiRaw, $degreeRaw) {
                return strcasecmp($p->name, $prodiRaw) === 0
                    && strcasecmp($p->degree_label, $degreeRaw) === 0;
            });

            if (!$program) {
                $program = StudyProgram::create([
                    'name' => $prodiRaw,
                    'degree_label' => $degreeRaw,
                    'is_active' => true,
                ]);
                $programs->push($program);
            }

            // Cocokkan Periode Semester (berdasarkan kode/nama, fallback ke periode pilihan form)
            $period = null;
            if ($semesterRaw !== '') {
                $period = $periods->first(function (GraduationPeriod $gp) use ($semesterRaw) {
                    return strcasecmp($gp->code, $semesterRaw) === 0
                        || strcasecmp($gp->name, $semesterRaw) === 0;
                });
            }
            $periodId = $period?->id ?? $this->defaultPeriodId;

            if (!$periodId) {
                $this->skippedCount++;
                $this->rowErrors[] = "Baris {$rowNumber}: Periode semester \"{$semesterRaw}\" tidak ditemukan di Master Semester.";
                continue;
            }

            // Normalisasi gender opsional (L / P)
            $gender = null;
            if (in_array($genderRaw, ['L', 'LAKI-LAKI', 'M', 'MALE'], true)) {
                $gender = 'L';
            } elseif (in_array($genderRaw, ['P', 'PEREMPUAN', 'F', 'FEMALE'], true)) {
                $gender = 'P';
            }

            Student::create([
                'nim' => $nim,
                'name' => $name,
                'phone' => $phone,
                'gender' => $gender,
                'study_program_id' => $program->id,
                'degree_level' => $degreeRaw,
                'graduation_period_id' => $periodId,
                'graduation_date' => $graduationDate,
                'password' => Hash::make($nim),
                'must_change_password' => true,
                'is_active' => true,
                'wisuda_status' => Student::WISUDA_DRAFT,
                'ijazah_status' => Student::IJAZAH_DRAFT,
                'created_by' => $this->createdBy,
            ]);

            $this->importedCount++;
        }
    }

    private function parseDate($value): ?string
    {
        try {
            if (is_numeric($value)) {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->toDateString();
            }

            return Carbon::parse(trim((string) $value))->toDateString();
        } catch (\Throwable $e) {
            return null;
        }
    }
}

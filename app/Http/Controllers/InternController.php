<?php

namespace App\Http\Controllers;

use App\Models\Intern;
use App\Models\InternPlacement;
use App\Models\InternSchool;
use App\Models\User;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
class InternController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()?->canAccessInterns()) {
                abort(403, 'Anda tidak memiliki izin akses ke Modul Absensi Anak Magang.');
            }
            return $next($request);
        });
    }

    /**
     * Dashboard 1 Tahun Pemantauan Anak Magang / PKL.
     */
    public function dashboard(Request $request)
    {
        $baseYear = (int) $request->query('year', now()->month >= 7 ? now()->year : now()->year - 1);
        $baseYear = max(2020, min(2100, $baseYear));
        $periodMode = $request->query('mode', 'academic') === 'calendar' ? 'calendar' : 'academic';

        $shortMonthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $monthsList = [];
        for ($i = 0; $i < 12; $i++) {
            $c = $periodMode === 'academic'
                ? Carbon::create($baseYear, 7, 1)->addMonths($i)
                : Carbon::create($baseYear, 1, 1)->addMonths($i);

            $monthsList[] = [
                'year' => $c->year,
                'month' => $c->month,
                'ym' => $c->format('Y-m'),
                'label' => ($shortMonthNames[$c->month] ?? '') . ' ' . $c->format('y'),
                'is_current' => ($c->year === now()->year && $c->month === now()->month),
            ];
        }

        $allInterns = Intern::where('is_cancelled', false)
            ->orderBy('school_name')
            ->orderBy('name')
            ->get();

        $monthlyTotals = array_fill(0, 12, 0);
        $schoolRows = [];
        $placementStats = [];
        $yearStudentIds = [];

        foreach ($allInterns as $intern) {
            $activeInAnyMonth = false;
            $sName = $intern->school_name ?: 'Lainnya';
            $pName = $intern->placement_unit ?: 'Belum Ditempatkan';

            if (!isset($schoolRows[$sName])) {
                $schoolRows[$sName] = [
                    'name' => $sName,
                    'counts' => array_fill(0, 12, 0),
                    'unique_students' => 0,
                ];
            }
            if (!isset($placementStats[$pName])) {
                $placementStats[$pName] = [
                    'name' => $pName,
                    'active_now' => 0,
                    'total_year' => 0,
                ];
            }

            foreach ($monthsList as $idx => $m) {
                if ($intern->isActiveInMonth($m['year'], $m['month'])) {
                    $monthlyTotals[$idx]++;
                    $schoolRows[$sName]['counts'][$idx]++;
                    $activeInAnyMonth = true;
                    if ($m['is_current']) {
                        $placementStats[$pName]['active_now']++;
                    }
                }
            }

            if ($activeInAnyMonth) {
                $yearStudentIds[$intern->id] = true;
                $schoolRows[$sName]['unique_students']++;
                $placementStats[$pName]['total_year']++;
            }
        }

        // Filter out schools/placements with 0 students in the selected 1-year window
        $schoolMatrix = array_values(array_filter($schoolRows, fn ($r) => $r['unique_students'] > 0));
        usort($schoolMatrix, fn ($a, $b) => $b['unique_students'] <=> $a['unique_students']);

        $placementBreakdown = array_values(array_filter($placementStats, fn ($p) => $p['total_year'] > 0));
        usort($placementBreakdown, fn ($a, $b) => $b['total_year'] <=> $a['total_year']);

        $peakCount = max($monthlyTotals ?: [0]);
        $peakIdx = array_search($peakCount, $monthlyTotals, true);
        $peakLabel = ($peakIdx !== false && isset($monthsList[$peakIdx])) ? $monthsList[$peakIdx]['label'] : '-';

        $kpi = [
            'active_now' => Intern::currentlyActive()->count(),
            'total_year' => count($yearStudentIds),
            'schools_count' => count($schoolMatrix),
            'placements_count' => count($placementBreakdown),
            'peak_label' => $peakLabel,
            'peak_count' => $peakCount,
        ];

        $periodLabel = $periodMode === 'academic'
            ? "Jul {$baseYear} – Jun " . ($baseYear + 1)
            : "Jan – Des {$baseYear}";

        return view('interns.dashboard', compact(
            'baseYear',
            'periodMode',
            'periodLabel',
            'monthsList',
            'monthlyTotals',
            'schoolMatrix',
            'placementBreakdown',
            'kpi'
        ));
    }

    public function index(Request $request)
    {
        $query = Intern::query();

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('student_id_number', 'like', "%{$s}%")
                  ->orWhere('school_name', 'like', "%{$s}%")
                  ->orWhere('placement_unit', 'like', "%{$s}%")
                  ->orWhere('supervisor_name', 'like', "%{$s}%");
            });
        }

        if ($request->filled('placement_unit')) {
            $query->where('placement_unit', $request->placement_unit);
        }

        if ($request->filled('school_name')) {
            $query->where('school_name', $request->school_name);
        }

        if ($request->filled('status')) {
            $allFiltered = $query->orderBy('school_name')->orderBy('name')->get()
                ->filter(fn ($i) => $i->computed_status === $request->status)
                ->pluck('id');
            $query->whereIn('id', $allFiltered);
        }

        $interns = $query->orderByRaw('is_cancelled ASC')
            ->orderBy('school_name', 'asc')
            ->orderBy('name', 'asc')
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'active' => Intern::currentlyActive()->count(),
            'total' => Intern::count(),
            'schools' => InternSchool::count(),
            'placements' => InternPlacement::count(),
        ];

        $masterSchools = InternSchool::withCount('interns')->orderBy('name')->get();
        $masterPlacements = InternPlacement::withCount('interns')->orderBy('name')->get();
        $systemUsers = User::where('is_active', true)->orderBy('name')->get(['id', 'name', 'role']);

        return view('interns.index', compact(
            'interns',
            'stats',
            'masterSchools',
            'masterPlacements',
            'systemUsers'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'intern_school_id' => 'required|exists:intern_schools,id',
            'intern_placement_id' => 'required|exists:intern_placements,id',
            'supervisor_name' => 'nullable|string|max:150',
            'supervisor_nip' => 'nullable|string|max:60',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'active_months' => 'nullable|array',
            'active_months.*' => 'regex:/^\d{4}-\d{2}$/',
            'student_id_number' => 'nullable|string|max:60',
            'major' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:30',
            'notes' => 'nullable|string|max:500',
        ]);

        $school = InternSchool::findOrFail($validated['intern_school_id']);
        $placement = InternPlacement::findOrFail($validated['intern_placement_id']);

        $validated['school_name'] = $school->name;
        $validated['placement_unit'] = $placement->name;
        if (empty($validated['supervisor_name']) && $placement->supervisor_name) {
            $validated['supervisor_name'] = $placement->supervisor_name;
        }
        $validated['active_months'] = !empty($validated['active_months'])
            ? array_values(array_unique($validated['active_months']))
            : null;
        $validated['created_by'] = auth()->id();

        $intern = Intern::create($validated);

        AuditLogService::log('create', 'Intern', $intern->id, [
            'event' => 'intern_created',
            'name' => $intern->name,
            'school_name' => $intern->school_name,
            'placement_unit' => $intern->placement_unit,
        ]);

        return redirect()->route('interns.index')
            ->with('success', "Data siswa PKL/Magang \"{$intern->name}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Intern $intern)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'intern_school_id' => 'required|exists:intern_schools,id',
            'intern_placement_id' => 'required|exists:intern_placements,id',
            'supervisor_name' => 'nullable|string|max:150',
            'supervisor_nip' => 'nullable|string|max:60',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'active_months' => 'nullable|array',
            'active_months.*' => 'regex:/^\d{4}-\d{2}$/',
            'student_id_number' => 'nullable|string|max:60',
            'major' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:30',
            'is_cancelled' => 'nullable|boolean',
            'notes' => 'nullable|string|max:500',
        ]);

        $school = InternSchool::findOrFail($validated['intern_school_id']);
        $placement = InternPlacement::findOrFail($validated['intern_placement_id']);

        $validated['school_name'] = $school->name;
        $validated['placement_unit'] = $placement->name;
        $validated['active_months'] = !empty($validated['active_months'])
            ? array_values(array_unique($validated['active_months']))
            : null;
        $validated['is_cancelled'] = $request->boolean('is_cancelled');

        $intern->update($validated);

        AuditLogService::log('update', 'Intern', $intern->id, [
            'event' => 'intern_updated',
            'name' => $intern->name,
            'placement_unit' => $intern->placement_unit,
        ]);

        return redirect()->route('interns.index')
            ->with('success', "Data siswa PKL/Magang \"{$intern->name}\" berhasil diperbarui.");
    }

    public function destroy(Intern $intern)
    {
        $name = $intern->name;
        $id = $intern->id;
        $intern->delete();

        AuditLogService::log('delete', 'Intern', $id, [
            'event' => 'intern_deleted',
            'name' => $name,
        ]);

        return redirect()->route('interns.index')
            ->with('success', "Data siswa PKL/Magang \"{$name}\" berhasil dihapus.");
    }

    // ── Master Data Sekolah (Halaman Terpisah + Quick Add JSON) ──
    public function schools()
    {
        $schools = InternSchool::withCount('interns')->orderBy('name')->get();
        return view('interns.schools', compact('schools'));
    }

    public function storeSchool(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:180|unique:intern_schools,name',
            'type' => 'nullable|string|max:40',
        ]);

        $school = InternSchool::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'school' => $school]);
        }

        return redirect()->route('interns.schools.index')
            ->with('success', "Sekolah/Instansi \"{$school->name}\" berhasil ditambahkan.");
    }

    public function updateSchool(Request $request, InternSchool $school)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:180|unique:intern_schools,name,' . $school->id,
            'type' => 'nullable|string|max:40',
        ]);

        $school->update($validated);
        $school->interns()->update(['school_name' => $school->name]);

        return redirect()->route('interns.schools.index')
            ->with('success', "Master Sekolah \"{$school->name}\" berhasil diperbarui.");
    }

    public function destroySchool(InternSchool $school)
    {
        $name = $school->name;
        $school->delete();

        return redirect()->route('interns.schools.index')
            ->with('success', "Master Sekolah \"{$name}\" dihapus.");
    }

    // ── Master Data Penempatan (Halaman Terpisah + Quick Add JSON) ──
    public function placements()
    {
        $placements = InternPlacement::withCount('interns')->orderBy('name')->get();
        $systemUsers = User::where('is_active', true)->orderBy('name')->get(['id', 'name', 'role']);
        return view('interns.placements', compact('placements', 'systemUsers'));
    }

    public function storePlacement(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150|unique:intern_placements,name',
            'supervisor_name' => 'nullable|string|max:150',
            'supervisor_nip' => 'nullable|string|max:60',
        ]);

        $placement = InternPlacement::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'placement' => $placement]);
        }

        return redirect()->route('interns.placements.index')
            ->with('success', "Lokasi Penempatan \"{$placement->name}\" berhasil ditambahkan.");
    }

    public function updatePlacement(Request $request, InternPlacement $placement)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150|unique:intern_placements,name,' . $placement->id,
            'supervisor_name' => 'nullable|string|max:150',
            'supervisor_nip' => 'nullable|string|max:60',
        ]);

        $placement->update($validated);
        $placement->interns()->update(['placement_unit' => $placement->name]);

        return redirect()->route('interns.placements.index')
            ->with('success', "Master Penempatan \"{$placement->name}\" berhasil diperbarui.");
    }

    public function destroyPlacement(InternPlacement $placement)
    {
        $name = $placement->name;
        $placement->delete();

        return redirect()->route('interns.placements.index')
            ->with('success', "Master Penempatan \"{$name}\" dihapus.");
    }

    /**
     * Halaman Live Preview & Export PDF Absensi Bulanan.
     * Fokus 1 format: Landscape Per Minggu (Senin-Jumat), dikelompokkan per Penempatan,
     * 2 baris per siswa: Jam (Masuk | Pulang) & TTD (TTD Masuk | TTD Pulang).
     */
    public function attendancePreview(Request $request)
    {
        $month = max(1, min(12, (int) $request->query('month', now()->month)));
        $year = max(2020, min(2100, (int) $request->query('year', now()->year)));
        $placementUnit = (string) $request->query('placement_unit', '');

        $query = Intern::activeInMonth($year, $month);
        if ($placementUnit !== '') {
            $query->where('placement_unit', $placementUnit);
        }

        $activeInterns = $query->orderBy('placement_unit')->orderBy('name')->get();
        $groupedInterns = $activeInterns->groupBy('placement_unit');
        $units = Intern::activeInMonth($year, $month)->distinct()->orderBy('placement_unit')->pluck('placement_unit');

        $monthDate = Carbon::create($year, $month, 1);
        $daysInMonth = $monthDate->daysInMonth;
        $dayNamesId = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $monthNamesId = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $shortMonthNamesId = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agst',
            9 => 'Sept', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $weeksMap = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $c = Carbon::create($year, $month, $d);
            if ($c->isWeekend()) {
                continue;
            }
            $weekKey = $c->isoWeekYear . '-W' . str_pad((string) $c->isoWeek, 2, '0', STR_PAD_LEFT);
            $weeksMap[$weekKey][] = [
                'day' => $d,
                'date_str' => $c->format('d/m/Y'),
                'short_header' => $dayNamesId[$c->dayOfWeek] . ', ' . $d . ' ' . ($shortMonthNamesId[$month] ?? ''),
                'day_name' => $dayNamesId[$c->dayOfWeek],
            ];
        }

        $workdayChunks = array_values($weeksMap);
        $monthLabel = ($monthNamesId[$month] ?? '') . ' ' . $year;

        // Auto-pack minggu ke halaman A4 Landscape berdasarkan jumlah siswa di tiap penempatan
        // Tinggi 1 blok minggu ≈ 15mm (judul minggu + header tabel) + (jumlah siswa * 11mm)
        $packedPages = [];
        foreach ($groupedInterns as $unitName => $unitInterns) {
            $blockHeight = 16 + ($unitInterns->count() * 11.5);
            $unitPages = [];
            $currentWeeks = [];
            $usedY = 24; // header dokumen kotak pada setiap halaman

            foreach ($workdayChunks as $wIdx => $wDays) {
                $isLastWeek = ($wIdx === count($workdayChunks) - 1);
                $neededBottom = $isLastWeek ? 35 : 8; // sisakan ~35mm untuk blok TTD yang lebih lega
                $maxPageY = 194 - $neededBottom;

                if (!empty($currentWeeks) && ($usedY + $blockHeight) > $maxPageY) {
                    $unitPages[] = $currentWeeks;
                    $currentWeeks = [];
                    $usedY = 24; // header dokumen kotak pada setiap halaman
                }
                $currentWeeks[] = [
                    'week_num' => $wIdx + 1,
                    'days' => $wDays,
                ];
                $usedY += $blockHeight + 4;
            }

            if (!empty($currentWeeks)) {
                $unitPages[] = $currentWeeks;
            }

            foreach ($unitPages as $pIdx => $pWeeks) {
                $packedPages[] = [
                    'unit_name' => $unitName,
                    'interns' => $unitInterns->values(),
                    'weeks' => $pWeeks,
                    'is_first_for_unit' => ($pIdx === 0),
                    'is_last_for_unit' => ($pIdx === count($unitPages) - 1),
                ];
            }
        }

        return view('interns.attendance-preview', compact(
            'activeInterns',
            'groupedInterns',
            'packedPages',
            'units',
            'month',
            'year',
            'monthLabel',
            'monthNamesId',
            'placementUnit',
            'workdayChunks'
        ));
    }

    public function logExport(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2100',
            'intern_count' => 'required|integer|min:1|max:500',
            'placement_unit' => 'nullable|string|max:150',
        ]);

        AuditLogService::log('create', 'Intern', null, [
            'event' => 'attendance_pdf_exported',
            'month' => (int) $validated['month'],
            'year' => (int) $validated['year'],
            'intern_count' => (int) $validated['intern_count'],
            'placement_unit' => $validated['placement_unit'] ?: 'Semua Penempatan',
        ]);

        return response()->json(['success' => true]);
    }

    // ── Export Template & Import Excel: Master Sekolah ──
    public function downloadSchoolTemplate()
    {
        return $this->streamExcelTemplate(
            'Template_Import_Master_Sekolah.xlsx',
            ['nama_sekolah', 'jenjang'],
            [
                ['SMKN 40 Jakarta', 'SMK'],
                ['Universitas Negeri Jakarta', 'Universitas'],
                ['Politeknik Negeri Jakarta', 'Politeknik'],
            ]
        );
    }

    public function importSchools(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv|max:5120']);
        $rows = $this->readExcelRows($request->file('file')->getRealPath());
        $imported = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $name = trim((string) ($row[0] ?? ''));
            if ($name === '') {
                $skipped++;
                continue;
            }
            $type = trim((string) ($row[1] ?? 'SMK')) ?: 'SMK';
            InternSchool::firstOrCreate(['name' => $name], ['type' => $type]);
            $imported++;
        }

        AuditLogService::log('create', 'Intern', null, [
            'event' => 'schools_imported',
            'imported' => $imported,
            'skipped' => $skipped,
        ]);

        return redirect()->route('interns.schools.index')
            ->with('success', "Import Master Sekolah selesai: {$imported} diproses, {$skipped} dilewati.");
    }

    // ── Export Template & Import Excel: Master Penempatan ──
    public function downloadPlacementTemplate()
    {
        return $this->streamExcelTemplate(
            'Template_Import_Master_Penempatan.xlsx',
            ['nama_penempatan'],
            [
                ['SFD Lantai 2'],
                ['SFD Lantai 10'],
                ['Kartini'],
            ]
        );
    }

    public function importPlacements(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv|max:5120']);
        $rows = $this->readExcelRows($request->file('file')->getRealPath());
        $imported = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $name = trim((string) ($row[0] ?? ''));
            if ($name === '') {
                $skipped++;
                continue;
            }
            InternPlacement::firstOrCreate(['name' => $name]);
            $imported++;
        }

        AuditLogService::log('create', 'Intern', null, [
            'event' => 'placements_imported',
            'imported' => $imported,
            'skipped' => $skipped,
        ]);

        return redirect()->route('interns.placements.index')
            ->with('success', "Import Master Penempatan selesai: {$imported} diproses, {$skipped} dilewati.");
    }

    // ── Export Template & Import Excel: Data Anak Magang ──
    public function downloadInternTemplate()
    {
        return $this->streamExcelTemplate(
            'Template_Import_Anak_Magang.xlsx',
            ['nama_siswa', 'asal_sekolah', 'penempatan_pkl', 'tanggal_mulai', 'tanggal_selesai', 'nis_nim', 'jurusan', 'no_hp'],
            [
                ['Aulia Rahmawati', 'SMKN 40 Jakarta', 'SFD Lantai 2', '2026-07-01', '2026-09-30', '2026001', 'Akuntansi', '081234567890'],
                ['Bagas Pratama', 'SMK Satya Bakti 2 Jakarta', 'Kartini', '2026-07-01', '2026-08-31', '', 'Perkantoran', ''],
            ]
        );
    }

    public function importInterns(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv|max:5120']);
        $rows = $this->readExcelRows($request->file('file')->getRealPath());
        $imported = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $name = trim((string) ($row[0] ?? ''));
            $schoolName = trim((string) ($row[1] ?? ''));
            $placementName = trim((string) ($row[2] ?? ''));
            $start = $this->parseExcelDateValue($row[3] ?? null);
            $end = $this->parseExcelDateValue($row[4] ?? null);

            if ($name === '' || $schoolName === '' || $placementName === '' || !$start || !$end || $end->lt($start)) {
                $skipped++;
                continue;
            }

            $school = InternSchool::firstOrCreate(['name' => $schoolName], ['type' => 'SMK']);
            $placement = InternPlacement::firstOrCreate(['name' => $placementName]);

            Intern::create([
                'name' => $name,
                'intern_school_id' => $school->id,
                'school_name' => $school->name,
                'intern_placement_id' => $placement->id,
                'placement_unit' => $placement->name,
                'start_date' => $start->toDateString(),
                'end_date' => $end->toDateString(),
                'student_id_number' => trim((string) ($row[5] ?? '')) ?: null,
                'major' => trim((string) ($row[6] ?? '')) ?: null,
                'phone' => trim((string) ($row[7] ?? '')) ?: null,
                'created_by' => auth()->id(),
            ]);
            $imported++;
        }

        AuditLogService::log('create', 'Intern', null, [
            'event' => 'interns_imported',
            'imported' => $imported,
            'skipped' => $skipped,
        ]);

        return redirect()->route('interns.index')
            ->with('success', "Import Data Anak Magang selesai: {$imported} berhasil diimpor, {$skipped} dilewati.");
    }

    private function streamExcelTemplate(string $filename, array $headers, array $sampleRows)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        foreach ($headers as $cIdx => $h) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cIdx + 1);
            $sheet->setCellValue("{$colLetter}1", $h);
            $sheet->getStyle("{$colLetter}1")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FF4D00']],
            ]);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        foreach ($sampleRows as $rIdx => $row) {
            $excelRow = $rIdx + 2;
            foreach ($row as $cIdx => $val) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($cIdx + 1);
                $sheet->setCellValueExplicit("{$colLetter}{$excelRow}", (string) $val, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            }
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function readExcelRows(string $filePath): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);
        if (count($rows) <= 1) {
            return [];
        }
        array_shift($rows); // buang baris header
        return $rows;
    }

    private function parseExcelDateValue($val): ?Carbon
    {
        if ($val === null || $val === '') {
            return null;
        }
        try {
            if (is_numeric($val)) {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $val));
            }
            $str = trim((string) $val);
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $str)) {
                return Carbon::createFromFormat('d/m/Y', $str);
            }
            return Carbon::parse($str);
        } catch (\Throwable $e) {
            return null;
        }
    }
}

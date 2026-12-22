<?php

namespace App\Http\Controllers\Graduation;

use App\Http\Controllers\Controller;
use App\Models\GraduationPeriod;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * CRUD Master Semester / Periode Wisuda & Pengambilan Ijazah.
 */
class GraduationPeriodController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->canAccessGraduation()) {
                abort(403, 'Anda tidak memiliki akses ke Modul Pemberkasan Wisuda & Pengambilan Ijazah.');
            }

            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $query = GraduationPeriod::withCount('students');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('academic_year', 'like', "%{$search}%");
            });
        }

        if ($request->filled('semester') && in_array($request->semester, ['ganjil', 'genap'], true)) {
            $query->where('semester', $request->semester);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $perPage = in_array((int) $request->get('per_page', 15), [15, 25, 50], true)
            ? (int) $request->get('per_page', 15)
            : 15;

        $periods = $query->orderByDesc('is_active')->orderByDesc('id')->paginate($perPage)->withQueryString();

        return view('graduation.periods.index', compact('periods', 'perPage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:30|unique:graduation_periods,code',
            'name' => 'required|string|max:120',
            'academic_year' => 'required|string|max:20',
            'semester' => ['required', Rule::in(['ganjil', 'genap'])],
            'submission_open_at' => 'nullable|date',
            'submission_close_at' => 'nullable|date|after_or_equal:submission_open_at',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            $validated['is_active'] = $request->has('is_active');
            $validated['created_by'] = auth()->id();

            $period = GraduationPeriod::create($validated);

            AuditLogService::log('create', 'GraduationPeriod', $period->id, [
                'code' => $period->code,
                'name' => $period->name,
            ]);

            return redirect()
                ->route('graduation.periods.index')
                ->with('success', "Periode {$period->name} berhasil ditambahkan.");
        } catch (\Throwable $e) {
            return $this->handleError($e, 'GraduationPeriodController.store', 'Gagal menambahkan periode wisuda.');
        }
    }

    public function update(Request $request, GraduationPeriod $period)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('graduation_periods', 'code')->ignore($period->id)],
            'name' => 'required|string|max:120',
            'academic_year' => 'required|string|max:20',
            'semester' => ['required', Rule::in(['ganjil', 'genap'])],
            'submission_open_at' => 'nullable|date',
            'submission_close_at' => 'nullable|date|after_or_equal:submission_open_at',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            $validated['is_active'] = $request->has('is_active');
            $period->update($validated);

            AuditLogService::log('update', 'GraduationPeriod', $period->id, [
                'code' => $period->code,
                'name' => $period->name,
            ]);

            return redirect()
                ->route('graduation.periods.index')
                ->with('success', "Periode {$period->name} berhasil diperbarui.");
        } catch (\Throwable $e) {
            return $this->handleError($e, 'GraduationPeriodController.update', 'Gagal memperbarui periode wisuda.');
        }
    }

    public function destroy(GraduationPeriod $period)
    {
        if ($period->students()->exists()) {
            return back()->with('error', 'Periode tidak dapat dihapus karena masih memiliki data mahasiswa. Nonaktifkan saja.');
        }

        try {
            $name = $period->name;
            $periodId = $period->id;
            $period->delete();

            AuditLogService::log('delete', 'GraduationPeriod', $periodId, ['name' => $name]);

            return redirect()
                ->route('graduation.periods.index')
                ->with('success', "Periode {$name} berhasil dihapus.");
        } catch (\Throwable $e) {
            return $this->handleError($e, 'GraduationPeriodController.destroy', 'Gagal menghapus periode wisuda.');
        }
    }
}

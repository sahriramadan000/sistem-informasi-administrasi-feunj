<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\Master\LetterType;

/**
 * Controller untuk halaman dashboard
 */
class DashboardController extends Controller
{
    /**
     * Inisialisasi middleware
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if ($user && !$user->isAdmin() && !$user->can_access_letters) {
                if ($user->can_access_archives) {
                    return redirect()->route('archives.index');
                }
                if ($user->can_access_legalizations) {
                    return redirect()->route('legalizations.dashboard');
                }
                if ($user->can_access_room_reservations) {
                    return redirect()->route('room-reservations.dashboard');
                }
                abort(403, 'Anda tidak memiliki akses ke Modul Persuratan.');
            }
            return $next($request);
        });
    }

    /**
     * Menampilkan halaman dashboard dengan statistik
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            $currentUser = auth()->user();

            // Statistik dasar - hanya surat aktif & sesuai izin klasifikasi keamanan
            $totalLetters = Letter::active()->visibleTo($currentUser)->count();
            $currentYearLetters = Letter::active()->visibleTo($currentUser)->where('year', date('Y'))->count();
            $currentMonthLetters = Letter::active()
                ->visibleTo($currentUser)
                ->whereYear('created_at', date('Y'))
                ->whereMonth('created_at', date('m'))
                ->count();

            // Statistik surat yang dinonaktifkan
            $inactiveLetters = Letter::where('is_active', false)->visibleTo($currentUser)->count();
            $inactiveLettersThisYear = Letter::where('is_active', false)
                ->visibleTo($currentUser)
                ->where('year', date('Y'))
                ->count();
            $inactiveLettersThisMonth = Letter::where('is_active', false)
                ->visibleTo($currentUser)
                ->whereYear('created_at', date('Y'))
                ->whereMonth('created_at', date('m'))
                ->count();

            // Surat terbaru - hanya surat aktif & boleh diakses
            $recentLetters = Letter::with(['signatory', 'classification'])
                ->active()
                ->visibleTo($currentUser)
                ->orderBy('created_at', 'desc')
                ->orderBy('running_number', 'desc')
                ->limit(5)
                ->get();

            // Statistik per tahun - hanya surat aktif & boleh diakses
            $lettersByYear = Letter::selectRaw('year, COUNT(*) as count')
                ->active()
                ->visibleTo($currentUser)
                ->groupBy('year')
                ->orderBy('year', 'desc')
                ->get();

            // Statistik surat per jenis (untuk semua waktu) - hanya surat aktif & boleh diakses
            $lettersByType = Letter::selectRaw('letter_type_id, COUNT(*) as count')
                ->with('letterType')
                ->active()
                ->visibleTo($currentUser)
                ->groupBy('letter_type_id')
                ->orderBy('count', 'desc')
                ->get();

            // Statistik surat per jenis tahun ini - hanya surat aktif & boleh diakses
            $lettersByTypeThisYear = Letter::selectRaw('letter_type_id, COUNT(*) as count')
                ->with('letterType')
                ->active()
                ->visibleTo($currentUser)
                ->where('year', date('Y'))
                ->groupBy('letter_type_id')
                ->orderBy('count', 'desc')
                ->get();

            // Hitung total surat untuk percentage
            $totalLettersThisYear = $lettersByTypeThisYear->sum('count');

            // Data performa seluruh kontributor (hitung hanya surat yang terlihat oleh user saat ini)
            $lettersByUser = \App\Models\User::withCount(['letters' => function ($q) use ($currentUser) {
                $q->visibleTo($currentUser);
            }])
                ->orderBy('letters_count', 'desc')
                ->get();

            return view('dashboard.index', compact(
                'totalLetters',
                'currentYearLetters',
                'currentMonthLetters',
                'inactiveLetters',
                'inactiveLettersThisYear',
                'inactiveLettersThisMonth',
                'recentLetters',
                'lettersByYear',
                'lettersByType',
                'lettersByTypeThisYear',
                'totalLettersThisYear',
                'lettersByUser'
            ));
        } catch (\Throwable $e) {
            return $this->handleError($e, 'DashboardController.index', 'Gagal memuat dashboard. Silakan refresh halaman.');
        }
    }
}

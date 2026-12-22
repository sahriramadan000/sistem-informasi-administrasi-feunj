<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Memastikan akun mahasiswa yang sedang login masih aktif.
 * Jika akun sudah dinonaktifkan (mis. ijazah sudah diambil), sesi langsung diakhiri.
 */
class EnsureStudentIsActive
{
    private const INACTIVE_MESSAGE = 'Akun Anda sudah tidak aktif (proses pengambilan ijazah telah selesai atau akun dinonaktifkan).';

    public function handle(Request $request, Closure $next): Response
    {
        $student = Auth::guard('student')->user();

        if ($student && !$student->is_active) {
            Log::info('Inactive student session terminated', [
                'student_id' => $student->id,
                'nim' => $student->nim,
                'ip' => $request->ip(),
            ]);

            Auth::guard('student')->logout();

            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => self::INACTIVE_MESSAGE,
                ], Response::HTTP_FORBIDDEN);
            }

            return redirect()
                ->route('student.login')
                ->withErrors(['nim' => self::INACTIVE_MESSAGE]);
        }

        return $next($request);
    }
}

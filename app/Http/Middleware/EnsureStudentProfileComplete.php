<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mengarahkan mahasiswa ke halaman onboarding jika password awal belum diubah
 * atau data profil wajib (No HP, Gender, Jalur Masuk) belum lengkap.
 */
class EnsureStudentProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $student = Auth::guard('student')->user();

        if ($student && $student->needsOnboarding()) {
            if (!$request->routeIs('student.onboarding.*', 'student.logout')) {
                return redirect()
                    ->route('student.onboarding.show')
                    ->with('info', 'Silakan ubah password awal dan lengkapi data profil Anda terlebih dahulu.');
            }
        }

        return $next($request);
    }
}

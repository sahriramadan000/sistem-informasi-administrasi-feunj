<?php

namespace App\Http\Controllers\StudentPortal;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Autentikasi Portal Mahasiswa (Guard: student, Login via NIM).
 */
class StudentAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('student_portal.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nim' => 'required|string|max:30',
            'password' => 'required|string',
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $nim = trim($credentials['nim']);
        $student = Student::where('nim', $nim)->first();

        if ($student && !$student->is_active) {
            return back()
                ->withInput($request->only('nim'))
                ->withErrors([
                    'nim' => 'Akun Anda sudah tidak aktif (proses pengambilan ijazah telah selesai atau akun dinonaktifkan).',
                ]);
        }

        if (Auth::guard('student')->attempt(['nim' => $nim, 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            /** @var Student $loggedIn */
            $loggedIn = Auth::guard('student')->user();
            if ($loggedIn->needsOnboarding()) {
                return redirect()->route('student.onboarding.show');
            }

            return redirect()->intended(route('student.dashboard'));
        }

        return back()
            ->withInput($request->only('nim'))
            ->withErrors(['nim' => 'NIM atau password tidak sesuai.']);
    }

    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('student.login');
    }
}

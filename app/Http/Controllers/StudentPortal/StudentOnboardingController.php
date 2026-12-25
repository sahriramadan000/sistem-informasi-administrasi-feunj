<?php

namespace App\Http\Controllers\StudentPortal;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Onboarding wajib saat mahasiswa login pertama:
 * ubah password awal (tidak boleh sama dengan NIM) & lengkapi profil wajib.
 */
class StudentOnboardingController extends Controller
{
    public function show()
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();
        $student->load(['studyProgram', 'graduationPeriod']);

        if (!$student->needsOnboarding()) {
            return redirect()->route('student.dashboard');
        }

        return view('student_portal.onboarding', compact('student'));
    }

    public function store(Request $request)
    {
        /** @var Student $student */
        $student = Auth::guard('student')->user();

        $rules = [
            'phone' => 'required|string|min:9|max:25',
            'gender' => ['required', Rule::in(['L', 'P'])],
            'entry_type' => ['required', Rule::in(['reguler', 'rpl', 'pindahan'])],
            'email' => 'nullable|email|max:150',
            'thesis_title' => 'nullable|string|max:500',
        ];

        if ($student->must_change_password) {
            $rules['password'] = [
                'required',
                'string',
                'min:8',
                'confirmed',
                function ($attribute, $value, $fail) use ($student) {
                    if (trim((string) $value) === $student->nim) {
                        $fail('Password baru tidak boleh sama dengan NIM Anda.');
                    }
                },
            ];
        }

        $validated = $request->validate($rules, [
            'phone.required' => 'Nomor HP/WhatsApp aktif wajib diisi.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'entry_type.required' => 'Jalur masuk kuliah wajib dipilih.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $updateData = [
            'phone' => trim($validated['phone']),
            'gender' => $validated['gender'],
            'entry_type' => $validated['entry_type'],
            'email' => !empty($validated['email']) ? trim($validated['email']) : $student->email,
            'thesis_title' => !empty($validated['thesis_title']) ? trim($validated['thesis_title']) : $student->thesis_title,
            'profile_completed_at' => $student->profile_completed_at ?? now(),
        ];

        if ($student->must_change_password && !empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
            $updateData['must_change_password'] = false;
        }

        $student->update($updateData);

        if (!empty($updateData['password'])) {
            $request->session()->regenerate();
        }

        return redirect()
            ->route('student.dashboard')
            ->with('success', 'Profil & password Anda berhasil disimpan. Selamat datang di Portal Wisuda FEB UNJ!');
    }
}

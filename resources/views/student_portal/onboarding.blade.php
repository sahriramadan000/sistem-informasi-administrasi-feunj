@extends('student_portal.layout')

@section('title', 'Lengkapi Profil & Ubah Password')

@section('content')
<div class="sp-enter max-w-2xl mx-auto space-y-4">
    {{-- Unified FEB Orange Silk-Wave Hero Card + Compact Academic Identity Strip --}}
    <div class="sp-surface overflow-hidden">
        <div class="relative overflow-hidden px-4 py-5 sm:px-6 sm:py-6 text-white"
            style="background: linear-gradient(135deg, #FF6226 0%, #EA4A0A 52%, #C93300 100%);">
            {{-- Decorative Ambient Glow & Asymmetric Silk Waves --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <div class="absolute -top-16 -right-12 w-72 h-72 rounded-full"
                    style="background: radial-gradient(circle, rgba(255,214,170,0.32) 0%, rgba(255,214,170,0) 70%);"></div>
                <div class="absolute -bottom-20 -left-12 w-60 h-60 rounded-full"
                    style="background: radial-gradient(circle, rgba(255,255,255,0.14) 0%, rgba(255,255,255,0) 72%);"></div>

                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 800 220" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="spOnboardWave1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.16" />
                            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.03" />
                        </linearGradient>
                        <linearGradient id="spOnboardWave2" x1="100%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.12" />
                            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.02" />
                        </linearGradient>
                    </defs>

                    <path d="M290 220 C370 150 470 175 565 110 C645 55 715 22 800 40 L800 220 Z" fill="url(#spOnboardWave2)" />
                    <path d="M400 220 C475 180 545 140 620 148 C695 156 742 108 800 84 L800 220 Z" fill="url(#spOnboardWave1)" />
                    <path d="M235 220 C340 120 455 162 560 88 C640 32 720 14 800 28" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2" />
                    <path d="M320 220 C415 148 510 178 605 118 C675 74 740 52 800 62" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="1" />
                    <path d="M430 220 C505 178 575 130 655 138 C715 144 762 110 800 96" fill="none" stroke="rgba(255,255,255,0.14)" stroke-width="1" stroke-dasharray="4 5" />
                </svg>
            </div>

            <div class="relative z-10 space-y-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/15 border border-white/25 backdrop-blur-sm text-[10.5px] font-bold tracking-wide text-white">
                    <span class="w-1.5 h-1.5 rounded-full bg-white" aria-hidden="true"></span>
                    Langkah Pertama &middot; Aktivasi Akun
                </span>
                <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight leading-snug">
                    Lengkapi Profil &amp; Amankan Akun
                </h1>
                <p class="text-xs text-white/85 leading-relaxed max-w-xl">
                    Halo <strong class="font-bold text-white">{{ $student->name }}</strong>. Lengkapi kontak{{ $student->must_change_password ? ' dan buat password baru' : '' }} sebelum memulai pemberkasan wisuda &amp; ijazah.
                </p>
            </div>
        </div>

        {{-- Compact Read-Only Academic Identity Strip (Zero Truncation) --}}
        <div class="px-4 py-3.5 sm:px-6 bg-slate-50/90 border-t border-slate-200/70 grid grid-cols-2 gap-x-4 sm:gap-x-6 gap-y-3 text-xs">
            <div class="col-span-1">
                <span class="block text-[10.5px] font-medium text-slate-400">NIM</span>
                <span class="block font-mono font-bold text-slate-900 mt-0.5">{{ $student->nim }}</span>
            </div>
            <div class="col-span-1">
                <span class="block text-[10.5px] font-medium text-slate-400">Tanggal Lulus</span>
                <span class="block font-semibold text-slate-800 mt-0.5">
                    {{ $student->graduation_date?->format('d M Y') ?? '-' }}
                </span>
            </div>
            <div class="col-span-2 sm:col-span-1 pt-2.5 border-t border-slate-200/60">
                <span class="block text-[10.5px] font-medium text-slate-400">Program Studi</span>
                <span class="block font-semibold text-slate-800 leading-snug mt-0.5">
                    {{ $student->studyProgram?->full_label ?? $student->degree_level }}
                </span>
            </div>
            <div class="col-span-2 sm:col-span-1 pt-2.5 border-t border-slate-200/60">
                <span class="block text-[10.5px] font-medium text-slate-400">Periode Lulusan</span>
                <span class="block font-semibold text-slate-800 leading-snug mt-0.5">
                    {{ $student->graduationPeriod?->name ?? '-' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Structured Onboarding Form Card --}}
    <form id="spOnboardingForm" method="POST" action="{{ route('student.onboarding.store') }}" class="sp-surface overflow-hidden text-xs">
        @csrf

        {{-- Section 01: Data Diri & Kontak --}}
        <div class="p-4 sm:p-6 space-y-4">
            <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-700 font-mono text-[10.5px] font-bold inline-flex items-center justify-center flex-shrink-0">
                        01
                    </span>
                    <h2 class="text-sm font-bold text-slate-900 truncate">Data Diri &amp; Kontak</h2>
                </div>
                <span class="text-[11px] font-medium text-slate-400 whitespace-nowrap">Wajib (<span class="text-rose-500 font-bold">*</span>)</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">No. HP / WhatsApp Aktif <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" required value="{{ old('phone', $student->phone) }}" placeholder="08xxxxxxxxxx"
                        class="w-full text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Email Aktif <span class="text-slate-400 font-normal">(opsional)</span></label>
                    <input type="email" name="email" value="{{ old('email', $student->email) }}" placeholder="nama@email.com"
                        class="w-full text-xs">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Jenis Kelamin <span class="text-rose-500">*</span></label>
                    <select name="gender" required class="w-full text-xs">
                        <option value="">-- Pilih --</option>
                        <option value="L" {{ old('gender', $student->gender) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender', $student->gender) === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Jalur Masuk <span class="text-rose-500">*</span></label>
                    <select name="entry_type" required class="w-full text-xs">
                        <option value="">-- Pilih Jalur --</option>
                        <option value="reguler" {{ old('entry_type', $student->entry_type) === 'reguler' ? 'selected' : '' }}>Reguler</option>
                        <option value="rpl" {{ old('entry_type', $student->entry_type) === 'rpl' ? 'selected' : '' }}>RPL</option>
                        <option value="pindahan" {{ old('entry_type', $student->entry_type) === 'pindahan' ? 'selected' : '' }}>Pindahan</option>
                    </select>
                    <p class="text-[10.5px] text-slate-400 mt-1 leading-snug">Menentukan syarat khusus RPL.</p>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Judul Skripsi / Tesis / Disertasi <span class="text-slate-400 font-normal">(opsional)</span></label>
                <textarea name="thesis_title" rows="2" placeholder="Tuliskan judul karya akhir Anda..."
                    class="w-full text-xs">{{ old('thesis_title', $student->thesis_title) }}</textarea>
            </div>
        </div>

        {{-- Section 02: Buat Password Baru --}}
        @if($student->must_change_password)
            <div class="p-4 sm:p-6 bg-slate-50/55 border-t border-slate-200/70 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 pb-2.5 border-b border-slate-200/70">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-6 h-6 rounded-lg bg-[#FFF3EC] text-[#EA580C] font-mono text-[10.5px] font-bold inline-flex items-center justify-center flex-shrink-0">
                            02
                        </span>
                        <h2 class="text-sm font-bold text-slate-900 truncate">Buat Password Baru</h2>
                    </div>
                    <span class="text-[11px] font-medium text-slate-500 pl-[34px] sm:pl-0">Min. 8 karakter &amp; berbeda dari NIM</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Password Baru <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input type="password" id="spOnboardPwd" name="password" required minlength="8" placeholder="Minimal 8 karakter"
                                class="w-full text-xs !pr-10">
                            <button type="button" class="sp-pwd-toggle absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-700 transition-colors cursor-pointer"
                                data-target="spOnboardPwd" aria-label="Tampilkan atau sembunyikan password">
                                <svg class="sp-eye-open w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg class="sp-eye-off hidden w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Konfirmasi Password <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input type="password" id="spOnboardPwdConfirm" name="password_confirmation" required minlength="8" placeholder="Ulangi password baru"
                                class="w-full text-xs !pr-10">
                            <button type="button" class="sp-pwd-toggle absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-700 transition-colors cursor-pointer"
                                data-target="spOnboardPwdConfirm" aria-label="Tampilkan atau sembunyikan konfirmasi password">
                                <svg class="sp-eye-open w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg class="sp-eye-off hidden w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Action Footer --}}
        <div class="px-4 py-3.5 sm:px-6 bg-white border-t border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="hidden sm:block text-[11px] text-slate-400">
                Data kontak dapat diperbarui kapan saja melalui menu Profil.
            </p>
            <button type="submit" id="spOnboardSubmitBtn"
                class="sp-btn-primary w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer disabled:opacity-65 disabled:cursor-wait">
                <span id="spOnboardSubmitText">Simpan &amp; Masuk ke Beranda</span>
                <span aria-hidden="true">&rarr;</span>
            </button>
        </div>
    </form>
</div>

<script>
    (() => {
        document.querySelectorAll('.sp-pwd-toggle').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = document.getElementById(btn.dataset.target);
                if (!input) return;
                const isPwd = input.type === 'password';
                input.type = isPwd ? 'text' : 'password';
                btn.querySelector('.sp-eye-open')?.classList.toggle('hidden', isPwd);
                btn.querySelector('.sp-eye-off')?.classList.toggle('hidden', !isPwd);
            });
        });

        const form = document.getElementById('spOnboardingForm');
        const submitBtn = document.getElementById('spOnboardSubmitBtn');
        const submitText = document.getElementById('spOnboardSubmitText');
        form?.addEventListener('submit', () => {
            if (submitBtn && submitText) {
                submitBtn.disabled = true;
                submitText.textContent = 'Menyimpan...';
            }
        });
    })();
</script>
@endsection

@extends('student_portal.layout')

@section('title', 'Profil & Keamanan Akun')

@section('content')
@php
    $openSecurityTab = $errors->hasAny(['current_password', 'password', 'password_confirmation']);
    $initials = strtoupper(substr($student->name, 0, 2));
@endphp

<div class="sp-enter max-w-3xl mx-auto space-y-4">
    {{-- Unified Hero Header Card with Integrated Tab Switcher --}}
    <div class="sp-surface overflow-hidden">
        <div class="relative overflow-hidden px-5 py-5 sm:px-6 sm:py-5 text-white"
            style="background: linear-gradient(135deg, #FF6226 0%, #EA4A0A 52%, #C93300 100%);">
            {{-- Decorative Ambient Glow & Asymmetric Silk Waves --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <div class="absolute -top-16 -right-12 w-72 h-72 rounded-full"
                    style="background: radial-gradient(circle, rgba(255,214,170,0.3) 0%, rgba(255,214,170,0) 70%);"></div>
                <div class="absolute -bottom-20 -left-12 w-60 h-60 rounded-full"
                    style="background: radial-gradient(circle, rgba(255,255,255,0.14) 0%, rgba(255,255,255,0) 72%);"></div>

                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 800 200" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="spProfileWave1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.16" />
                            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.03" />
                        </linearGradient>
                        <linearGradient id="spProfileWave2" x1="100%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.12" />
                            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.02" />
                        </linearGradient>
                    </defs>

                    <path d="M290 200 C370 135 470 160 565 100 C645 50 715 20 800 36 L800 200 Z" fill="url(#spProfileWave2)" />
                    <path d="M410 200 C480 162 548 128 622 135 C696 142 742 98 800 76 L800 200 Z" fill="url(#spProfileWave1)" />
                    <path d="M240 200 C345 108 455 148 560 80 C640 28 720 12 800 24" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2" />
                    <path d="M325 200 C420 132 510 160 605 106 C675 66 740 46 800 56" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="1" />
                    <path d="M435 200 C510 160 578 118 655 126 C715 132 762 100 800 88" fill="none" stroke="rgba(255,255,255,0.14)" stroke-width="1" stroke-dasharray="4 5" />
                </svg>
            </div>

            <div class="relative z-10 flex items-center gap-3.5 sm:gap-4 min-w-0">
                <span class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-white/20 border border-white/30 backdrop-blur-sm text-white text-sm sm:text-base font-extrabold flex items-center justify-center flex-shrink-0">
                    {{ $initials }}
                </span>
                <div class="min-w-0 space-y-0.5 flex-1">
                    <p class="hidden sm:block text-[11px] font-medium text-white/75">
                        Portal Mahasiswa <span class="mx-1.5 text-white/45">/</span> <span class="text-white font-semibold">Profil &amp; Akun</span>
                    </p>
                    <h1 class="text-lg sm:text-xl font-extrabold text-white tracking-tight truncate">{{ $student->name }}</h1>
                    <p class="text-[11.5px] sm:text-xs text-white/90 leading-snug">
                        <span class="font-mono font-semibold text-white">{{ $student->nim }}</span>
                        <span class="mx-1.5 text-white/45">&middot;</span>
                        <span>{{ $student->studyProgram?->full_label ?? $student->degree_level }}</span>
                    </p>
                    @if($student->graduationPeriod?->name)
                        <div class="pt-1">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-white/15 border border-white/25 backdrop-blur-sm text-[10.5px] font-semibold text-white/95">
                                {{ $student->graduationPeriod->name }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Integrated Tab Switcher Footer --}}
        <div class="px-4 sm:px-6 py-2.5 bg-slate-50/90 border-t border-slate-200/70">
            <div class="grid grid-cols-2 sm:inline-flex items-center gap-1" id="profileTabBar" role="tablist" aria-label="Pengaturan Akun">
                <button type="button" role="tab" data-profile-tab="profil" aria-selected="{{ $openSecurityTab ? 'false' : 'true' }}"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap cursor-pointer border transition-all {{ $openSecurityTab ? 'bg-transparent text-slate-500 border-transparent hover:bg-white/70 hover:text-slate-800' : 'bg-white text-[#D93F00] border-[#FF6A2B]/40 shadow-2xs' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span>Data Profil</span>
                </button>
                <button type="button" role="tab" data-profile-tab="keamanan" aria-selected="{{ $openSecurityTab ? 'true' : 'false' }}"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap cursor-pointer border transition-all {{ $openSecurityTab ? 'bg-white text-[#D93F00] border-[#FF6A2B]/40 shadow-2xs' : 'bg-transparent text-slate-500 border-transparent hover:bg-white/70 hover:text-slate-800' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                    <span>Keamanan</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Tab Panel 1: Data Profil --}}
    <div id="profilePanelProfil" role="tabpanel" class="sp-surface p-4 sm:p-6 text-xs {{ $openSecurityTab ? 'hidden' : '' }}">
        <form method="POST" action="{{ route('student.profile.update') }}" class="space-y-3.5 sm:space-y-4">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">No. HP / WhatsApp *</label>
                    <input type="text" name="phone" required value="{{ old('phone', $student->phone) }}" class="w-full text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $student->email) }}" class="w-full text-xs">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Jenis Kelamin *</label>
                    <select name="gender" required class="w-full text-xs">
                        <option value="L" {{ old('gender', $student->gender) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('gender', $student->gender) === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Jalur Masuk *</label>
                    @if($canEditEntryType ?? true)
                        <select name="entry_type" required class="w-full text-xs">
                            <option value="reguler" {{ old('entry_type', $student->entry_type) === 'reguler' ? 'selected' : '' }}>Reguler</option>
                            <option value="rpl" {{ old('entry_type', $student->entry_type) === 'rpl' ? 'selected' : '' }}>RPL</option>
                            <option value="pindahan" {{ old('entry_type', $student->entry_type) === 'pindahan' ? 'selected' : '' }}>Pindahan</option>
                        </select>
                    @else
                        <select name="entry_type" disabled class="w-full text-xs !bg-slate-100 !text-slate-500 cursor-not-allowed">
                            <option value="reguler" {{ $student->entry_type === 'reguler' ? 'selected' : '' }}>Reguler</option>
                            <option value="rpl" {{ $student->entry_type === 'rpl' ? 'selected' : '' }}>RPL</option>
                            <option value="pindahan" {{ $student->entry_type === 'pindahan' ? 'selected' : '' }}>Pindahan</option>
                        </select>
                        <p class="text-[10.5px] text-slate-400 mt-1 leading-snug">Hubungi admin untuk mengubah jalur masuk.</p>
                    @endif
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Judul Skripsi / Tesis / Disertasi</label>
                <textarea name="thesis_title" rows="2" class="w-full text-xs">{{ old('thesis_title', $student->thesis_title) }}</textarea>
            </div>

            <div class="pt-1 flex justify-end">
                <button type="submit" class="sp-btn-primary w-full sm:w-auto px-5 py-2.5 text-xs font-semibold rounded-xl cursor-pointer transition-all">
                    Simpan Profil
                </button>
            </div>
        </form>
    </div>

    {{-- Tab Panel 2: Keamanan & Password --}}
    <div id="profilePanelKeamanan" role="tabpanel" class="sp-surface p-4 sm:p-6 space-y-4 text-xs {{ $openSecurityTab ? '' : 'hidden' }}">
        <div class="border-b border-slate-100 pb-3">
            <h2 class="text-sm font-bold text-slate-900">Ubah Password Akun</h2>
            <p class="text-[11px] text-slate-500 mt-0.5">Gunakan minimal 8 karakter agar akun portal tetap aman.</p>
        </div>

        <form method="POST" action="{{ route('student.profile.password') }}" class="space-y-3.5">
            @csrf @method('PUT')
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Password Saat Ini *</label>
                <input type="password" name="current_password" required class="w-full text-xs">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Password Baru (min. 8 karakter) *</label>
                    <input type="password" name="password" required minlength="8" class="w-full text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Konfirmasi Password Baru *</label>
                    <input type="password" name="password_confirmation" required minlength="8" class="w-full text-xs">
                </div>
            </div>
            <div class="pt-1 flex justify-end">
                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 text-xs font-semibold text-white bg-slate-900 hover:bg-slate-800 rounded-xl cursor-pointer transition-colors">
                    Perbarui Password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (() => {
        const tabs = document.querySelectorAll('#profileTabBar [data-profile-tab]');
        const panelProfil = document.getElementById('profilePanelProfil');
        const panelKeamanan = document.getElementById('profilePanelKeamanan');
        if (!tabs.length || !panelProfil || !panelKeamanan) return;

        const activeCls = 'inline-flex items-center justify-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap cursor-pointer border transition-all bg-white text-[#D93F00] border-[#FF6A2B]/40 shadow-2xs';
        const idleCls = 'inline-flex items-center justify-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-semibold whitespace-nowrap cursor-pointer border transition-all bg-transparent text-slate-500 border-transparent hover:bg-white/70 hover:text-slate-800';

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.dataset.profileTab;
                tabs.forEach(t => {
                    const isAct = t === tab;
                    t.className = isAct ? activeCls : idleCls;
                    t.setAttribute('aria-selected', isAct ? 'true' : 'false');
                });
                panelProfil.classList.toggle('hidden', target !== 'profil');
                panelKeamanan.classList.toggle('hidden', target !== 'keamanan');
            });
        });
    })();
</script>
@endsection

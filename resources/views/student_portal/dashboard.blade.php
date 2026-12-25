@extends('student_portal.layout')

@section('title', 'Beranda Mahasiswa')

@section('content')
@php
    $showWisuda = $student->canAccessWisuda();
    $showIjazah = $student->canAccessIjazah();

    $wisudaPending = max(0, $wisudaProgress['submitted'] - $wisudaProgress['approved']);
    $ijazahPending = max(0, $ijazahProgress['submitted'] - $ijazahProgress['approved']);
    $wisudaRemaining = max(0, $wisudaProgress['total'] - $wisudaProgress['approved'] - $wisudaPending - $wisudaProgress['revisions']);
    $ijazahRemaining = max(0, $ijazahProgress['total'] - $ijazahProgress['approved'] - $ijazahPending - $ijazahProgress['revisions']);

    $wisudaStatusLine = match (true) {
        $student->isWisudaLocked() || ($wisudaProgress['total'] > 0 && $wisudaProgress['approved'] === $wisudaProgress['total']) => 'Seluruh berkas telah disetujui',
        $wisudaProgress['revisions'] > 0 => $wisudaProgress['revisions'] . ' berkas perlu diperbaiki',
        $wisudaRemaining > 0 => $wisudaRemaining . ' berkas belum diunggah',
        $wisudaPending > 0 => 'Menunggu verifikasi admin',
        default => 'Belum ada persyaratan aktif',
    };

    $ijazahStatusLine = match (true) {
        $student->isIjazahLocked() || ($ijazahProgress['total'] > 0 && $ijazahProgress['approved'] === $ijazahProgress['total']) => 'Seluruh berkas telah disetujui',
        $ijazahProgress['revisions'] > 0 => $ijazahProgress['revisions'] . ' berkas perlu diperbaiki',
        $ijazahRemaining > 0 => $ijazahRemaining . ' berkas belum diunggah',
        $ijazahPending > 0 => 'Menunggu verifikasi admin',
        default => 'Belum ada persyaratan aktif',
    };

    $hour = (int) now()->format('G');
    $greeting = match (true) {
        $hour >= 4 && $hour < 11 => 'Selamat Pagi',
        $hour >= 11 && $hour < 15 => 'Selamat Siang',
        $hour >= 15 && $hour < 18 => 'Selamat Sore',
        default => 'Selamat Malam',
    };

    $receiptReady = $showIjazah && $student->canDownloadIjazahReceipt();
    $profileDone = !$student->needsOnboarding();
    $wisudaDone = $student->isWisudaLocked()
        || ($showWisuda && $wisudaProgress['total'] > 0 && $wisudaProgress['approved'] === $wisudaProgress['total']);
    $ijazahDone = $receiptReady || $student->isIjazahLocked();

    $activeStep = !$profileDone
        ? 1
        : (!$wisudaDone ? 2 : 3);

    $firstRevision = $revisions->first();
    $revisionTargetUrl = ($firstRevision && $firstRevision['doc']->stage === 'ijazah')
        ? route('student.ijazah')
        : route('student.wisuda');
@endphp

<div class="sp-enter space-y-4">
    {{-- Orange Hero Greeting Card with Layered Silk Wave Backdrop & Concave Revision Notch --}}
    <div>
        <div class="relative z-10 overflow-hidden rounded-2xl px-5 py-5 sm:px-6 sm:py-5 text-white border border-[#E04308]/40"
            style="background: linear-gradient(135deg, #FF6226 0%, #EA4A0A 52%, #C93300 100%);">
            {{-- Decorative Ambient Glow & Asymmetric Silk Waves --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <div class="absolute -top-16 -right-12 w-72 h-72 rounded-full"
                    style="background: radial-gradient(circle, rgba(255,214,170,0.34) 0%, rgba(255,214,170,0) 70%);"></div>
                <div class="absolute -bottom-20 -left-12 w-60 h-60 rounded-full"
                    style="background: radial-gradient(circle, rgba(255,255,255,0.14) 0%, rgba(255,255,255,0) 72%);"></div>

                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 800 220" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="spWaveGrad1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.16" />
                            <stop offset="100%" stop-color="#FFD8B8" stop-opacity="0.04" />
                        </linearGradient>
                        <linearGradient id="spWaveGrad2" x1="100%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.12" />
                            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.02" />
                        </linearGradient>
                    </defs>

                    {{-- Back asymmetric silk wave --}}
                    <path d="M290 220 C370 150 470 175 565 110 C645 55 715 22 800 40 L800 220 Z" fill="url(#spWaveGrad2)" />
                    {{-- Front flowing silk wave --}}
                    <path d="M400 220 C475 180 545 140 620 148 C695 156 742 108 800 84 L800 220 Z" fill="url(#spWaveGrad1)" />
                    {{-- Delicate editorial contour lines --}}
                    <path d="M235 220 C340 120 455 162 560 88 C640 32 720 14 800 28" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="1.2" />
                    <path d="M320 220 C415 148 510 178 605 118 C675 74 740 52 800 62" fill="none" stroke="rgba(255,255,255,0.16)" stroke-width="1" />
                    <path d="M430 220 C505 178 575 130 655 138 C715 144 762 110 800 96" fill="none" stroke="rgba(255,255,255,0.14)" stroke-width="1" stroke-dasharray="4 5" />
                </svg>
            </div>

            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1 min-w-0">
                    <p class="hidden sm:block text-[11px] font-medium text-white/75">
                        Portal Mahasiswa <span class="mx-1.5 text-white/45">/</span> <span class="text-white font-semibold">Beranda</span>
                    </p>
                    <p class="sm:hidden text-[11px] font-semibold text-white/80 tracking-wide">
                        {{ $greeting }}
                    </p>
                    <h1 class="text-[19px] sm:text-xl font-extrabold text-white tracking-tight leading-tight">
                        <span class="hidden sm:inline">{{ $greeting }}, </span>{{ $student->name }}
                    </h1>
                    <p class="text-xs text-white/85">
                        <span class="font-mono font-semibold text-white">{{ $student->nim }}</span>
                        <span class="mx-1.5 text-white/45">&middot;</span>
                        <span>{{ $student->studyProgram?->full_label ?? $student->degree_level }}</span>
                    </p>
                </div>

                <div class="grid grid-cols-2 sm:flex items-center gap-2 flex-shrink-0">
                    <a href="{{ route('student.templates') }}"
                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 sm:py-2 rounded-xl bg-white hover:bg-orange-50 text-[#D93F00] text-xs font-bold whitespace-nowrap shadow-xs transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sm:hidden w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.1" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        <span>Template</span>
                    </a>
                    <a href="{{ route('student.profile') }}"
                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 sm:py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/25 backdrop-blur-sm text-xs font-semibold whitespace-nowrap transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="sm:hidden w-3.5 h-3.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.1" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <span>Profil</span>
                    </a>
                </div>
            </div>
        </div>

        @if($revisions->isNotEmpty())
            <div class="flex justify-center sm:justify-start px-6 sm:px-8 -mt-[1px]">
                <a href="{{ $revisionTargetUrl }}"
                    class="sp-revision-notch group inline-flex items-center gap-2.5 sm:gap-3 px-4 py-2 text-white text-xs max-w-full">
                    <span class="w-2 h-2 rounded-full bg-white animate-pulse flex-shrink-0" aria-hidden="true"></span>
                    <span class="font-bold tracking-tight truncate">
                        {{ $revisions->count() }} berkas perlu direvisi
                    </span>
                    <span class="w-px h-3.5 bg-white/30 flex-shrink-0" aria-hidden="true"></span>
                    <span class="inline-flex items-center gap-1 font-semibold text-rose-100 group-hover:text-white whitespace-nowrap flex-shrink-0">
                        <span>Lihat</span>
                        <span class="transition-transform group-hover:translate-x-0.5" aria-hidden="true">&rarr;</span>
                    </span>
                </a>
            </div>
        @endif
    </div>

    {{-- Digital Receipt Notice --}}
    @if($receiptReady)
        <div class="sp-surface px-5 py-3.5 border-emerald-200/80 bg-[#ECFDF5]/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="min-w-0 text-xs text-emerald-950">
                <span class="font-bold">Siap ambil ijazah fisik.</span>
                <span class="text-emerald-800 ml-1">Kode tanda terima: <strong class="font-mono">{{ $student->ijazah_receipt_code }}</strong></span>
            </div>
            <a href="{{ route('student.ijazah.receipt') }}" target="_blank"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold whitespace-nowrap transition-colors self-start sm:self-center">
                <span>Unduh PDF</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    @endif

    {{-- Compact Swiss-Editorial Stage Ledger Cards --}}
    @if(!$showWisuda && !$showIjazah)
        <div class="sp-surface p-8 text-center space-y-1">
            <h2 class="text-sm font-bold text-slate-900">Belum Ada Tahap Pemberkasan Aktif</h2>
            <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed">
                Tahap Pemberkasan Wisuda maupun Pengambilan Ijazah belum dibuka untuk akun Anda.
            </p>
        </div>
    @else
        <div class="space-y-3">
            @if($showWisuda)
                <div class="sp-surface sp-stage-card sp-stage-card-slate overflow-hidden">
                    {{-- Body Atas: Left Accent Spine + Thematic Icon + Title/Subtitle + CTA --}}
                    <div class="relative px-4 py-4 sm:px-6 sm:py-5 pl-5 sm:pl-7">
                        <span class="absolute left-0 top-4 bottom-4 w-1 rounded-r-full {{ $student->isWisudaLocked() ? 'bg-gradient-to-b from-emerald-400 to-emerald-600' : 'bg-gradient-to-b from-slate-500 to-slate-900' }}" aria-hidden="true"></span>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 sm:gap-4">
                            <div class="flex items-center gap-3.5 sm:gap-4 min-w-0">
                                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl flex items-center justify-center flex-shrink-0 {{ $student->isWisudaLocked() ? 'bg-[#ECFDF5] text-[#059669] ring-1 ring-emerald-500/20' : 'bg-gradient-to-br from-slate-100 to-slate-200/80 text-slate-700 ring-1 ring-slate-300/60' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <h2 class="text-[15px] font-bold text-slate-900 tracking-tight leading-snug">Pemberkasan Wisuda</h2>
                                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                                        {{ $wisudaProgress['total'] }} berkas syarat &middot; berkas bersama otomatis berlaku untuk ijazah.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('student.wisuda') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 sm:py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-colors sm:self-center flex-shrink-0 {{ $student->isWisudaLocked() ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-slate-900 text-white hover:bg-slate-800' }}">
                                <span>{{ $student->isWisudaLocked() ? 'Lihat Berkas' : 'Buka Wisuda' }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>

                    {{-- Full-Bleed Card Footer --}}
                    <div class="px-4 py-3 sm:px-6 border-t text-xs {{ $student->isWisudaLocked() ? 'bg-[#ECFDF5]/60 border-emerald-200/70' : 'bg-slate-50/90 border-slate-200/75' }}">
                        {{-- Mobile: 4-Column Micro-Ledger Grid + Status Line --}}
                        <div class="sm:hidden">
                            <div class="grid grid-cols-4 divide-x divide-slate-200/80 text-center tabular-nums">
                                <div class="px-1">
                                    <div class="text-sm font-extrabold {{ $wisudaProgress['approved'] > 0 ? 'text-slate-900' : 'text-slate-400' }}">{{ $wisudaProgress['approved'] }}</div>
                                    <div class="text-[10px] font-medium text-slate-500 mt-0.5">Disetujui</div>
                                </div>
                                <div class="px-1">
                                    <div class="text-sm font-extrabold {{ $wisudaPending > 0 ? 'text-slate-900' : 'text-slate-400' }}">{{ $wisudaPending }}</div>
                                    <div class="text-[10px] font-medium text-slate-500 mt-0.5">Diproses</div>
                                </div>
                                <div class="px-1">
                                    <div class="text-sm font-extrabold {{ $wisudaProgress['revisions'] > 0 ? 'text-rose-600' : 'text-slate-400' }}">{{ $wisudaProgress['revisions'] }}</div>
                                    <div class="text-[10px] font-medium {{ $wisudaProgress['revisions'] > 0 ? 'text-rose-600' : 'text-slate-500' }} mt-0.5">Revisi</div>
                                </div>
                                <div class="px-1">
                                    <div class="text-sm font-extrabold {{ $wisudaRemaining > 0 ? 'text-slate-900' : 'text-slate-400' }}">{{ $wisudaRemaining }}</div>
                                    <div class="text-[10px] font-medium text-slate-500 mt-0.5">Belum</div>
                                </div>
                            </div>
                            <div class="mt-2.5 pt-2.5 border-t border-slate-200/70 flex items-center justify-between gap-2 text-[11px]">
                                <span class="inline-flex items-center gap-1.5 font-medium {{ $wisudaProgress['revisions'] > 0 ? 'text-rose-600' : 'text-slate-600' }}">
                                    <span class="w-1.5 h-1.5 rounded-full flex-shrink-0 {{ $student->isWisudaLocked() ? 'bg-emerald-500' : ($wisudaProgress['revisions'] > 0 ? 'bg-rose-500' : 'bg-slate-400') }}" aria-hidden="true"></span>
                                    {{ $wisudaStatusLine }}
                                </span>
                            </div>
                        </div>

                        {{-- Desktop: Horizontal Hairline Ledger --}}
                        <div class="hidden sm:flex items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 tabular-nums">
                                <span class="text-slate-500">
                                    Disetujui <strong class="ml-1 font-bold {{ $wisudaProgress['approved'] > 0 ? 'text-slate-900' : 'text-slate-400' }}">{{ $wisudaProgress['approved'] }}</strong>
                                </span>
                                <span class="w-px h-3 bg-slate-300/70" aria-hidden="true"></span>
                                <span class="text-slate-500">
                                    Diproses <strong class="ml-1 font-bold {{ $wisudaPending > 0 ? 'text-slate-900' : 'text-slate-400' }}">{{ $wisudaPending }}</strong>
                                </span>
                                <span class="w-px h-3 bg-slate-300/70" aria-hidden="true"></span>
                                <span class="{{ $wisudaProgress['revisions'] > 0 ? 'text-rose-600 font-medium' : 'text-slate-500' }}">
                                    Revisi <strong class="ml-1 font-bold {{ $wisudaProgress['revisions'] > 0 ? 'text-rose-600' : 'text-slate-400' }}">{{ $wisudaProgress['revisions'] }}</strong>
                                </span>
                                <span class="w-px h-3 bg-slate-300/70" aria-hidden="true"></span>
                                <span class="text-slate-500">
                                    Belum <strong class="ml-1 font-bold {{ $wisudaRemaining > 0 ? 'text-slate-900' : 'text-slate-400' }}">{{ $wisudaRemaining }}</strong>
                                </span>
                            </div>

                            <span class="text-[11.5px] font-medium {{ $wisudaProgress['revisions'] > 0 ? 'text-rose-600' : 'text-slate-500' }}">
                                {{ $wisudaStatusLine }}
                            </span>
                        </div>
                    </div>
                </div>
            @endif

            @if($showIjazah)
                <div class="sp-surface sp-stage-card sp-stage-card-slate overflow-hidden">
                    {{-- Body Atas: Left Accent Spine + Thematic Icon + Title/Subtitle + CTA --}}
                    <div class="relative px-4 py-4 sm:px-6 sm:py-5 pl-5 sm:pl-7">
                        <span class="absolute left-0 top-4 bottom-4 w-1 rounded-r-full {{ $student->isIjazahLocked() ? 'bg-gradient-to-b from-emerald-400 to-emerald-600' : 'bg-gradient-to-b from-slate-500 to-slate-900' }}" aria-hidden="true"></span>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 sm:gap-4">
                            <div class="flex items-center gap-3.5 sm:gap-4 min-w-0">
                                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl flex items-center justify-center flex-shrink-0 {{ $student->isIjazahLocked() ? 'bg-[#ECFDF5] text-[#059669] ring-1 ring-emerald-500/20' : 'bg-gradient-to-br from-slate-100 to-slate-200/80 text-slate-700 ring-1 ring-slate-300/60' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.125 2.25h-4.5c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125v-9M10.125 2.25h.375a9 9 0 019 9v.375M10.125 2.25A3.375 3.375 0 0113.5 5.625v1.5c0 .621.504 1.125 1.125 1.125h1.5a3.375 3.375 0 013.375 3.375M9 15l2.25 2.25L15 12" />
                                    </svg>
                                </div>

                                <div class="min-w-0">
                                    <h2 class="text-[15px] font-bold text-slate-900 tracking-tight leading-snug">Pengambilan Ijazah &amp; Transkrip</h2>
                                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                                        {{ $ijazahProgress['total'] }} berkas syarat &middot; cukup lengkapi berkas tambahan.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('student.ijazah') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 sm:py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition-colors sm:self-center flex-shrink-0 {{ $student->isIjazahLocked() ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-slate-900 text-white hover:bg-slate-800' }}">
                                <span>{{ $student->isIjazahLocked() ? 'Lihat Status' : 'Buka Ijazah' }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>

                    {{-- Full-Bleed Card Footer --}}
                    <div class="px-4 py-3 sm:px-6 border-t text-xs {{ $student->isIjazahLocked() ? 'bg-[#ECFDF5]/60 border-emerald-200/70' : 'bg-slate-50/90 border-slate-200/75' }}">
                        {{-- Mobile: 4-Column Micro-Ledger Grid + Status Line --}}
                        <div class="sm:hidden">
                            <div class="grid grid-cols-4 divide-x divide-slate-200/80 text-center tabular-nums">
                                <div class="px-1">
                                    <div class="text-sm font-extrabold {{ $ijazahProgress['approved'] > 0 ? 'text-slate-900' : 'text-slate-400' }}">{{ $ijazahProgress['approved'] }}</div>
                                    <div class="text-[10px] font-medium text-slate-500 mt-0.5">Disetujui</div>
                                </div>
                                <div class="px-1">
                                    <div class="text-sm font-extrabold {{ $ijazahPending > 0 ? 'text-slate-900' : 'text-slate-400' }}">{{ $ijazahPending }}</div>
                                    <div class="text-[10px] font-medium text-slate-500 mt-0.5">Diproses</div>
                                </div>
                                <div class="px-1">
                                    <div class="text-sm font-extrabold {{ $ijazahProgress['revisions'] > 0 ? 'text-rose-600' : 'text-slate-400' }}">{{ $ijazahProgress['revisions'] }}</div>
                                    <div class="text-[10px] font-medium {{ $ijazahProgress['revisions'] > 0 ? 'text-rose-600' : 'text-slate-500' }} mt-0.5">Revisi</div>
                                </div>
                                <div class="px-1">
                                    <div class="text-sm font-extrabold {{ $ijazahRemaining > 0 ? 'text-slate-900' : 'text-slate-400' }}">{{ $ijazahRemaining }}</div>
                                    <div class="text-[10px] font-medium text-slate-500 mt-0.5">Belum</div>
                                </div>
                            </div>
                            <div class="mt-2.5 pt-2.5 border-t border-slate-200/70 flex items-center justify-between gap-2 text-[11px]">
                                <span class="inline-flex items-center gap-1.5 font-medium {{ $ijazahProgress['revisions'] > 0 ? 'text-rose-600' : 'text-slate-600' }}">
                                    <span class="w-1.5 h-1.5 rounded-full flex-shrink-0 {{ $student->isIjazahLocked() ? 'bg-emerald-500' : ($ijazahProgress['revisions'] > 0 ? 'bg-rose-500' : 'bg-slate-400') }}" aria-hidden="true"></span>
                                    {{ $ijazahStatusLine }}
                                </span>
                            </div>
                        </div>

                        {{-- Desktop: Horizontal Hairline Ledger --}}
                        <div class="hidden sm:flex items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 tabular-nums">
                                <span class="text-slate-500">
                                    Disetujui <strong class="ml-1 font-bold {{ $ijazahProgress['approved'] > 0 ? 'text-slate-900' : 'text-slate-400' }}">{{ $ijazahProgress['approved'] }}</strong>
                                </span>
                                <span class="w-px h-3 bg-slate-300/70" aria-hidden="true"></span>
                                <span class="text-slate-500">
                                    Diproses <strong class="ml-1 font-bold {{ $ijazahPending > 0 ? 'text-slate-900' : 'text-slate-400' }}">{{ $ijazahPending }}</strong>
                                </span>
                                <span class="w-px h-3 bg-slate-300/70" aria-hidden="true"></span>
                                <span class="{{ $ijazahProgress['revisions'] > 0 ? 'text-rose-600 font-medium' : 'text-slate-500' }}">
                                    Revisi <strong class="ml-1 font-bold {{ $ijazahProgress['revisions'] > 0 ? 'text-rose-600' : 'text-slate-400' }}">{{ $ijazahProgress['revisions'] }}</strong>
                                </span>
                                <span class="w-px h-3 bg-slate-300/70" aria-hidden="true"></span>
                                <span class="text-slate-500">
                                    Belum <strong class="ml-1 font-bold {{ $ijazahRemaining > 0 ? 'text-slate-900' : 'text-slate-400' }}">{{ $ijazahRemaining }}</strong>
                                </span>
                            </div>

                            <span class="text-[11.5px] font-medium {{ $ijazahProgress['revisions'] > 0 ? 'text-rose-600' : 'text-slate-500' }}">
                                {{ $ijazahStatusLine }}
                            </span>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Bottom Row: 3-Step Flow Card + Featured Template Card --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <div class="sp-surface p-4 sm:p-5 lg:col-span-7 flex flex-col justify-between gap-4 sm:gap-5">
            @php
                $flowSteps = [
                    ['num' => 1, 'title' => 'Profil Akun', 'desc' => 'Data diri & akun', 'done' => $profileDone],
                    ['num' => 2, 'title' => 'Berkas Wisuda', 'desc' => 'Unggah syarat wisuda', 'done' => $profileDone && $wisudaDone],
                    ['num' => 3, 'title' => 'Ambil Ijazah', 'desc' => 'Berkas & cetak PDF', 'done' => $profileDone && $wisudaDone && $ijazahDone],
                ];
                $stepTrackPercent = ($activeStep === 3 || $ijazahDone) ? 100 : ($activeStep === 2 ? 50 : 0);
            @endphp

            <div class="flex items-center justify-between gap-2">
                <h3 class="text-sm font-bold text-slate-900">Alur Pemberkasan</h3>
                @if($ijazahDone)
                    <span class="px-2.5 py-0.5 rounded-full bg-[#ECFDF5] text-[#047857] text-[10.5px] font-semibold tabular-nums">
                        3 / 3 Selesai
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full bg-[#FFF3EC] text-[#EA580C] text-[10.5px] font-semibold tabular-nums">
                        Langkah {{ $activeStep }} / 3
                    </span>
                @endif
            </div>

            {{-- Desktop / Tablet: Continuous Horizontal Progress Rail --}}
            <div class="hidden sm:block relative pt-1">
                {{-- Track Rail (center of col 1 to center of col 3) --}}
                <div class="absolute top-[20px] left-[16.666%] right-[16.666%] h-[2px] bg-slate-200/80 rounded-full" aria-hidden="true">
                    <div class="h-full rounded-full transition-all duration-500 {{ $ijazahDone ? 'bg-emerald-500' : 'bg-gradient-to-r from-emerald-500 to-[#FF4D00]' }}"
                        style="width: {{ $stepTrackPercent }}%"></div>
                </div>

                <div class="relative z-10 grid grid-cols-3 gap-3 text-center">
                    @foreach($flowSteps as $step)
                        @php
                            $isDone = $step['done'];
                            $isCurrent = !$isDone && $step['num'] === $activeStep;
                        @endphp
                        <div class="flex flex-col items-center">
                            <span class="w-8 h-8 rounded-full text-xs font-bold flex items-center justify-center transition-all {{ $isDone ? 'bg-emerald-500 text-white shadow-[0_4px_10px_-2px_rgba(16,185,129,0.4)]' : ($isCurrent ? 'bg-[#FF4D00] text-white shadow-[0_4px_14px_-2px_rgba(255,77,0,0.45)] ring-4 ring-[#FF4D00]/15' : 'bg-white border-2 border-slate-200 text-slate-400') }}">
                                @if($isDone)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                @else
                                    {{ $step['num'] }}
                                @endif
                            </span>

                            <div class="mt-3 space-y-0.5">
                                <p class="text-[12.5px] font-bold leading-snug {{ $isCurrent || $isDone ? 'text-slate-900' : 'text-slate-400' }}">
                                    {{ $step['title'] }}
                                </p>
                                <p class="text-[10.5px] font-semibold {{ $isDone ? 'text-emerald-600' : ($isCurrent ? 'text-[#EA580C]' : 'text-slate-400') }}">
                                    {{ $isDone ? 'Selesai' : ($isCurrent ? 'Saat ini' : 'Berikutnya') }}
                                </p>
                                <p class="text-[11px] text-slate-500 leading-snug pt-0.5">{{ $step['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Mobile: Vertical Tracking Rail --}}
            <div class="sm:hidden space-y-0">
                @foreach($flowSteps as $step)
                    @php
                        $isDone = $step['done'];
                        $isCurrent = !$isDone && $step['num'] === $activeStep;
                    @endphp
                    <div class="relative flex items-start gap-3 {{ !$loop->last ? 'pb-4' : '' }}">
                        @if(!$loop->last)
                            <span class="absolute left-[13px] top-7 bottom-0 w-[2px] {{ $isDone ? 'bg-emerald-400' : 'border-l-2 border-dashed border-slate-200' }}" aria-hidden="true"></span>
                        @endif

                        <span class="relative z-10 w-7 h-7 rounded-full text-[11px] font-bold flex items-center justify-center flex-shrink-0 {{ $isDone ? 'bg-emerald-500 text-white' : ($isCurrent ? 'bg-[#FF4D00] text-white ring-4 ring-[#FF4D00]/15' : 'bg-white border-2 border-slate-200 text-slate-400') }}">
                            @if($isDone)
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            @else
                                {{ $step['num'] }}
                            @endif
                        </span>

                        <div class="flex-1 min-w-0 {{ $isCurrent ? 'rounded-xl bg-[#FFF8F4] border border-[#FF6A2B]/20 px-3 py-2 -mt-0.5' : 'pt-0.5' }}">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-bold {{ $isCurrent || $isDone ? 'text-slate-900' : 'text-slate-400' }}">{{ $step['title'] }}</p>
                                <span class="text-[10px] font-semibold flex-shrink-0 {{ $isDone ? 'text-emerald-600' : ($isCurrent ? 'text-[#EA580C]' : 'text-slate-400') }}">
                                    {{ $isDone ? 'Selesai' : ($isCurrent ? 'Saat ini' : 'Berikutnya') }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-0.5 leading-snug">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="sp-surface p-4 sm:p-5 lg:col-span-5 flex flex-col gap-3.5">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-sm font-bold text-slate-900">Template &amp; Format Resmi</h3>
                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10.5px] font-semibold tabular-nums flex-shrink-0">
                    {{ $templateDocs->count() }} file
                </span>
            </div>

            @if($templateDocs->isNotEmpty())
                <div class="rounded-xl border border-slate-200/70 bg-slate-50/60 divide-y divide-slate-200/60 overflow-hidden">
                    @foreach($templateDocs->take(2) as $tpl)
                        @php
                            $ext = strtoupper(pathinfo($tpl->template_path, PATHINFO_EXTENSION) ?: 'FILE');
                        @endphp
                        <a href="{{ route('student.documents.template', $tpl) }}"
                            class="group flex items-center justify-between gap-2.5 px-3 py-3 sm:py-2.5 hover:bg-white transition-colors">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="px-1.5 py-0.5 rounded bg-white border border-slate-200/80 font-mono text-[10px] font-bold text-slate-600 flex-shrink-0">
                                    {{ $ext }}
                                </span>
                                <span class="text-xs font-semibold text-slate-700 group-hover:text-[#EA580C] truncate transition-colors">
                                    {{ $tpl->name }}
                                </span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#EA580C] flex-shrink-0 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl bg-slate-50/70 border border-slate-200/60 px-3.5 py-4 text-xs text-slate-500">
                    Belum ada formulir template aktif untuk tahap Anda.
                </div>
            @endif

            <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                <span class="text-[11px] font-medium text-slate-400">PDF &amp; DOCX resmi FEB UNJ</span>
                <a href="{{ route('student.templates') }}" class="text-xs font-bold text-[#EA580C] hover:text-[#C2410C] inline-flex items-center gap-1 transition-colors whitespace-nowrap">
                    <span>Lihat Semua</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

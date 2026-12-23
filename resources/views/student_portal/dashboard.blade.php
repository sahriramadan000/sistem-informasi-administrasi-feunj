@extends('student_portal.layout')

@section('title', 'Beranda Mahasiswa')

@section('content')
@php
    $showWisuda = $student->canAccessWisuda();
    $showIjazah = $student->canAccessIjazah();

    $totalDocs = ($showWisuda ? $wisudaProgress['total'] : 0) + ($showIjazah ? $ijazahProgress['total'] : 0);
    $totalApproved = ($showWisuda ? $wisudaProgress['approved'] : 0) + ($showIjazah ? $ijazahProgress['approved'] : 0);
    $totalSubmitted = ($showWisuda ? $wisudaProgress['submitted'] : 0) + ($showIjazah ? $ijazahProgress['submitted'] : 0);
    $totalPending = max(0, $totalSubmitted - $totalApproved);
    $totalRevisions = $revisions->count();
    $overallPercent = $totalDocs > 0 ? (int) round(($totalApproved / $totalDocs) * 100) : 0;

    $wisudaPending = max(0, $wisudaProgress['submitted'] - $wisudaProgress['approved']);
    $ijazahPending = max(0, $ijazahProgress['submitted'] - $ijazahProgress['approved']);

    $miniCirc = 50.27; // 2 * pi * 8
    $overallOffset = round($miniCirc * (1 - $overallPercent / 100), 2);
    $wisudaOffset = round($miniCirc * (1 - $wisudaProgress['percent'] / 100), 2);
    $ijazahOffset = round($miniCirc * (1 - $ijazahProgress['percent'] / 100), 2);

    $hour = (int) now()->format('G');
    $greeting = match (true) {
        $hour >= 4 && $hour < 11 => 'Selamat Pagi',
        $hour >= 11 && $hour < 15 => 'Selamat Siang',
        $hour >= 15 && $hour < 18 => 'Selamat Sore',
        default => 'Selamat Malam',
    };

    $statusLabels = [
        'not_started' => 'Belum Dimulai',
        'in_progress' => 'Sedang Dilengkapi',
        'submitted' => 'Menunggu Verifikasi',
        'pending_review' => 'Menunggu Verifikasi',
        'revision' => 'Perlu Revisi',
        'needs_revision' => 'Perlu Revisi',
        'verified_done' => 'Selesai & Valid',
        'approved' => 'Selesai & Valid',
        'completed' => 'Selesai & Valid',
    ];
    $formatStatus = fn (?string $status): string => $statusLabels[$status ?? ''] ?? ucwords(str_replace('_', ' ', $status ?: 'belum dimulai'));

    $receiptReady = $showIjazah && $student->canDownloadIjazahReceipt();
    $activeStep = ($receiptReady || ($showIjazah && $student->ijazah_status === 'verified_done'))
        ? 3
        : ($totalSubmitted > 0 ? 2 : 1);
@endphp

<div class="sp-enter space-y-4">
    {{-- Compact Workspace Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-zinc-200/75">
        <div class="space-y-0.5 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-lg sm:text-xl font-bold text-zinc-900 tracking-tight truncate">
                    {{ $greeting }}, {{ $student->name }}
                </h1>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-orange-50 text-[#FF4D00] text-[10.5px] font-semibold">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#FF4D00]"></span>
                    {{ $student->graduationPeriod?->name ?? 'Portal Lulusan' }}
                </span>
            </div>
            <p class="text-xs text-zinc-500">
                <span class="font-mono font-medium text-zinc-700">{{ $student->nim }}</span>
                <span class="mx-1.5 text-zinc-300">&bull;</span>
                <span>{{ $student->studyProgram?->full_label ?? $student->degree_level }}</span>
            </p>
        </div>

        <div class="flex items-center gap-2 flex-shrink-0">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white border border-zinc-200/90 text-xs shadow-[0_1px_2px_rgba(15,23,42,0.025)]">
                <svg class="w-4 h-4 -rotate-90 flex-shrink-0" viewBox="0 0 20 20" aria-hidden="true">
                    <circle cx="10" cy="10" r="8" fill="none" stroke="#e4e4e7" stroke-width="2.5" />
                    <circle cx="10" cy="10" r="8" fill="none" stroke="{{ $overallPercent === 100 && $totalDocs > 0 ? '#10b981' : '#FF4D00' }}" stroke-width="2.5"
                        stroke-linecap="round" stroke-dasharray="{{ $miniCirc }}" stroke-dashoffset="{{ $overallOffset }}" />
                </svg>
                <span class="font-semibold text-zinc-900 tabular-nums">{{ $totalApproved }}/{{ $totalDocs }}</span>
                <span class="text-zinc-400 tabular-nums">({{ $overallPercent }}%)</span>
            </div>
            <a href="{{ route('student.templates') }}" class="sp-toolbar-btn">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span>Template</span>
            </a>
        </div>
    </div>

    {{-- Compact Toolbar Strip (Metric Pills + Quick Links) --}}
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex flex-wrap items-center gap-1.5">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-zinc-200/90 text-xs text-zinc-700 shadow-[0_1px_2px_rgba(15,23,42,0.02)]">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span class="font-medium text-zinc-500">Disetujui</span>
                <span class="font-bold text-zinc-900 tabular-nums">{{ $totalApproved }}</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-zinc-200/90 text-xs text-zinc-700 shadow-[0_1px_2px_rgba(15,23,42,0.02)]">
                <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                <span class="font-medium text-zinc-500">Diproses</span>
                <span class="font-bold text-zinc-900 tabular-nums">{{ $totalPending }}</span>
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border {{ $totalRevisions > 0 ? 'border-rose-200 bg-rose-50/40' : 'border-zinc-200/90' }} text-xs text-zinc-700 shadow-[0_1px_2px_rgba(15,23,42,0.02)]">
                <span class="w-1.5 h-1.5 rounded-full {{ $totalRevisions > 0 ? 'bg-rose-500' : 'bg-zinc-300' }}"></span>
                <span class="font-medium {{ $totalRevisions > 0 ? 'text-rose-700' : 'text-zinc-500' }}">Perlu Revisi</span>
                <span class="font-bold tabular-nums {{ $totalRevisions > 0 ? 'text-rose-700' : 'text-zinc-900' }}">{{ $totalRevisions }}</span>
            </span>
        </div>

        <div class="hidden sm:flex items-center gap-1.5">
            <a href="{{ route('student.profile') }}" class="sp-toolbar-btn">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-zinc-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
                <span>Profil &amp; Akun</span>
            </a>
        </div>
    </div>

    {{-- Digital Receipt Banner (Compact) --}}
    @if($receiptReady)
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-2.5 min-w-0">
                <span class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center flex-shrink-0 mt-0.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <h2 class="text-[13px] font-bold text-emerald-950">Siap Ambil Ijazah Fisik &mdash; Tanda Terima Tersedia</h2>
                    <p class="text-xs text-emerald-800/90 mt-0.5">
                        Kode: <strong class="font-mono">{{ $student->ijazah_receipt_code }}</strong>. Unduh PDF resmi untuk ditunjukkan di Loket Akademik FEB UNJ.
                    </p>
                </div>
            </div>
            <a href="{{ route('student.ijazah.receipt') }}" target="_blank"
                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold whitespace-nowrap transition-colors">
                <span>Unduh PDF</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    @endif

    {{-- Revisions Tray --}}
    @if($revisions->isNotEmpty())
        <div class="sp-tray space-y-2">
            <div class="flex items-center justify-between px-1">
                <div class="flex items-center gap-2 text-xs font-semibold text-zinc-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span>Perlu Revisi</span>
                    <span class="px-1.5 py-0.5 rounded-md bg-rose-100 text-rose-700 text-[10px] font-bold tabular-nums">{{ $revisions->count() }}</span>
                </div>
                <span class="text-[11px] font-medium text-zinc-500">Segera tindak lanjuti</span>
            </div>

            <div class="grid grid-cols-1 {{ $revisions->count() > 1 ? 'sm:grid-cols-2' : '' }} gap-2">
                @foreach($revisions as $item)
                    <div class="sp-item sp-item-interactive p-3.5 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-start gap-2 min-w-0">
                                <span class="w-4 h-4 rounded-full border-2 border-rose-500 flex items-center justify-center flex-shrink-0 mt-0.5" aria-hidden="true">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                </span>
                                <div class="min-w-0">
                                    <h3 class="text-[13px] font-semibold text-zinc-900 leading-snug">{{ $item['doc']->name }}</h3>
                                    <p class="text-[11.5px] text-zinc-500 mt-0.5 leading-relaxed">
                                        {{ $item['submission']->softcopy_note ?: $item['submission']->hardcopy_note ?: 'Silakan perbaiki dan unggah ulang berkas.' }}
                                    </p>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 text-[10.5px] font-medium flex-shrink-0">Revisi</span>
                        </div>
                        <div class="sp-divider-dashed pt-2 flex items-center justify-between gap-2 text-[11px]">
                            <span class="px-2 py-0.5 rounded-md bg-zinc-100 text-zinc-600 font-medium">
                                {{ $item['doc']->stage === 'ijazah' ? 'Pengambilan Ijazah' : 'Pemberkasan Wisuda' }}
                            </span>
                            <a href="{{ $item['doc']->stage === 'ijazah' ? route('student.ijazah') : route('student.wisuda') }}"
                                class="inline-flex items-center gap-1 font-semibold text-rose-600 hover:text-rose-700">
                                <span>Perbaiki</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- 2-Column Stage Tray Board --}}
    @if(!$showWisuda && !$showIjazah)
        <div class="sp-tray">
            <div class="sp-item p-8 text-center space-y-1.5">
                <h2 class="text-sm font-bold text-zinc-900">Belum Ada Tahap Pemberkasan Aktif</h2>
                <p class="text-xs text-zinc-500 max-w-md mx-auto leading-relaxed">
                    Tahap Pemberkasan Wisuda maupun Pengambilan Ijazah belum dibuka untuk akun Anda. Silakan pantau informasi dari Bagian Akademik FEB UNJ.
                </p>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 {{ $showWisuda && $showIjazah ? 'md:grid-cols-2' : '' }} gap-4">
            @if($showWisuda)
                <div class="sp-tray space-y-2.5 flex flex-col">
                    <div class="flex items-center justify-between px-1">
                        <div class="flex items-center gap-2 text-xs font-semibold text-zinc-800">
                            <span class="w-3.5 h-3.5 rounded-full border-2 {{ $student->isWisudaLocked() ? 'border-emerald-500 bg-emerald-500' : ($wisudaProgress['revisions'] > 0 ? 'border-rose-500' : 'border-[#FF4D00]') }} inline-flex items-center justify-center flex-shrink-0">
                                @if($student->isWisudaLocked())
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                @endif
                            </span>
                            <span>Tahap 1 &middot; Wisuda</span>
                        </div>
                        <span class="text-[11px] font-medium text-zinc-500 tabular-nums">{{ $wisudaProgress['approved'] }}/{{ $wisudaProgress['total'] }}</span>
                    </div>

                    <div class="sp-item sp-item-interactive p-4 flex-1 flex flex-col justify-between gap-3.5">
                        <div class="space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <h2 class="text-[14px] font-bold text-zinc-900 tracking-tight">Pemberkasan Wisuda</h2>
                                    <p class="text-xs text-zinc-500 mt-1 leading-relaxed">
                                        Unggah dokumen syarat wisuda. Berkas bersama otomatis terbawa ke tahap pengambilan ijazah.
                                    </p>
                                </div>
                                @if($wisudaProgress['revisions'] > 0)
                                    <span class="w-6 h-6 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0" title="Perlu Revisi">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                        </svg>
                                    </span>
                                @elseif($student->isWisudaLocked())
                                    <span class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0" title="Selesai">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                    </span>
                                @endif
                            </div>

                            {{-- Pastel Micro-Tags --}}
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if($student->isWisudaLocked())
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-medium">Selesai &amp; Valid</span>
                                @elseif($wisudaProgress['revisions'] > 0)
                                    <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 text-[11px] font-medium">Perlu Revisi ({{ $wisudaProgress['revisions'] }})</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md bg-orange-50 text-[#C2410C] text-[11px] font-medium">{{ $formatStatus($student->wisuda_status) }}</span>
                                @endif
                                <span class="px-2 py-0.5 rounded-md bg-sky-50 text-sky-700 text-[11px] font-medium tabular-nums">{{ $wisudaPending }} Diproses</span>
                                <span class="px-2 py-0.5 rounded-md bg-zinc-100 text-zinc-600 text-[11px] font-medium">Auto-Reuse</span>
                            </div>
                        </div>

                        <div class="sp-divider-dashed pt-3 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 text-[11.5px] text-zinc-600">
                                <svg class="w-4 h-4 -rotate-90 flex-shrink-0" viewBox="0 0 20 20" aria-hidden="true">
                                    <circle cx="10" cy="10" r="8" fill="none" stroke="#e4e4e7" stroke-width="2.5" />
                                    <circle cx="10" cy="10" r="8" fill="none" stroke="{{ $student->isWisudaLocked() ? '#10b981' : '#FF4D00' }}" stroke-width="2.5"
                                        stroke-linecap="round" stroke-dasharray="{{ $miniCirc }}" stroke-dashoffset="{{ $wisudaOffset }}" />
                                </svg>
                                <span class="font-semibold text-zinc-800 tabular-nums">{{ $wisudaProgress['approved'] }}/{{ $wisudaProgress['total'] }}</span>
                                <span class="text-zinc-400 tabular-nums">{{ $wisudaProgress['percent'] }}%</span>
                            </div>

                            <a href="{{ route('student.wisuda') }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $student->isWisudaLocked() ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'sp-btn-primary' }}">
                                <span>{{ $student->isWisudaLocked() ? 'Lihat Berkas' : 'Buka Wisuda' }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            @if($showIjazah)
                <div class="sp-tray space-y-2.5 flex flex-col">
                    <div class="flex items-center justify-between px-1">
                        <div class="flex items-center gap-2 text-xs font-semibold text-zinc-800">
                            <span class="w-3.5 h-3.5 rounded-full border-2 {{ $student->isIjazahLocked() ? 'border-emerald-500 bg-emerald-500' : ($ijazahProgress['revisions'] > 0 ? 'border-rose-500' : 'border-zinc-500') }} inline-flex items-center justify-center flex-shrink-0">
                                @if($student->isIjazahLocked())
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                @endif
                            </span>
                            <span>Tahap 2 &middot; Ijazah</span>
                        </div>
                        <span class="text-[11px] font-medium text-zinc-500 tabular-nums">{{ $ijazahProgress['approved'] }}/{{ $ijazahProgress['total'] }}</span>
                    </div>

                    <div class="sp-item sp-item-interactive p-4 flex-1 flex flex-col justify-between gap-3.5">
                        <div class="space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <h2 class="text-[14px] font-bold text-zinc-900 tracking-tight">Pengambilan Ijazah &amp; Transkrip</h2>
                                    <p class="text-xs text-zinc-500 mt-1 leading-relaxed">
                                        Lengkapi berkas tambahan saja tanpa mengunggah ulang dokumen wisuda yang sudah disetujui.
                                    </p>
                                </div>
                                @if($ijazahProgress['revisions'] > 0)
                                    <span class="w-6 h-6 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center flex-shrink-0" title="Perlu Revisi">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                        </svg>
                                    </span>
                                @elseif($student->ijazah_status === 'verified_done')
                                    <span class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0" title="Siap Ambil">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                    </span>
                                @endif
                            </div>

                            {{-- Pastel Micro-Tags --}}
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if($student->ijazah_status === 'verified_done')
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-medium">Siap Ambil Ijazah</span>
                                @elseif($ijazahProgress['revisions'] > 0)
                                    <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 text-[11px] font-medium">Perlu Revisi ({{ $ijazahProgress['revisions'] }})</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md bg-zinc-100 text-zinc-700 text-[11px] font-medium">{{ $formatStatus($student->ijazah_status) }}</span>
                                @endif
                                <span class="px-2 py-0.5 rounded-md bg-sky-50 text-sky-700 text-[11px] font-medium tabular-nums">{{ $ijazahPending }} Diproses</span>
                                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-medium">Tanda Terima PDF</span>
                            </div>
                        </div>

                        <div class="sp-divider-dashed pt-3 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 text-[11.5px] text-zinc-600">
                                <svg class="w-4 h-4 -rotate-90 flex-shrink-0" viewBox="0 0 20 20" aria-hidden="true">
                                    <circle cx="10" cy="10" r="8" fill="none" stroke="#e4e4e7" stroke-width="2.5" />
                                    <circle cx="10" cy="10" r="8" fill="none" stroke="{{ $student->isIjazahLocked() ? '#10b981' : '#18181b' }}" stroke-width="2.5"
                                        stroke-linecap="round" stroke-dasharray="{{ $miniCirc }}" stroke-dashoffset="{{ $ijazahOffset }}" />
                                </svg>
                                <span class="font-semibold text-zinc-800 tabular-nums">{{ $ijazahProgress['approved'] }}/{{ $ijazahProgress['total'] }}</span>
                                <span class="text-zinc-400 tabular-nums">{{ $ijazahProgress['percent'] }}%</span>
                            </div>

                            <a href="{{ route('student.ijazah') }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $student->isIjazahLocked() ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-zinc-900 text-white hover:bg-zinc-800' }}">
                                <span>{{ $student->isIjazahLocked() ? 'Lihat Status' : 'Buka Ijazah' }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Bottom Compact 3-Step Flow Tray --}}
    <div class="sp-tray space-y-2.5">
        <div class="flex items-center justify-between px-1">
            <span class="text-xs font-semibold text-zinc-800">Alur Pemberkasan</span>
            <span class="text-[11px] font-medium text-zinc-500">Langkah {{ $activeStep }} / 3</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
            @php
                $flowSteps = [
                    ['num' => 1, 'title' => 'Unggah Berkas', 'desc' => 'Lengkapi dokumen sesuai syarat tahap aktif.'],
                    ['num' => 2, 'title' => 'Verifikasi Akademik', 'desc' => 'Pantau status review dan catatan revisi.'],
                    ['num' => 3, 'title' => 'Ambil Ijazah', 'desc' => 'Unduh tanda terima PDF resmi untuk loket.'],
                ];
            @endphp
            @foreach($flowSteps as $step)
                @php
                    $isDone = $step['num'] < $activeStep || ($step['num'] === 3 && $receiptReady);
                    $isCurrent = $step['num'] === $activeStep && !$isDone;
                @endphp
                <div class="sp-item p-3.5 space-y-1.5 {{ $isCurrent ? 'border-orange-300 ring-1 ring-orange-100' : '' }}">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="w-5 h-5 rounded-full text-[10px] font-bold flex items-center justify-center flex-shrink-0 {{ $isDone ? 'bg-emerald-500 text-white' : ($isCurrent ? 'bg-[#FF4D00] text-white' : 'border border-zinc-300 text-zinc-500') }}">
                                @if($isDone)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                @else
                                    {{ $step['num'] }}
                                @endif
                            </span>
                            <span class="text-xs font-semibold text-zinc-900 truncate">{{ $step['title'] }}</span>
                        </div>
                        @if($isCurrent)
                            <span class="px-1.5 py-0.5 rounded-md bg-orange-50 text-[#FF4D00] text-[10px] font-semibold">Aktif</span>
                        @elseif($isDone)
                            <span class="px-1.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-semibold">Selesai</span>
                        @endif
                    </div>
                    <p class="text-[11px] text-zinc-500 leading-relaxed pl-7">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

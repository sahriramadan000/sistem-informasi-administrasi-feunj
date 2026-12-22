@extends('student_portal.layout')

@section('title', 'Beranda Mahasiswa')

@section('content')
<div class="space-y-6">
    {{-- Welcome Header --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold text-orange-600">{{ $student->graduationPeriod?->name ?? 'Portal Lulusan FEB UNJ' }}</p>
            <h1 class="text-xl font-extrabold text-slate-900 mt-0.5">Halo, {{ $student->name }}</h1>
            <p class="text-xs text-slate-500 mt-1">
                NIM <span class="font-mono font-bold text-slate-700">{{ $student->nim }}</span>
                &bull; {{ $student->studyProgram?->full_label ?? $student->degree_level }}
            </p>
        </div>
        <a href="{{ route('student.templates') }}"
            class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors self-start sm:self-center">
            Unduh Template Dokumen &rarr;
        </a>
    </div>

    {{-- Digital Receipt Banner when Ijazah Verification is Done --}}
    @if($student->canAccessIjazah() && $student->canDownloadIjazahReceipt())
        <div class="rounded-3xl bg-emerald-600 text-white p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/20">Siap Ambil Ijazah Fisik</span>
                <h2 class="text-lg font-extrabold">Seluruh Berkas Pengambilan Ijazah Anda Telah Disetujui!</h2>
                <p class="text-xs text-emerald-50">
                    Kode Tanda Terima: <strong class="font-mono">{{ $student->ijazah_receipt_code }}</strong>.
                    Unduh/cetak Tanda Terima Digital ini untuk ditunjukkan saat mengambil fisik Ijazah &amp; Transkrip di Loket Akademik FEB UNJ.
                </p>
            </div>
            <a href="{{ route('student.ijazah.receipt') }}" target="_blank"
                class="px-5 py-3 text-xs font-extrabold text-emerald-800 bg-white hover:bg-emerald-50 rounded-xl shadow-xs whitespace-nowrap text-center">
                Unduh / Cetak Tanda Terima (PDF)
            </a>
        </div>
    @endif

    {{-- Urgent Revision Banner (User Psychology: immediate actionable feedback) --}}
    @if($revisions->isNotEmpty())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-5 space-y-2.5">
            <div class="flex items-center gap-2 text-rose-800 font-extrabold text-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>
                Ada {{ $revisions->count() }} Dokumen Memerlukan Perbaikan
            </div>
            <ul class="space-y-1.5 text-xs text-rose-900">
                @foreach($revisions as $item)
                    <li class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 bg-white/80 rounded-xl px-3.5 py-2 border border-rose-100">
                        <div>
                            <span class="font-bold">{{ $item['doc']->name }}:</span>
                            <span>{{ $item['submission']->softcopy_note ?: $item['submission']->hardcopy_note ?: 'Silakan perbaiki dan unggah ulang berkas.' }}</span>
                        </div>
                        <a href="{{ $item['doc']->stage === 'ijazah' ? route('student.ijazah') : route('student.wisuda') }}"
                            class="text-rose-700 font-bold hover:underline whitespace-nowrap">Perbaiki &rarr;</a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Stage Cards (hanya menampilkan tahap yang diaktifkan oleh Admin) --}}
    @php
        $showWisuda = $student->canAccessWisuda();
        $showIjazah = $student->canAccessIjazah();
    @endphp
    @if(!$showWisuda && !$showIjazah)
        <div class="bg-white rounded-3xl border border-slate-200/80 p-8 text-center shadow-xs space-y-2">
            <h2 class="text-base font-extrabold text-slate-900">Belum Ada Tahap Pemberkasan Aktif</h2>
            <p class="text-xs text-slate-500 max-w-md mx-auto">
                Tahap Pemberkasan Wisuda maupun Pengambilan Ijazah belum dibuka untuk akun Anda. Silakan pantau pengumuman dari Bagian Akademik FEB UNJ.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 {{ $showWisuda && $showIjazah ? 'md:grid-cols-2' : '' }} gap-5">
            @if($showWisuda)
                {{-- Card 1: Pemberkasan Wisuda --}}
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs flex flex-col justify-between space-y-5">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-orange-50 text-orange-700">Tahap 1</span>
                            @if($student->isWisudaLocked())
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700">Selesai &amp; Valid</span>
                            @elseif($wisudaProgress['revisions'] > 0)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700">Perlu Revisi</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">{{ str_replace('_', ' ', ucfirst($student->wisuda_status)) }}</span>
                            @endif
                        </div>

                        <div>
                            <h2 class="text-lg font-extrabold text-slate-900">Pemberkasan Wisuda</h2>
                            <p class="text-xs text-slate-500 mt-1">Unggah seluruh dokumen syarat wisuda. Berkas bersama otomatis berlaku untuk pengambilan ijazah.</p>
                        </div>

                        <div class="space-y-1.5 pt-1">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-600">Progres Disetujui</span>
                                <span class="font-extrabold text-slate-900">{{ $wisudaProgress['approved'] }} / {{ $wisudaProgress['total'] }} berkas ({{ $wisudaProgress['percent'] }}%)</span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full {{ $student->isWisudaLocked() ? 'bg-emerald-500' : 'bg-orange-500' }}" style="width: {{ $wisudaProgress['percent'] }}%"></div>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('student.wisuda') }}"
                        class="w-full py-2.5 px-4 text-center text-xs font-bold rounded-xl transition-colors {{ $student->isWisudaLocked() ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-orange-600 text-white hover:bg-orange-700' }}">
                        {{ $student->isWisudaLocked() ? 'Lihat Berkas Wisuda' : 'Buka Halaman Pemberkasan Wisuda' }} &rarr;
                    </a>
                </div>
            @endif

            @if($showIjazah)
                {{-- Card 2: Pengambilan Ijazah --}}
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs flex flex-col justify-between space-y-5">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700">Tahap 2</span>
                            @if($student->ijazah_status === 'verified_done')
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700">Siap Ambil Ijazah</span>
                            @elseif($ijazahProgress['revisions'] > 0)
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700">Perlu Revisi</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600">{{ str_replace('_', ' ', ucfirst($student->ijazah_status)) }}</span>
                            @endif
                        </div>

                        <div>
                            <h2 class="text-lg font-extrabold text-slate-900">Pengambilan Ijazah &amp; Transkrip</h2>
                            <p class="text-xs text-slate-500 mt-1">Cukup lengkapi dokumen tambahan pengambilan ijazah tanpa mengunggah ulang berkas wisuda yang sudah disetujui.</p>
                        </div>

                        <div class="space-y-1.5 pt-1">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-600">Progres Disetujui</span>
                                <span class="font-extrabold text-slate-900">{{ $ijazahProgress['approved'] }} / {{ $ijazahProgress['total'] }} berkas ({{ $ijazahProgress['percent'] }}%)</span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full {{ $student->isIjazahLocked() ? 'bg-emerald-500' : 'bg-sky-600' }}" style="width: {{ $ijazahProgress['percent'] }}%"></div>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('student.ijazah') }}"
                        class="w-full py-2.5 px-4 text-center text-xs font-bold rounded-xl transition-colors {{ $student->isIjazahLocked() ? 'bg-emerald-600 text-white hover:bg-emerald-700' : 'bg-sky-600 text-white hover:bg-sky-700' }}">
                        {{ $student->isIjazahLocked() ? 'Lihat Status & Tanda Terima Ijazah' : 'Buka Halaman Pengambilan Ijazah' }} &rarr;
                    </a>
                </div>
            @endif
        </div>
    @endif
</div>
@endsection

@extends('student_portal.layout')

@section('title', 'Pengambilan Ijazah & Transkrip')

@section('content')
@php
    $miniCirc = 50.27;
    $ringOffset = round($miniCirc * (1 - $progress['percent'] / 100), 2);
@endphp

<div class="sp-enter space-y-4">
    {{-- Compact Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-zinc-200/75">
        <div class="space-y-0.5 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-lg sm:text-xl font-bold text-zinc-900 tracking-tight">Pengambilan Ijazah &amp; Transkrip</h1>
                <span class="px-2 py-0.5 rounded-md bg-zinc-900 text-white text-[10.5px] font-semibold">Tahap 2</span>
            </div>
            <p class="text-xs text-zinc-500">
                Dokumen wisuda yang sudah disetujui otomatis terpenuhi. Cukup lengkapi berkas tambahan di bawah.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 self-start sm:self-center flex-shrink-0 w-full sm:w-auto">
            <div class="w-full sm:w-52 rounded-lg bg-white border border-zinc-200/90 px-3 py-2 shadow-[0_1px_2px_rgba(15,23,42,0.025)] space-y-1.5">
                <div class="flex items-center justify-between text-[11px]">
                    <span class="font-medium text-zinc-500">Progres Disetujui</span>
                    <span class="font-semibold text-zinc-900 tabular-nums">{{ $progress['approved'] }}/{{ $progress['total'] }} <span class="text-zinc-400">({{ $progress['percent'] }}%)</span></span>
                </div>
                <div class="w-full h-1.5 rounded-full bg-zinc-100 overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500 {{ $isLocked ? 'bg-emerald-500' : 'bg-zinc-900' }}" style="width: {{ $progress['percent'] }}%"></div>
                </div>
            </div>

            @if($student->canDownloadIjazahReceipt())
                <a href="{{ route('student.ijazah.receipt') }}" target="_blank"
                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold whitespace-nowrap transition-colors">
                    <span>Cetak Tanda Terima PDF</span>
                </a>
            @endif
        </div>
    </div>

    {{-- Auto-Reuse Tray --}}
    @if($reusedDocs->isNotEmpty())
        <details class="rounded-2xl bg-emerald-50/65 border border-emerald-200/80 p-3 text-xs" open>
            <summary class="cursor-pointer font-semibold text-emerald-900 flex items-center justify-between gap-2 px-1 list-none">
                <span class="flex items-center gap-2">
                    <span class="w-4 h-4 rounded-full bg-emerald-500 text-white inline-flex items-center justify-center flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </span>
                    <span>{{ $reusedDocs->count() }} Dokumen Terpenuhi Otomatis dari Pemberkasan Wisuda</span>
                </span>
                <span class="text-[11px] font-medium text-emerald-700 whitespace-nowrap">Tampilkan / Sembunyikan</span>
            </summary>
            <div class="mt-2.5 grid grid-cols-1 sm:grid-cols-2 gap-2">
                @foreach($reusedDocs as $rDoc)
                    @php $rSub = $submissions->get($rDoc->id); @endphp
                    <div class="bg-white rounded-xl px-3.5 py-2.5 border border-emerald-200/70 flex items-center justify-between gap-2">
                        <span class="font-medium text-zinc-800 truncate">{{ $rDoc->name }}</span>
                        @if($rSub && ($rSub->local_temp_path || $rSub->gdrive_web_view_link))
                            <a href="{{ route('student.submissions.preview', $rSub) }}" target="_blank" class="text-[11px] font-semibold text-emerald-700 hover:underline whitespace-nowrap">Lihat</a>
                        @else
                            <span class="px-1.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10.5px] font-medium">Valid</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </details>
    @endif

    {{-- Remaining / Additional Documents Tray (Compact Numbered 1-Column List) --}}
    <div class="sp-tray space-y-2.5">
        <div class="flex items-center justify-between px-1">
            <div class="flex items-center gap-2 text-xs font-semibold text-zinc-800">
                <span class="w-2 h-2 rounded-full bg-zinc-700"></span>
                <span>Dokumen Tambahan Pengambilan Ijazah</span>
            </div>
            <span class="text-[11px] font-medium text-zinc-500 tabular-nums">{{ $activeDocs->count() }} berkas</span>
        </div>

        <div class="space-y-2">
            @forelse($activeDocs as $doc)
                @include('student_portal._document_card', [
                    'doc' => $doc,
                    'sub' => $submissions->get($doc->id),
                    'isLocked' => $isLocked,
                    'index' => $loop->iteration,
                ])
            @empty
                <div class="sp-item p-8 text-center text-xs font-semibold text-emerald-700">
                    Seluruh dokumen persyaratan Pengambilan Ijazah Anda telah terpenuhi!
                </div>
            @endforelse
        </div>
    </div>
</div>

@include('student_portal._upload_modal')
@endsection

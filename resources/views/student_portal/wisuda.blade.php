@extends('student_portal.layout')

@section('title', 'Pemberkasan Wisuda')

@section('content')
<div class="space-y-5">
    {{-- Header & Progress --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700">Tahap 1</span>
                <h1 class="text-xl font-extrabold text-slate-900 mt-1">Pemberkasan Wisuda</h1>
                <p class="text-xs text-slate-500 mt-0.5">Unggah seluruh berkas syarat wisuda. Berkas bersama tidak perlu diunggah ulang saat Pengambilan Ijazah.</p>
            </div>
            @if($isLocked)
                <span class="px-3.5 py-2 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold">
                    Selesai &amp; Disahkan ({{ $student->wisuda_finalized_at?->format('d M Y') }})
                </span>
            @endif
        </div>

        <div class="space-y-1.5">
            <div class="flex items-center justify-between text-xs">
                <span class="font-semibold text-slate-600">Progres Verifikasi Wisuda</span>
                <span class="font-extrabold text-slate-900">{{ $progress['approved'] }} / {{ $progress['total'] }} berkas disetujui ({{ $progress['percent'] }}%)</span>
            </div>
            <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                <div class="h-full rounded-full {{ $isLocked ? 'bg-emerald-500' : 'bg-orange-500' }}" style="width: {{ $progress['percent'] }}%"></div>
            </div>
        </div>
    </div>

    {{-- Document Cards --}}
    <div class="space-y-3.5">
        @forelse($documents as $doc)
            @include('student_portal._document_card', [
                'doc' => $doc,
                'sub' => $submissions->get($doc->id),
                'isLocked' => $isLocked,
            ])
        @empty
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-xs text-slate-500">
                Belum ada daftar persyaratan dokumen wisuda yang aktif.
            </div>
        @endforelse
    </div>
</div>
@endsection

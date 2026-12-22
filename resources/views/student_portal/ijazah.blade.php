@extends('student_portal.layout')

@section('title', 'Pengambilan Ijazah & Transkrip')

@section('content')
<div class="space-y-5">
    {{-- Header & Progress --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-purple-50 text-purple-700">Tahap 2</span>
                <h1 class="text-xl font-extrabold text-slate-900 mt-1">Pengambilan Ijazah &amp; Transkrip Nilai</h1>
                <p class="text-xs text-slate-500 mt-0.5">Dokumen yang sudah disetujui saat Pemberkasan Wisuda otomatis terpenuhi. Cukup lengkapi dokumen tambahan di bawah ini.</p>
            </div>
            @if($student->canDownloadIjazahReceipt())
                <a href="{{ route('student.ijazah.receipt') }}" target="_blank"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-xs">
                    Cetak Tanda Terima Digital (PDF)
                </a>
            @endif
        </div>

        <div class="space-y-1.5">
            <div class="flex items-center justify-between text-xs">
                <span class="font-semibold text-slate-600">Progres Verifikasi Pengambilan Ijazah</span>
                <span class="font-extrabold text-slate-900">{{ $progress['approved'] }} / {{ $progress['total'] }} berkas disetujui ({{ $progress['percent'] }}%)</span>
            </div>
            <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                <div class="h-full rounded-full {{ $isLocked ? 'bg-emerald-500' : 'bg-purple-600' }}" style="width: {{ $progress['percent'] }}%"></div>
            </div>
        </div>
    </div>

    {{-- Auto-Reuse Section: Dokumen dari Wisuda yang Sudah Terpenuhi --}}
    @if($reusedDocs->isNotEmpty())
        <details class="bg-emerald-50/70 rounded-2xl border border-emerald-200 p-4 text-xs" open>
            <summary class="cursor-pointer font-extrabold text-emerald-900 flex items-center justify-between">
                <span>{{ $reusedDocs->count() }} Dokumen Sudah Terpenuhi Otomatis dari Pemberkasan Wisuda (Tidak Perlu Upload Ulang)</span>
                <span class="text-[11px] font-semibold text-emerald-700">Tampilkan/Sembunyikan</span>
            </summary>
            <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-2">
                @foreach($reusedDocs as $rDoc)
                    @php $rSub = $submissions->get($rDoc->id); @endphp
                    <div class="bg-white rounded-xl px-3.5 py-2.5 border border-emerald-200/70 flex items-center justify-between gap-2">
                        <span class="font-semibold text-slate-800">{{ $rDoc->name }}</span>
                        @if($rSub && ($rSub->local_temp_path || $rSub->gdrive_web_view_link))
                            <a href="{{ route('student.submissions.preview', $rSub) }}" target="_blank" class="text-[11px] font-bold text-emerald-700 hover:underline whitespace-nowrap">Lihat</a>
                        @else
                            <span class="text-[11px] font-bold text-emerald-700">Valid</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </details>
    @endif

    {{-- Remaining / Additional Documents for Ijazah --}}
    <div class="space-y-3.5">
        @forelse($activeDocs as $doc)
            @include('student_portal._document_card', [
                'doc' => $doc,
                'sub' => $submissions->get($doc->id),
                'isLocked' => $isLocked,
            ])
        @empty
            <div class="bg-emerald-50 rounded-2xl border border-emerald-200 p-6 text-center text-xs font-semibold text-emerald-800">
                Seluruh dokumen persyaratan Pengambilan Ijazah Anda telah terpenuhi!
            </div>
        @endforelse
    </div>
</div>
@endsection

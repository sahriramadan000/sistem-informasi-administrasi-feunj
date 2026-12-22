@extends('student_portal.layout')

@section('title', 'Pusat Unduhan Template Dokumen')

@section('content')
@php
    $hasAnyTemplate = $wisudaTemplates->isNotEmpty() || $ijazahTemplates->isNotEmpty();
@endphp

<div class="space-y-6">
    {{-- Header --}}
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs">
        <h1 class="text-xl font-extrabold text-slate-900">Template Dokumen Wisuda &amp; Ijazah</h1>
        <p class="text-xs text-slate-500 mt-1">
            Unduh formulir resmi FEB UNJ di bawah ini, isi di perangkat Anda, cetak atau tandatangani jika diperlukan, lalu unggah kembali pada halaman pemberkasan masing-masing.
        </p>
    </div>

    @if(!$hasAnyTemplate)
        <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-10 text-center">
            <p class="text-sm font-bold text-slate-700">Belum ada template dokumen yang tersedia</p>
            <p class="text-xs text-slate-500 mt-1">Template akan otomatis tampil di sini apabila Bagian Akademik FEB UNJ melampirkan formulir pada persyaratan dokumen.</p>
        </div>
    @else
        {{-- Template Tahap Pemberkasan Wisuda --}}
        @if($wisudaTemplates->isNotEmpty())
            <div class="space-y-3">
                <div class="flex items-center justify-between px-1">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                        <h2 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">Template Pemberkasan Wisuda</h2>
                    </div>
                    <span class="text-[11px] font-semibold text-orange-700 bg-orange-50 border border-orange-200/70 px-2.5 py-0.5 rounded-full">
                        {{ $wisudaTemplates->count() }} file
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($wisudaTemplates as $doc)
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex items-center justify-between gap-3 hover:border-orange-200 transition-colors">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="text-xs font-bold text-slate-900 truncate">{{ $doc->name }}</span>
                                    @if($doc->stage === \App\Models\RequirementDocument::STAGE_BOTH)
                                        <span class="inline-flex px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">Auto-Reuse</span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-500 truncate mt-0.5">{{ $doc->template_original_name ?: basename($doc->template_path) }}</div>
                            </div>
                            <a href="{{ route('student.documents.template', $doc) }}"
                                class="px-3.5 py-2 text-xs font-bold text-white bg-orange-600 hover:bg-orange-700 rounded-xl whitespace-nowrap transition-colors">
                                Unduh
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Template Tahap Pengambilan Ijazah --}}
        @if($ijazahTemplates->isNotEmpty())
            <div class="space-y-3">
                <div class="flex items-center justify-between px-1">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                        <h2 class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">Template Pengambilan Ijazah</h2>
                    </div>
                    <span class="text-[11px] font-semibold text-sky-700 bg-sky-50 border border-sky-200/70 px-2.5 py-0.5 rounded-full">
                        {{ $ijazahTemplates->count() }} file
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($ijazahTemplates as $doc)
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex items-center justify-between gap-3 hover:border-sky-200 transition-colors">
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="text-xs font-bold text-slate-900 truncate">{{ $doc->name }}</span>
                                    @if($doc->stage === \App\Models\RequirementDocument::STAGE_BOTH)
                                        <span class="inline-flex px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/70">Auto-Reuse</span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-500 truncate mt-0.5">{{ $doc->template_original_name ?: basename($doc->template_path) }}</div>
                            </div>
                            <a href="{{ route('student.documents.template', $doc) }}"
                                class="px-3.5 py-2 text-xs font-bold text-white bg-sky-600 hover:bg-sky-700 rounded-xl whitespace-nowrap transition-colors">
                                Unduh
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endif
</div>
@endsection

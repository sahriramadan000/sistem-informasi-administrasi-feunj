@extends('layouts.app')

@section('title', $document ? 'Edit Jenis Dokumen' : 'Tambah Jenis Dokumen')

@push('styles')
    <style>
        .mac-card {
            background: #ffffff;
            border-radius: 1.5rem;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03), 0 2px 6px -1px rgba(0, 0, 0, 0.02);
        }
        .mac-step-badge {
            width: 34px;
            height: 34px;
            border-radius: 11px;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ea580c;
            font-weight: 800;
            font-size: 0.85rem;
            flex-shrink: 0;
        }
        .doc-input {
            width: 100%;
            height: 40px;
            padding: 0.5rem 0.85rem;
            font-size: 0.8125rem;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            color: #0f172a;
            outline: none;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }
        .doc-input:hover { background-color: #ffffff; }
        .doc-input:focus {
            background-color: #ffffff;
            border-color: #FF4D00;
            box-shadow: 0 0 0 3px rgba(255, 77, 0, 0.12);
        }
        .doc-textarea {
            width: 100%;
            padding: 0.65rem 0.85rem;
            font-size: 0.8125rem;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            color: #0f172a;
            outline: none;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }
        .doc-textarea:hover { background-color: #ffffff; }
        .doc-textarea:focus {
            background-color: #ffffff;
            border-color: #FF4D00;
            box-shadow: 0 0 0 3px rgba(255, 77, 0, 0.12);
        }
        .doc-form-wrap .select2-container--default .select2-selection--single {
            height: 40px !important;
            border-radius: 0.75rem !important;
            border: 1px solid #e2e8f0 !important;
            background-color: #f8fafc !important;
            display: flex !important;
            align-items: center !important;
        }
        .doc-form-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
            font-size: 0.8125rem !important;
            line-height: 38px !important;
            padding-left: 0.85rem !important;
            padding-right: 1.9rem !important;
            color: #0f172a !important;
        }
        .doc-form-wrap .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px !important;
        }
        /* Interactive Option Cards dengan semantik warna konsisten */
        .opt-card {
            display: flex;
            align-items: flex-start;
            gap: 0.7rem;
            padding: 0.9rem 1rem;
            border-radius: 1rem;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.18s ease;
        }
        .opt-card:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }
        .opt-card[data-accent="orange"]:has(input:checked) {
            background: #fff7ed;
            border-color: #FF4D00;
            box-shadow: 0 0 0 3px rgba(255, 77, 0, 0.08);
        }
        .opt-card[data-accent="emerald"]:has(input:checked) {
            background: #ecfdf5;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.08);
        }
        .opt-card[data-accent="sky"]:has(input:checked) {
            background: #f0f9ff;
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.08);
        }
        .opt-card[data-accent="slate"]:has(input:checked) {
            background: #f8fafc;
            border-color: #0f172a;
            box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.06);
        }
        /* iOS / macOS Pill Toggle Switch */
        .mac-switch {
            position: relative;
            display: inline-flex;
            align-items: center;
            width: 42px;
            height: 24px;
            flex-shrink: 0;
        }
        .mac-switch input {
            opacity: 0;
            width: 0;
            height: 0;
            position: absolute;
        }
        .mac-switch-track {
            position: absolute;
            inset: 0;
            border-radius: 9999px;
            background-color: #cbd5e1;
            transition: background-color 0.2s ease;
        }
        .mac-switch-track::after {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 18px;
            height: 18px;
            border-radius: 9999px;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.18);
            transition: transform 0.2s ease;
        }
        .mac-switch input:checked + .mac-switch-track {
            background-color: #FF4D00;
        }
        .mac-switch.is-emerald input:checked + .mac-switch-track {
            background-color: #10b981;
        }
        .mac-switch input:checked + .mac-switch-track::after {
            transform: translateX(18px);
        }
    </style>
@endpush

@section('content')
@php
    $isEdit = (bool) $document;
    $defaultStage = in_array(request('stage'), ['wisuda', 'ijazah', 'both'], true) ? request('stage') : 'wisuda';
    $stageVal = old('stage', $document->stage ?? $defaultStage);
    $typeVal = old('submission_type', $document->submission_type ?? 'upload_only');
    $condVal = old('condition_type', $document->condition_type ?? 'always');
    $metaFields = $document?->metadata_fields ?? [];
    $backStage = $stageVal === 'ijazah' ? 'ijazah' : 'wisuda';
@endphp

<div class="max-w-6xl mx-auto space-y-6 pb-12">
    {{-- ── Page Header ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-gray-200/80">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#FF4D00] to-amber-500 flex items-center justify-center text-white shadow-xs flex-shrink-0">
                <i data-lucide="{{ $isEdit ? 'file-pen-line' : 'file-plus-2' }}" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">
                    {{ $isEdit ? 'Edit Jenis Dokumen' : 'Tambah Jenis Dokumen' }}
                </h1>
                <p class="text-xs sm:text-sm text-gray-500">
                    Susun persyaratan dokumen secara terstruktur — pratinjau tampilan mahasiswa diperbarui otomatis di sisi kanan
                </p>
            </div>
        </div>

        <a href="{{ route('graduation.documents.index', ['stage' => $backStage]) }}"
            class="inline-flex items-center gap-2 px-4 py-2 text-xs sm:text-sm font-semibold text-gray-700 bg-white hover:bg-gray-50 border border-gray-200 rounded-full shadow-2xs transition-all active:scale-[0.98] self-start sm:self-auto">
            <i data-lucide="arrow-left" class="w-4 h-4 text-gray-500"></i>
            <span>Kembali</span>
        </a>
    </div>

    {{-- ── 2-Column Workspace: Form (8 cols) + Live Preview & Status (4 cols) ── --}}
    <form method="POST"
        action="{{ $isEdit ? route('graduation.documents.update', $document) : route('graduation.documents.store') }}"
        enctype="multipart/form-data"
        class="doc-form-wrap grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf
        @if($isEdit) @method('PUT') @endif
        <input type="hidden" name="sort_order" value="{{ old('sort_order', $document->sort_order ?? $nextOrder) }}">

        {{-- ══ KOLOM KIRI (8 cols): Langkah Pengaturan ══ --}}
        <div class="lg:col-span-8 space-y-5">
            {{-- Card 1: Identitas Dokumen --}}
            <div class="mac-card p-6 space-y-5">
                <div class="flex items-center gap-3 pb-3.5 border-b border-gray-100">
                    <div class="mac-step-badge">1</div>
                    <div>
                        <h2 class="text-sm font-extrabold text-gray-900">Identitas &amp; Panduan Dokumen</h2>
                        <p class="text-xs text-gray-500">Informasi yang langsung dibaca mahasiswa saat melengkapi berkas</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-start">
                    <div class="sm:col-span-8">
                        <label for="doc_name" class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Nama Dokumen <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="doc_name" name="name" required
                            value="{{ old('name', $document->name ?? '') }}"
                            placeholder="Mis. Surat Keterangan Publikasi Jurnal Ilmiah"
                            class="doc-input @error('name') !border-rose-500 @enderror">
                        @error('name')
                            <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-4">
                        <label for="doc_code" class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Kode Sistem <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="doc_code" name="code" required
                            value="{{ old('code', $document->code ?? '') }}"
                            placeholder="KET_PUBLIKASI"
                            class="doc-input uppercase @error('code') !border-rose-500 @enderror">
                        @error('code')
                            <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="doc_description" class="block text-xs font-semibold text-gray-700 mb-1.5">
                        Panduan Singkat untuk Mahasiswa <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <textarea id="doc_description" name="description" rows="2"
                        placeholder="Contoh: Unggah scan surat yang sudah ditandatangani dalam format PDF jelas terbaca..."
                        class="doc-textarea">{{ old('description', $document->description ?? '') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                    <div>
                        <label for="doc_condition_type" class="block text-xs font-semibold text-gray-700 mb-1.5">
                            Sifat Kewajiban <span class="text-rose-500">*</span>
                        </label>
                        <select id="doc_condition_type" name="condition_type" class="w-full text-xs">
                            <option value="always" {{ $condVal === 'always' ? 'selected' : '' }}>Wajib (Semua Mahasiswa)</option>
                            <option value="rpl_only" {{ $condVal === 'rpl_only' ? 'selected' : '' }}>Khusus RPL / Pindahan</option>
                            <option value="optional" {{ $condVal === 'optional' ? 'selected' : '' }}>Opsional (Tidak Wajib)</option>
                        </select>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold text-gray-700 mb-1.5">Status Dokumen</span>
                        <label class="flex items-center justify-between h-10 px-3.5 rounded-xl bg-slate-50 border border-gray-200 cursor-pointer hover:bg-white transition-colors">
                            <span class="text-xs font-bold text-gray-800">Aktif &amp; Tampil di Portal</span>
                            <span class="mac-switch is-emerald">
                                <input type="checkbox" id="doc_is_active" name="is_active" value="1"
                                    {{ old('is_active', $document->is_active ?? true) ? 'checked' : '' }}>
                                <span class="mac-switch-track"></span>
                            </span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Card 2: Tahap Berlaku & Mekanisme Pengumpulan --}}
            <div class="mac-card p-6 space-y-5">
                <div class="flex items-center gap-3 pb-3.5 border-b border-gray-100">
                    <div class="mac-step-badge">2</div>
                    <div>
                        <h2 class="text-sm font-extrabold text-gray-900">Tahap Berlaku &amp; Cara Pengumpulan</h2>
                        <p class="text-xs text-gray-500">Pilih di tahap mana dokumen diminta dan metode verifikasinya</p>
                    </div>
                </div>

                {{-- Berlaku untuk Tahap --}}
                <div class="space-y-2">
                    <span class="block text-xs font-semibold text-gray-700">Berlaku untuk Tahap <span class="text-rose-500">*</span></span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="opt-card" data-accent="orange">
                            <input type="radio" name="stage" value="wisuda" {{ $stageVal === 'wisuda' ? 'checked' : '' }}
                                class="mt-0.5 text-[#FF4D00] focus:ring-[#FF4D00]">
                            <div>
                                <span class="text-xs font-extrabold text-gray-900 block">Wisuda Saja</span>
                                <span class="text-[11px] text-gray-500 leading-snug">Tampil khusus di Pemberkasan Wisuda.</span>
                            </div>
                        </label>
                        <label class="opt-card" data-accent="emerald">
                            <input type="radio" name="stage" value="both" {{ $stageVal === 'both' ? 'checked' : '' }}
                                class="mt-0.5 text-emerald-600 focus:ring-emerald-600">
                            <div>
                                <span class="text-xs font-extrabold text-gray-900 block">Wisuda &amp; Ijazah</span>
                                <span class="text-[11px] text-gray-500 leading-snug">Auto-Reuse: unggah sekali untuk 2 tahap.</span>
                            </div>
                        </label>
                        <label class="opt-card" data-accent="sky">
                            <input type="radio" name="stage" value="ijazah" {{ $stageVal === 'ijazah' ? 'checked' : '' }}
                                class="mt-0.5 text-sky-600 focus:ring-sky-600">
                            <div>
                                <span class="text-xs font-extrabold text-gray-900 block">Ijazah Saja</span>
                                <span class="text-[11px] text-gray-500 leading-snug">Tampil khusus di Pengambilan Ijazah.</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Tipe Pengumpulan --}}
                <div class="space-y-2">
                    <span class="block text-xs font-semibold text-gray-700">Metode Pengumpulan <span class="text-rose-500">*</span></span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="opt-card" data-accent="slate">
                            <input type="radio" name="submission_type" value="upload_only" onchange="toggleUploadOptions()"
                                {{ $typeVal === 'upload_only' ? 'checked' : '' }} class="mt-0.5 text-gray-900 focus:ring-gray-900">
                            <div>
                                <span class="text-xs font-extrabold text-gray-900 block">Upload File</span>
                                <span class="text-[11px] text-gray-500 leading-snug">1 verifikasi softcopy digital.</span>
                            </div>
                        </label>
                        <label class="opt-card" data-accent="slate">
                            <input type="radio" name="submission_type" value="hardcopy_only" onchange="toggleUploadOptions()"
                                {{ $typeVal === 'hardcopy_only' ? 'checked' : '' }} class="mt-0.5 text-gray-900 focus:ring-gray-900">
                            <div>
                                <span class="text-xs font-extrabold text-gray-900 block">Hardcopy Saja</span>
                                <span class="text-[11px] text-gray-500 leading-snug">Tanpa upload; serah terima fisik.</span>
                            </div>
                        </label>
                        <label class="opt-card" data-accent="orange">
                            <input type="radio" name="submission_type" value="upload_and_hardcopy" onchange="toggleUploadOptions()"
                                {{ $typeVal === 'upload_and_hardcopy' ? 'checked' : '' }} class="mt-0.5 text-[#FF4D00] focus:ring-[#FF4D00]">
                            <div>
                                <span class="text-xs font-extrabold text-gray-900 block">Upload + Hardcopy</span>
                                <span class="text-[11px] text-gray-500 leading-snug">2 verifikasi (Softcopy &amp; Fisik).</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Opsi File & Studio TTD (otomatis tersembunyi jika hardcopy_only) --}}
                <div id="uploadOptionsBox" class="pt-4 border-t border-gray-100 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="doc_mimes" class="block text-xs font-semibold text-gray-700 mb-1.5">Format File Diizinkan</label>
                            <input type="text" id="doc_mimes" name="allowed_mimes"
                                value="{{ old('allowed_mimes', $document->allowed_mimes ?? 'pdf,jpg,jpeg,png') }}"
                                class="doc-input">
                        </div>
                        <div>
                            <label for="doc_max_size" class="block text-xs font-semibold text-gray-700 mb-1.5">Batas Ukuran File (MB)</label>
                            <input type="number" id="doc_max_size" name="max_size_mb" min="1" max="10"
                                value="{{ old('max_size_mb', $document->max_size_mb ?? 2) }}"
                                class="doc-input">
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-gray-200/80 space-y-3.5">
                        <label class="flex items-center justify-between gap-3 cursor-pointer">
                            <div>
                                <span class="text-xs font-extrabold text-gray-900 block">Perlu Tanda Tangan Digital Admin (Studio TTD)</span>
                                <span class="text-[11px] text-gray-500">Aktifkan jika berkas mahasiswa perlu dibubuhi TTD pejabat melalui Studio TTD saat verifikasi.</span>
                            </div>
                            <span class="mac-switch">
                                <input type="checkbox" name="requires_admin_signature" id="reqSignCheck" value="1" onchange="toggleSignatoryBox()"
                                    {{ old('requires_admin_signature', $document->requires_admin_signature ?? false) ? 'checked' : '' }}>
                                <span class="mac-switch-track"></span>
                            </span>
                        </label>

                        <div id="signatoryBox" class="pt-2 border-t border-gray-200/70">
                            <label for="doc_default_signatory_id" class="block text-xs font-semibold text-gray-700 mb-1.5">Penandatangan Default <span class="text-gray-400 font-normal">(opsional)</span></label>
                            <select id="doc_default_signatory_id" name="default_signatory_id" class="w-full text-xs">
                                <option value="">-- Pilih saat membuka Studio TTD --</option>
                                @foreach($signatories as $sig)
                                    <option value="{{ $sig->id }}" {{ old('default_signatory_id', $document->default_signatory_id ?? '') == $sig->id ? 'selected' : '' }}>
                                        {{ $sig->name }} ({{ $sig->position }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 3: Metadata Tambahan & Template --}}
            <div class="mac-card p-6 space-y-6">
                <div class="space-y-3.5">
                    <div class="flex items-center justify-between gap-3 pb-3 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="mac-step-badge">3</div>
                            <div>
                                <h2 class="text-sm font-extrabold text-gray-900">Kolom Metadata &amp; Template <span class="text-xs font-normal text-gray-400">(opsional)</span></h2>
                                <p class="text-xs text-gray-500">Tambahkan isian teks/link (mis. Nama &amp; Link Jurnal) atau lampirkan template formulir</p>
                            </div>
                        </div>
                        <button type="button" onclick="addMetaRow()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-bold text-[#FF4D00] bg-orange-50 hover:bg-orange-100 border border-orange-200/80 rounded-full transition-colors cursor-pointer whitespace-nowrap">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            <span>Tambah Kolom</span>
                        </button>
                    </div>

                    <div id="metaContainer" class="space-y-2.5">
                        @foreach($metaFields as $idx => $field)
                            <div class="meta-row grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 rounded-xl bg-slate-50 border border-gray-200/80 items-center">
                                <input type="text" name="meta_label[]" value="{{ $field['label'] ?? '' }}" placeholder="Label (mis. Nama Jurnal)" class="sm:col-span-4 doc-input !h-9 !text-xs !bg-white">
                                <select name="meta_type[]" class="sm:col-span-2 doc-input !h-9 !text-xs !bg-white cursor-pointer">
                                    <option value="text" {{ ($field['type'] ?? 'text') === 'text' ? 'selected' : '' }}>Teks</option>
                                    <option value="url" {{ ($field['type'] ?? '') === 'url' ? 'selected' : '' }}>URL/Link</option>
                                    <option value="date" {{ ($field['type'] ?? '') === 'date' ? 'selected' : '' }}>Tanggal</option>
                                    <option value="textarea" {{ ($field['type'] ?? '') === 'textarea' ? 'selected' : '' }}>Paragraf</option>
                                </select>
                                <input type="text" name="meta_placeholder[]" value="{{ $field['placeholder'] ?? '' }}" placeholder="Placeholder contoh isian" class="sm:col-span-4 doc-input !h-9 !text-xs !bg-white">
                                <label class="sm:col-span-1 inline-flex items-center gap-1 text-xs font-semibold text-gray-700 cursor-pointer">
                                    <input type="hidden" name="meta_required[{{ $idx }}]" value="0">
                                    <input type="checkbox" name="meta_required[{{ $idx }}]" value="1" {{ !empty($field['required']) ? 'checked' : '' }} class="rounded text-[#FF4D00]"> Wajib
                                </label>
                                <button type="button" onclick="this.closest('.meta-row').remove(); updatePreview();" class="sm:col-span-1 p-1.5 rounded-lg text-gray-400 hover:bg-rose-50 hover:text-rose-600 flex items-center justify-center cursor-pointer" title="Hapus kolom">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Template Upload --}}
                <div class="pt-4 border-t border-gray-100 space-y-2.5">
                    <label class="block text-xs font-semibold text-gray-700">
                        File Template Dokumen <span class="text-gray-400 font-normal">(PDF/DOCX/XLSX, maks 5 MB — opsional)</span>
                    </label>

                    @if($isEdit && $document->template_path)
                        <div class="flex flex-wrap items-center justify-between gap-2 p-3 rounded-xl bg-emerald-50 border border-emerald-200/70 text-xs">
                            <div class="flex items-center gap-2">
                                <i data-lucide="file-text" class="w-4 h-4 text-emerald-700"></i>
                                <a href="{{ route('graduation.documents.template', $document) }}" class="font-bold text-emerald-800 hover:underline">
                                    {{ $document->template_original_name }}
                                </a>
                            </div>
                            <label class="inline-flex items-center gap-1.5 text-rose-600 font-bold cursor-pointer">
                                <input type="checkbox" name="remove_template" value="1" class="rounded text-rose-600"> Lepas template
                            </label>
                        </div>
                    @endif

                    <input type="file" name="template_file" accept=".pdf,.doc,.docx,.xls,.xlsx"
                        class="block w-full text-xs text-gray-600 border border-dashed border-gray-300 rounded-xl p-3 bg-slate-50 hover:bg-white transition-colors file:mr-3 file:py-1.5 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-orange-50 file:text-[#FF4D00] hover:file:bg-orange-100">
                </div>
            </div>
        </div>

        {{-- ══ KOLOM KANAN (4 cols): Sticky Live Preview & Tombol Simpan ══ --}}
        <div class="lg:col-span-4 lg:sticky lg:top-24 space-y-4">
            <div class="mac-card overflow-hidden">
                <div class="px-5 py-3.5 bg-slate-50/80 border-b border-gray-100 flex items-center justify-between">
                    <span class="text-xs font-extrabold text-gray-800 flex items-center gap-1.5">
                        <i data-lucide="eye" class="w-3.5 h-3.5 text-[#FF4D00]"></i>
                        Pratinjau di Portal Mahasiswa
                    </span>
                    <span id="pvStatusBadge" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">Aktif</span>
                </div>

                <div class="p-5 space-y-3.5">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span id="pvStageBadge" class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-orange-50 text-[#FF4D00] border border-orange-200/80">Tahap Wisuda</span>
                            <span id="pvCondBadge" class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600">Wajib</span>
                        </div>
                        <h3 id="pvName" class="text-sm font-extrabold text-gray-900 pt-1">
                            {{ old('name', $document->name ?? 'Nama Dokumen Persyaratan') }}
                        </h3>
                        <p id="pvDesc" class="text-xs text-gray-500 leading-relaxed">
                            {{ old('description', $document->description ?? 'Panduan singkat yang membantu mahasiswa memahami syarat berkas akan tampil di sini.') }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 pt-2 border-t border-gray-100 text-[10px] font-bold">
                        <span id="pvTypeBadge" class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700">Upload File</span>
                        <span id="pvSignBadge" class="hidden px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 border border-amber-200/80">Perlu TTD Admin</span>
                        <span id="pvMetaBadge" class="hidden px-2 py-0.5 rounded-md bg-slate-100 text-slate-700"></span>
                    </div>
                </div>
            </div>

            {{-- Primary Action Card --}}
            <div class="mac-card p-5 space-y-3">
                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706] rounded-xl shadow-xs hover:shadow-md transition-all active:scale-[0.98] cursor-pointer">
                    <i data-lucide="{{ $isEdit ? 'save' : 'check' }}" class="w-4 h-4"></i>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jenis Dokumen' }}</span>
                </button>
                <a href="{{ route('graduation.documents.index', ['stage' => $backStage]) }}"
                    class="w-full inline-flex items-center justify-center px-5 py-2.5 text-xs font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                    Batal
                </a>
                <p class="text-[11px] text-gray-400 text-center leading-relaxed">
                    Urutan tampil dokumen dapat diatur langsung dengan menggeser (drag &amp; drop) di daftar Jenis Dokumen.
                </p>
            </div>
        </div>
    </form>
</div>

<script>
let metaIdx = {{ count($metaFields) }};
let codeManuallyEdited = {{ $isEdit ? 'true' : 'false' }};

document.getElementById('doc_code')?.addEventListener('input', () => {
    codeManuallyEdited = true;
});

document.getElementById('doc_name')?.addEventListener('input', (e) => {
    if (!codeManuallyEdited) {
        const slug = e.target.value
            .toUpperCase()
            .replace(/[^A-Z0-9\s]/g, '')
            .trim()
            .replace(/\s+/g, '_')
            .slice(0, 32);
        const codeEl = document.getElementById('doc_code');
        if (codeEl) codeEl.value = slug;
    }
    updatePreview();
});

document.getElementById('doc_description')?.addEventListener('input', updatePreview);
document.getElementById('doc_is_active')?.addEventListener('change', updatePreview);
document.querySelectorAll('input[name="stage"]').forEach(el => el.addEventListener('change', updatePreview));

function addMetaRow() {
    const idx = metaIdx++;
    const row = document.createElement('div');
    row.className = 'meta-row grid grid-cols-1 sm:grid-cols-12 gap-2 p-3 rounded-xl bg-slate-50 border border-gray-200/80 items-center';
    row.innerHTML = `
        <input type="text" name="meta_label[]" placeholder="Label (mis. Nama Jurnal)" class="sm:col-span-4 doc-input !h-9 !text-xs !bg-white">
        <select name="meta_type[]" class="sm:col-span-2 doc-input !h-9 !text-xs !bg-white cursor-pointer">
            <option value="text">Teks</option>
            <option value="url">URL/Link</option>
            <option value="date">Tanggal</option>
            <option value="textarea">Paragraf</option>
        </select>
        <input type="text" name="meta_placeholder[]" placeholder="Placeholder contoh isian" class="sm:col-span-4 doc-input !h-9 !text-xs !bg-white">
        <label class="sm:col-span-1 inline-flex items-center gap-1 text-xs font-semibold text-gray-700 cursor-pointer">
            <input type="hidden" name="meta_required[${idx}]" value="0">
            <input type="checkbox" name="meta_required[${idx}]" value="1" checked class="rounded text-[#FF4D00]"> Wajib
        </label>
        <button type="button" onclick="this.closest('.meta-row').remove(); updatePreview();" class="sm:col-span-1 p-1.5 rounded-lg text-gray-400 hover:bg-rose-50 hover:text-rose-600 flex items-center justify-center cursor-pointer" title="Hapus kolom">&times;</button>
    `;
    document.getElementById('metaContainer').appendChild(row);
    updatePreview();
}

function toggleUploadOptions() {
    const selected = document.querySelector('input[name="submission_type"]:checked')?.value;
    document.getElementById('uploadOptionsBox').style.display = selected === 'hardcopy_only' ? 'none' : 'block';
    updatePreview();
}

function toggleSignatoryBox() {
    const checked = document.getElementById('reqSignCheck').checked;
    document.getElementById('signatoryBox').style.display = checked ? 'block' : 'none';
    updatePreview();
}

function updatePreview() {
    const name = document.getElementById('doc_name')?.value.trim();
    const desc = document.getElementById('doc_description')?.value.trim();
    const stage = document.querySelector('input[name="stage"]:checked')?.value || 'wisuda';
    const type = document.querySelector('input[name="submission_type"]:checked')?.value || 'upload_only';
    const cond = document.getElementById('doc_condition_type')?.value || 'always';
    const isActive = document.getElementById('doc_is_active')?.checked;
    const reqSign = document.getElementById('reqSignCheck')?.checked && type !== 'hardcopy_only';
    const metaCount = document.querySelectorAll('#metaContainer .meta-row').length;

    document.getElementById('pvName').textContent = name || 'Nama Dokumen Persyaratan';
    document.getElementById('pvDesc').textContent = desc || 'Panduan singkat yang membantu mahasiswa memahami syarat berkas akan tampil di sini.';

    const stEl = document.getElementById('pvStageBadge');
    stEl.className = 'px-2 py-0.5 rounded-md text-[10px] font-bold border';
    if (stage === 'ijazah') {
        stEl.textContent = 'Tahap Ijazah';
        stEl.classList.add('bg-sky-50', 'text-sky-700', 'border-sky-200/80');
    } else if (stage === 'both') {
        stEl.textContent = 'Auto-Reuse (Wisuda & Ijazah)';
        stEl.classList.add('bg-emerald-50', 'text-emerald-700', 'border-emerald-200/80');
    } else {
        stEl.textContent = 'Tahap Wisuda';
        stEl.classList.add('bg-orange-50', 'text-[#FF4D00]', 'border-orange-200/80');
    }

    const typeLabels = { upload_only: 'Upload File', hardcopy_only: 'Hardcopy Saja', upload_and_hardcopy: 'Upload + Hardcopy (2 Verif)' };
    document.getElementById('pvTypeBadge').textContent = typeLabels[type] || 'Upload File';

    const condLabels = { always: 'Wajib', rpl_only: 'Khusus RPL / Pindahan', optional: 'Opsional' };
    document.getElementById('pvCondBadge').textContent = condLabels[cond] || 'Wajib';

    const statusBadge = document.getElementById('pvStatusBadge');
    statusBadge.textContent = isActive ? 'Aktif' : 'Nonaktif';
    statusBadge.className = isActive
        ? 'px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700'
        : 'px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-500';

    document.getElementById('pvSignBadge').classList.toggle('hidden', !reqSign);
    const metaEl = document.getElementById('pvMetaBadge');
    metaEl.classList.toggle('hidden', metaCount === 0);
    if (metaCount > 0) metaEl.textContent = `+${metaCount} Kolom Metadata`;
}

document.addEventListener('DOMContentLoaded', () => {
    toggleUploadOptions();
    toggleSignatoryBox();
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('#doc_condition_type').select2({ minimumResultsForSearch: Infinity, width: '100%' })
            .on('change', updatePreview);
        $('#doc_default_signatory_id').select2({ placeholder: '-- Pilih saat membuka Studio TTD --', allowClear: true, width: '100%' });
    }
    updatePreview();
});
</script>
@endsection

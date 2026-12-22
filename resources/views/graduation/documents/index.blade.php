@extends('layouts.app')

@section('title', 'Master Jenis Dokumen')

@push('styles')
    <style>
        .mac-card {
            background: #ffffff;
            border-radius: 1.5rem;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.03), 0 2px 6px -1px rgba(0, 0, 0, 0.02);
        }
        .doc-input {
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            border-radius: 0.75rem;
            padding: 0.5rem 0.85rem;
            font-size: 0.75rem;
            color: #0f172a;
            outline: none;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }
        .doc-input:hover {
            background-color: #ffffff;
        }
        .doc-input:focus {
            background-color: #ffffff;
            border-color: #FF4D00;
            box-shadow: 0 0 0 3px rgba(255, 77, 0, 0.12);
        }
        .doc-search {
            padding-left: 2.25rem !important;
        }
        .doc-drag-item {
            transition: background-color 0.15s ease, box-shadow 0.15s ease, opacity 0.15s ease, transform 0.15s ease;
        }
        .doc-drag-item.is-dragging {
            opacity: 0.4;
            background-color: #fff7ed;
        }
        .doc-drag-item.drag-over-top {
            box-shadow: inset 0 2px 0 0 {{ $stage === 'ijazah' ? '#0284c7' : '#FF4D00' }};
        }
        .doc-drag-item.drag-over-bottom {
            box-shadow: inset 0 -2px 0 0 {{ $stage === 'ijazah' ? '#0284c7' : '#FF4D00' }};
        }
    </style>
@endpush

@section('content')
@php
    $isIjazah = $stage === 'ijazah';
    $canDrag = !request()->filled('search') && $documents->count() > 1;
@endphp

<div class="space-y-5 pb-12">
    {{-- ── Page Header (Apple macOS Toolbar Style — konsisten seluruh modul Wisuda & Ijazah) ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-gray-200/80">
        <div class="flex items-center gap-3.5 min-w-0">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br {{ $isIjazah ? 'from-sky-500 to-blue-600' : 'from-[#FF4D00] to-amber-500' }} flex items-center justify-center text-white shadow-xs flex-shrink-0">
                <i data-lucide="file-check-2" class="w-5 h-5"></i>
            </div>
            <div class="min-w-0">
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight truncate">Master Jenis Dokumen</h1>
                <p class="text-xs sm:text-sm text-gray-500">
                    Susun persyaratan &amp; urutan tampil dokumen per tahap untuk Portal Mahasiswa dan Verifikasi Admin
                </p>
            </div>
        </div>

        <a href="{{ route('graduation.documents.create', ['stage' => $stage]) }}"
            class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold text-white bg-gradient-to-r {{ $isIjazah ? 'from-sky-600 to-blue-600 hover:from-sky-700 hover:to-blue-700' : 'from-[#FF4D00] to-amber-500 hover:from-[#e04400] hover:to-[#d97706]' }} rounded-full shadow-xs hover:shadow-md transition-all active:scale-[0.98] whitespace-nowrap self-start sm:self-auto">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Jenis Dokumen</span>
        </a>
    </div>

    {{-- ── Unified Main Card: 2-Tab Stage Switcher + Search + Draggable List ── --}}
    <div class="mac-card overflow-hidden">
        {{-- Top Bar: 2 Tab (Wisuda & Ijazah) + Search --}}
        <div class="px-5 py-4 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            {{-- 2 Tab Utama: Pemberkasan Wisuda & Pengambilan Ijazah --}}
            <div class="inline-flex items-center p-1 rounded-full bg-gray-100/90 border border-gray-200/80 self-start">
                <a href="{{ route('graduation.documents.index', array_filter(['stage' => 'wisuda', 'search' => request('search')])) }}"
                    class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold transition-all {{ !$isIjazah ? 'bg-[#FF4D00] text-white shadow-xs' : 'text-gray-600 hover:text-gray-900' }}">
                    <i data-lucide="graduation-cap" class="w-3.5 h-3.5"></i>
                    <span>Pemberkasan Wisuda</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold leading-none {{ !$isIjazah ? 'bg-white/20 text-white' : 'bg-gray-200 text-gray-600' }}">
                        {{ $counts['wisuda'] }}
                    </span>
                </a>
                <a href="{{ route('graduation.documents.index', array_filter(['stage' => 'ijazah', 'search' => request('search')])) }}"
                    class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold transition-all {{ $isIjazah ? 'bg-sky-600 text-white shadow-xs' : 'text-gray-600 hover:text-gray-900' }}">
                    <i data-lucide="award" class="w-3.5 h-3.5"></i>
                    <span>Pengambilan Ijazah</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold leading-none {{ $isIjazah ? 'bg-white/20 text-white' : 'bg-gray-200 text-gray-600' }}">
                        {{ $counts['ijazah'] }}
                    </span>
                </a>
            </div>

            {{-- Search --}}
            <form method="GET" action="{{ route('graduation.documents.index') }}" class="flex items-center gap-2 w-full lg:w-auto">
                <input type="hidden" name="stage" value="{{ $stage }}">
                <div class="relative flex-1 lg:w-64">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama atau kode dokumen..."
                        class="doc-input doc-search w-full h-9">
                </div>
                <button type="submit"
                    class="inline-flex items-center gap-1 px-3.5 h-9 rounded-xl bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold transition-colors cursor-pointer">
                    <span>Cari</span>
                </button>
                @if(request()->filled('search'))
                    <a href="{{ route('graduation.documents.index', ['stage' => $stage]) }}"
                        class="inline-flex items-center justify-center px-2.5 h-9 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-bold"
                        title="Reset pencarian">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </form>
        </div>

        {{-- Info Strip: Drag & Drop Reorder Hint + Live Save Status --}}
        <div class="px-5 py-2.5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-2 text-[11px] {{ $isIjazah ? 'bg-sky-50/50 text-sky-800' : 'bg-orange-50/50 text-orange-800' }}">
            <div class="flex items-center gap-2 font-medium">
                <i data-lucide="grip-vertical" class="w-3.5 h-3.5 {{ $isIjazah ? 'text-sky-600' : 'text-[#FF4D00]' }}"></i>
                @if($canDrag)
                    <span>
                        <strong>Geser (drag &amp; drop)</strong> baris dokumen untuk mengatur urutan <strong>1 – {{ $documents->count() }}</strong>. Perubahan otomatis berlaku di <strong>Portal Mahasiswa</strong> &amp; halaman Verifikasi.
                    </span>
                @elseif(request()->filled('search'))
                    <span>Hapus pencarian terlebih dahulu untuk menggeser urutan dokumen.</span>
                @else
                    <span>Daftar dokumen syarat {{ $isIjazah ? 'Pengambilan Ijazah' : 'Pemberkasan Wisuda' }}.</span>
                @endif
            </div>

            <span id="reorderStatus" class="hidden items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white border border-gray-200 text-gray-700 shadow-2xs"></span>
        </div>

        {{-- Draggable Document Rows --}}
        <div id="sortableDocList" class="divide-y divide-gray-100">
            @forelse($documents as $doc)
                <div class="doc-drag-item px-5 py-3.5 flex flex-col lg:flex-row lg:items-center justify-between gap-3 hover:bg-gray-50/70 {{ $doc->is_active ? '' : 'opacity-60 bg-gray-50/40' }}"
                    data-id="{{ $doc->id }}"
                    @if($canDrag) draggable="true" @endif>

                    {{-- Kiri: Drag Handle + Nomor Urut + Nama & Badge --}}
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        @if($canDrag)
                            <span class="drag-handle p-1 -ml-1 rounded-lg text-gray-300 hover:text-gray-600 hover:bg-gray-100 cursor-grab active:cursor-grabbing flex-shrink-0"
                                title="Tahan & geser untuk mengubah urutan">
                                <i data-lucide="grip-vertical" class="w-4 h-4"></i>
                            </span>
                        @endif

                        <span class="doc-order-badge w-8 h-8 rounded-xl font-extrabold text-xs flex items-center justify-center flex-shrink-0 border {{ $isIjazah ? 'bg-sky-50 text-sky-700 border-sky-200/80' : 'bg-orange-50 text-[#FF4D00] border-orange-200/80' }}">
                            {{ $loop->iteration }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-xs sm:text-sm font-bold text-gray-900">{{ $doc->name }}</h3>
                                @if(!$doc->is_active)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-200 text-gray-600">Nonaktif</span>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5 mt-1.5 text-[10px] font-semibold">
                                {{-- Auto-Reuse Indicator --}}
                                @if($doc->stage === 'both')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                        <i data-lucide="repeat" class="w-2.5 h-2.5"></i>
                                        Auto-Reuse (Wisuda &amp; Ijazah)
                                    </span>
                                @endif

                                {{-- Submission Type --}}
                                @if($doc->submission_type === 'upload_and_hardcopy')
                                    <span class="px-2 py-0.5 rounded-md bg-orange-50 text-orange-700 border border-orange-200/70">Upload + Hardcopy</span>
                                @elseif($doc->submission_type === 'hardcopy_only')
                                    <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 border border-amber-200/70">Hardcopy Saja</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-600">Upload File</span>
                                @endif

                                {{-- Condition --}}
                                @if($doc->condition_type === 'rpl_only')
                                    <span class="px-2 py-0.5 rounded-md bg-sky-50 text-sky-700">Khusus RPL/Pindahan</span>
                                @elseif($doc->condition_type === 'optional')
                                    <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-500">Opsional</span>
                                @endif

                                {{-- Metadata --}}
                                @if(!empty($doc->metadata_fields))
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700">
                                        +{{ count($doc->metadata_fields) }} Metadata
                                    </span>
                                @endif

                                {{-- Admin Signature --}}
                                @if($doc->requires_admin_signature)
                                    <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 border border-rose-200/70">
                                        Perlu TTD Admin
                                    </span>
                                @endif

                                {{-- Template --}}
                                @if($doc->template_path)
                                    <a href="{{ route('graduation.documents.template', $doc) }}"
                                        class="px-2 py-0.5 rounded-md bg-teal-50 text-teal-700 hover:bg-teal-100 inline-flex items-center gap-1">
                                        <i data-lucide="download" class="w-2.5 h-2.5"></i>
                                        Template
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Kanan: Aksi --}}
                    <div class="flex items-center gap-1.5 flex-shrink-0 pl-10 lg:pl-0">
                        <a href="{{ route('graduation.documents.edit', $doc) }}"
                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-[11px] font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 transition-colors">
                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                            <span>Edit</span>
                        </a>
                        <form method="POST" action="{{ route('graduation.documents.toggle', $doc) }}">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-[11px] font-semibold transition-colors cursor-pointer {{ $doc->is_active ? 'text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/70' : 'text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/70' }}">
                                <span>{{ $doc->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-14 px-6">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-gray-100 flex items-center justify-center text-gray-400 mb-3">
                        <i data-lucide="file-check-2" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900">Belum ada jenis dokumen pada tahap ini</h3>
                    <p class="mt-1 text-xs text-gray-500">Klik tombol di bawah untuk menambahkan persyaratan dokumen baru.</p>
                    <div class="mt-5">
                        <a href="{{ route('graduation.documents.create', ['stage' => $stage]) }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold text-white bg-gradient-to-r from-[#FF4D00] to-amber-500 rounded-xl shadow-xs hover:shadow-md transition-all">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>Tambah Jenis Dokumen</span>
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @if($documents->count() > 0)
            <div class="px-5 py-3 border-t border-gray-100 bg-gray-50/50 flex items-center justify-between text-xs text-gray-500">
                <span>
                    Total <strong class="text-gray-800">{{ $documents->count() }}</strong> dokumen pada tahap
                    <strong class="text-gray-800">{{ $isIjazah ? 'Pengambilan Ijazah' : 'Pemberkasan Wisuda' }}</strong>
                </span>
                @if($canDrag)
                    <span class="text-[11px] text-gray-400 hidden sm:inline">Urutan disimpan otomatis saat dilepas</span>
                @endif
            </div>
        @endif
    </div>
</div>


@if($canDrag)
<script>
(() => {
    const list = document.getElementById('sortableDocList');
    const statusEl = document.getElementById('reorderStatus');
    const reorderUrl = @json(route('graduation.documents.reorder'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const activeStage = @json($stage);

    if (!list) return;

    let draggedEl = null;
    let statusTimer = null;

    function showStatus(text, tone = 'neutral') {
        if (!statusEl) return;
        clearTimeout(statusTimer);
        statusEl.textContent = text;
        statusEl.classList.remove('hidden', 'text-gray-700', 'text-emerald-700', 'border-emerald-200', 'bg-emerald-50', 'text-rose-700', 'border-rose-200', 'bg-rose-50');
        statusEl.classList.add('inline-flex');
        if (tone === 'success') {
            statusEl.classList.add('text-emerald-700', 'border-emerald-200', 'bg-emerald-50');
            statusTimer = setTimeout(() => {
                statusEl.classList.remove('inline-flex');
                statusEl.classList.add('hidden');
            }, 2600);
        } else if (tone === 'error') {
            statusEl.classList.add('text-rose-700', 'border-rose-200', 'bg-rose-50');
        } else {
            statusEl.classList.add('text-gray-700');
        }
    }

    function renumberRows() {
        list.querySelectorAll('.doc-drag-item').forEach((row, idx) => {
            const badge = row.querySelector('.doc-order-badge');
            if (badge) badge.textContent = String(idx + 1);
        });
    }

    function clearDropIndicators() {
        list.querySelectorAll('.doc-drag-item').forEach(el => {
            el.classList.remove('drag-over-top', 'drag-over-bottom');
        });
    }

    async function saveOrder() {
        const order = Array.from(list.querySelectorAll('.doc-drag-item')).map(el => Number(el.dataset.id));
        showStatus('Menyimpan urutan...');

        try {
            const res = await fetch(reorderUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ stage: activeStage, order }),
            });
            const data = await res.json();
            if (!res.ok || !data.ok) {
                throw new Error(data.message || 'Gagal menyimpan urutan.');
            }
            showStatus('✓ Urutan tersimpan', 'success');
        } catch (err) {
            showStatus('Gagal menyimpan urutan — muat ulang halaman', 'error');
        }
    }

    list.addEventListener('dragstart', (e) => {
        const row = e.target.closest('.doc-drag-item');
        if (!row) return;
        draggedEl = row;
        row.classList.add('is-dragging');
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', row.dataset.id);
    });

    list.addEventListener('dragover', (e) => {
        e.preventDefault();
        if (!draggedEl) return;
        const target = e.target.closest('.doc-drag-item');
        if (!target || target === draggedEl) return;

        clearDropIndicators();
        const rect = target.getBoundingClientRect();
        const after = (e.clientY - rect.top) > (rect.height / 2);
        target.classList.add(after ? 'drag-over-bottom' : 'drag-over-top');
    });

    list.addEventListener('dragleave', (e) => {
        const target = e.target.closest('.doc-drag-item');
        if (target) {
            target.classList.remove('drag-over-top', 'drag-over-bottom');
        }
    });

    list.addEventListener('drop', (e) => {
        e.preventDefault();
        if (!draggedEl) return;
        const target = e.target.closest('.doc-drag-item');
        clearDropIndicators();

        if (target && target !== draggedEl) {
            const rect = target.getBoundingClientRect();
            const after = (e.clientY - rect.top) > (rect.height / 2);
            if (after) {
                target.after(draggedEl);
            } else {
                target.before(draggedEl);
            }
            renumberRows();
            saveOrder();
        }
    });

    list.addEventListener('dragend', () => {
        if (draggedEl) {
            draggedEl.classList.remove('is-dragging');
            draggedEl = null;
        }
        clearDropIndicators();
    });
})();
</script>
@endif
@endsection

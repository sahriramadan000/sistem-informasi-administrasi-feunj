@extends('layouts.app')

@section('title', 'Periksa Berkas — ' . $student->name)

@push('styles')
    <style>
        .mac-card {
            background: #ffffff;
            border-radius: 1.25rem;
            border: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 2px 12px -2px rgba(0, 0, 0, 0.03);
        }
        .modal-textarea {
            border: 1px solid #fecdd3;
            background-color: #ffffff;
            border-radius: 0.75rem;
            padding: 0.65rem 0.85rem;
            font-size: 0.8rem;
            color: #0f172a;
            outline: none;
            width: 100%;
            resize: vertical;
        }
        .modal-textarea:focus {
            border-color: #e11d48;
            box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.12);
        }
        /* Filter pill button dengan warna semantik & state active/hover konsisten */
        .doc-filter-btn {
            transition: all 0.15s ease;
        }
        .doc-filter-btn[data-tone="all"] {
            background-color: #ffffff;
            color: {{ $stage === 'ijazah' ? '#0369a1' : '#c2410c' }};
            border: 1px solid {{ $stage === 'ijazah' ? '#bae6fd' : '#fed7aa' }};
        }
        .doc-filter-btn[data-tone="all"]:hover {
            background-color: {{ $stage === 'ijazah' ? '#f0f9ff' : '#fff7ed' }};
            border-color: {{ $stage === 'ijazah' ? '#7dd3fc' : '#fdba74' }};
        }
        .doc-filter-btn[data-tone="all"].is-active,
        .doc-filter-btn[data-tone="all"].is-active:hover {
            background-color: {{ $stage === 'ijazah' ? '#0284c7' : '#FF4D00' }};
            color: #ffffff;
            border-color: {{ $stage === 'ijazah' ? '#0284c7' : '#FF4D00' }};
            box-shadow: 0 2px 8px -2px {{ $stage === 'ijazah' ? 'rgba(2, 132, 199, 0.38)' : 'rgba(255, 77, 0, 0.38)' }};
        }

        .doc-filter-btn[data-tone="review"] {
            background-color: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .doc-filter-btn[data-tone="review"]:hover {
            background-color: #fef3c7;
        }
        .doc-filter-btn[data-tone="review"].is-active,
        .doc-filter-btn[data-tone="review"].is-active:hover {
            background-color: #d97706;
            color: #ffffff;
            border-color: #d97706;
            box-shadow: 0 2px 8px -2px rgba(217, 119, 6, 0.35);
        }

        .doc-filter-btn[data-tone="incomplete"] {
            background-color: #f8fafc;
            color: #475569;
            border: 1px solid #cbd5e1;
        }
        .doc-filter-btn[data-tone="incomplete"]:hover {
            background-color: #f1f5f9;
        }
        .doc-filter-btn[data-tone="incomplete"].is-active,
        .doc-filter-btn[data-tone="incomplete"].is-active:hover {
            background-color: #475569;
            color: #ffffff;
            border-color: #475569;
            box-shadow: 0 2px 8px -2px rgba(71, 85, 105, 0.3);
        }

        .doc-filter-btn[data-tone="approved"] {
            background-color: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }
        .doc-filter-btn[data-tone="approved"]:hover {
            background-color: #d1fae5;
        }
        .doc-filter-btn[data-tone="approved"].is-active,
        .doc-filter-btn[data-tone="approved"].is-active:hover {
            background-color: #059669;
            color: #ffffff;
            border-color: #059669;
            box-shadow: 0 2px 8px -2px rgba(5, 150, 105, 0.35);
        }
    </style>
@endpush

@section('content')
@php
    $isIjazah = $stage === 'ijazah';
    $isLocked = $isIjazah ? $student->isIjazahLocked() : $student->isWisudaLocked();

    $totalDocs = $documents->count();
    $approvedDocs = 0;
    $needsReviewDocs = 0;
    $revisionDocs = 0;
    foreach ($documents as $d) {
        $s = $submissions->get($d->id);
        if ($s && $s->isFullyApproved($d)) {
            $approvedDocs++;
        } elseif ($s && ($s->softcopy_status === 'revision_needed' || $s->hardcopy_status === 'revision_needed')) {
            $revisionDocs++;
        } elseif ($s && in_array($s->softcopy_status, ['pending_review', 'resubmitted'], true)) {
            $needsReviewDocs++;
        }
    }
    $progressPct = $totalDocs > 0 ? (int) round(($approvedDocs / $totalDocs) * 100) : 0;
    $reviewPct = $totalDocs > 0 ? round(($needsReviewDocs / $totalDocs) * 100, 1) : 0;
    $revisionPct = $totalDocs > 0 ? round(($revisionDocs / $totalDocs) * 100, 1) : 0;
    $remainingDocs = max(0, $totalDocs - $approvedDocs - $needsReviewDocs - $revisionDocs);

    $initials = collect(explode(' ', trim($student->name)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');

    $softcopyLabels = [
        'not_uploaded' => ['Belum Diunggah', 'bg-gray-100 text-gray-500'],
        'pending_review' => ['Menunggu Review', 'bg-orange-50 text-orange-700 border border-orange-200/80'],
        'resubmitted' => ['Review Ulang', 'bg-sky-50 text-sky-700 border border-sky-200/80'],
        'revision_needed' => ['Perlu Revisi', 'bg-rose-50 text-rose-700 border border-rose-200/80'],
        'approved' => ['Disetujui', 'bg-emerald-50 text-emerald-700 border border-emerald-200/80'],
    ];
@endphp

<div class="space-y-4 pb-12">
    {{-- ── Baris Navigasi Atas (Modern Pill Back + Segmented Stage Switcher) ── --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('graduation.verifications.index', ['stage' => $stage]) }}"
            class="group inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-gray-200/90 shadow-2xs text-xs font-bold text-gray-700 hover:text-[#FF4D00] hover:border-orange-200 hover:bg-orange-50/40 transition-all">
            <span class="w-5 h-5 rounded-lg bg-gray-100 group-hover:bg-orange-100 text-gray-500 group-hover:text-[#FF4D00] flex items-center justify-center transition-colors">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            </span>
            <span>Kembali ke Antrean {{ $isIjazah ? 'Ijazah' : 'Wisuda' }}</span>
        </a>

        <div class="inline-flex items-center p-1 rounded-xl bg-white border border-gray-200/90 shadow-2xs">
            <a href="{{ route('graduation.verifications.show', ['student' => $student, 'stage' => 'wisuda']) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all {{ !$isIjazah ? 'bg-[#FF4D00] text-white shadow-xs' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                <i data-lucide="graduation-cap" class="w-3.5 h-3.5"></i>
                <span>Tahap Wisuda</span>
            </a>
            <a href="{{ route('graduation.verifications.show', ['student' => $student, 'stage' => 'ijazah']) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all {{ $isIjazah ? 'bg-sky-600 text-white shadow-xs' : 'text-gray-500 hover:text-gray-900 hover:bg-gray-50' }}">
                <i data-lucide="award" class="w-3.5 h-3.5"></i>
                <span>Tahap Ijazah</span>
            </a>
        </div>
    </div>

    {{-- ── Student Hero Card (Deep FEB Orange / Deep Sky dengan SVG Wave Backdrop + Footer Progress) ── --}}
    <div class="relative overflow-hidden rounded-3xl shadow-md {{ $isIjazah ? 'bg-gradient-to-br from-[#0369A1] via-[#075985] to-[#0C4A6E]' : 'bg-gradient-to-br from-[#D93800] via-[#C23200] to-[#9A2500]' }}">
        {{-- Layered Organic Wave SVG Backdrop --}}
        <svg class="pointer-events-none absolute inset-0 w-full h-full opacity-20" viewBox="0 0 1200 260" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0,150 C220,230 420,60 680,145 C920,220 1080,95 1200,130 L1200,260 L0,260 Z" fill="#ffffff" fill-opacity="0.35"/>
            <path d="M0,195 C260,120 520,245 810,165 C980,118 1110,175 1200,155 L1200,260 L0,260 Z" fill="#ffffff" fill-opacity="0.22"/>
            <path d="M0,70 C300,140 580,10 920,90 C1060,122 1140,65 1200,50 L1200,0 L0,0 Z" fill="#000000" fill-opacity="0.12"/>
        </svg>

        {{-- Body Card --}}
        <div class="relative z-10 p-5 sm:p-6 text-white space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                {{-- Kiri: Identitas Mahasiswa (Font 100% Konsisten) --}}
                <div class="flex items-center gap-4 min-w-0">
                    <div class="w-13 h-13 rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 text-white font-extrabold text-base flex items-center justify-center flex-shrink-0">
                        {{ $initials ?: 'M' }}
                    </div>
                    <div class="min-w-0 space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-xl font-extrabold text-white tracking-tight leading-tight">{{ $student->name }}</h1>
                            <span class="px-2.5 py-0.5 rounded-lg bg-white/15 border border-white/25 text-white text-xs font-bold">
                                {{ $student->nim }}
                            </span>
                            @if(!$student->is_active)
                                <span class="px-2 py-0.5 rounded-lg bg-black/25 text-white/90 text-[11px] font-bold">Akun Nonaktif</span>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-white/85">
                            <span class="inline-flex items-center gap-1.5 font-semibold text-white">
                                <i data-lucide="building-2" class="w-3.5 h-3.5 text-white/70"></i>
                                {{ $student->studyProgram?->full_label ?? $student->degree_level }}
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <i data-lucide="calendar-range" class="w-3.5 h-3.5 text-white/70"></i>
                                {{ $student->graduationPeriod?->name ?? '-' }}
                            </span>
                            @if($student->graduation_date)
                                <span class="inline-flex items-center gap-1.5">
                                    <i data-lucide="graduation-cap" class="w-3.5 h-3.5 text-white/70"></i>
                                    Lulus {{ $student->graduation_date->format('d M Y') }}
                                </span>
                            @endif
                            @if($student->phone)
                                <span class="inline-flex items-center gap-1.5">
                                    <i data-lucide="phone" class="w-3.5 h-3.5 text-white/70"></i>
                                    {{ $student->phone }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Kanan: Finalization / Pickup CTA --}}
                <div class="flex items-center flex-shrink-0">
                    @if(!$isIjazah && !$student->isWisudaLocked())
                        <form method="POST" action="{{ route('graduation.verifications.finalize-wisuda', $student) }}"
                            onsubmit="return confirm('Sahkan & kunci Pemberkasan Wisuda mahasiswa ini? Mahasiswa tidak dapat mengunggah ulang setelah dikunci.')">
                            @csrf
                            <button type="submit" {{ !$allMandatoryApproved ? 'disabled' : '' }}
                                class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold rounded-xl transition-all {{ $allMandatoryApproved ? 'bg-white text-emerald-700 hover:bg-emerald-50 shadow-sm cursor-pointer' : 'bg-white/15 text-white/65 border border-white/20 cursor-not-allowed' }}"
                                title="{{ $allMandatoryApproved ? 'Klik untuk finalisasi' : 'Setujui semua berkas wajib untuk mengaktifkan finalisasi' }}">
                                <i data-lucide="shield-check" class="w-4 h-4"></i>
                                <span>Finalisasi &amp; Kunci Wisuda</span>
                            </button>
                        </form>
                    @endif

                    @if($isIjazah && !$student->isIjazahLocked())
                        <form method="POST" action="{{ route('graduation.verifications.finalize-ijazah', $student) }}"
                            onsubmit="return confirm('Sahkan berkas Pengambilan Ijazah? Tanda Terima Digital (PDF) akan langsung tersedia di dashboard mahasiswa.')">
                            @csrf
                            <button type="submit" {{ !$allMandatoryApproved ? 'disabled' : '' }}
                                class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold rounded-xl transition-all {{ $allMandatoryApproved ? 'bg-white text-emerald-700 hover:bg-emerald-50 shadow-sm cursor-pointer' : 'bg-white/15 text-white/65 border border-white/20 cursor-not-allowed' }}"
                                title="{{ $allMandatoryApproved ? 'Klik untuk finalisasi' : 'Setujui semua berkas wajib untuk menerbitkan tanda terima' }}">
                                <i data-lucide="shield-check" class="w-4 h-4"></i>
                                <span>Finalisasi Berkas Ijazah</span>
                            </button>
                        </form>
                    @endif

                    @if($isIjazah && $student->ijazah_status === 'verified_done')
                        <form method="POST" action="{{ route('graduation.verifications.confirm-pickup', $student) }}"
                            onsubmit="return confirm('Konfirmasi ijazah fisik SUDAH DIAMBIL oleh mahasiswa? Akun mahasiswa akan otomatis DINONAKTIFKAN agar tidak bisa login kembali.')">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 text-xs font-bold bg-white text-sky-700 hover:bg-sky-50 rounded-xl shadow-sm cursor-pointer transition-all">
                                <i data-lucide="package-check" class="w-4 h-4"></i>
                                <span>Konfirmasi Ijazah Diambil</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Status Banner when Finalized / Picked Up --}}
            @if(!$isIjazah && $student->isWisudaLocked())
                <div class="px-4 py-2.5 rounded-xl bg-white/95 text-emerald-900 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-2">
                        <i data-lucide="lock" class="w-4 h-4 text-emerald-600 flex-shrink-0"></i>
                        <span><strong>Wisuda Selesai &amp; Terkunci</strong> &mdash; {{ $student->wisuda_finalized_at?->format('d M Y H:i') }} ({{ $student->wisudaFinalizer?->name ?? 'Admin' }})</span>
                    </div>
                    @if(auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('graduation.verifications.unlock', ['student' => $student, 'stage' => 'wisuda']) }}" onsubmit="return confirm('Buka kunci tahap Wisuda?')">
                            @csrf
                            <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold hover:bg-emerald-100 cursor-pointer">Buka Kunci</button>
                        </form>
                    @endif
                </div>
            @elseif($isIjazah && $student->ijazah_status === 'verified_done')
                <div class="px-4 py-2.5 rounded-xl bg-white/95 text-emerald-900 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-2">
                        <i data-lucide="ticket-check" class="w-4 h-4 text-emerald-600 flex-shrink-0"></i>
                        <span><strong>Siap Diambil</strong> &mdash; Kode Tanda Terima: <span class="font-bold bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">{{ $student->ijazah_receipt_code }}</span></span>
                    </div>
                    @if(auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('graduation.verifications.unlock', ['student' => $student, 'stage' => 'ijazah']) }}" onsubmit="return confirm('Buka kunci tahap Ijazah?')">
                            @csrf
                            <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold hover:bg-emerald-100 cursor-pointer">Buka Kunci</button>
                        </form>
                    @endif
                </div>
            @elseif($isIjazah && $student->ijazah_status === 'picked_up')
                <div class="px-4 py-2.5 rounded-xl bg-white/95 text-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-slate-600 flex-shrink-0"></i>
                        <span><strong>Ijazah Sudah Diambil</strong> ({{ $student->ijazah_picked_up_at?->format('d M Y H:i') }}, Petugas: {{ $student->ijazahHandoverBy?->name ?? 'Admin' }}). Akun mahasiswa nonaktif.</span>
                    </div>
                    @if(auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('graduation.verifications.unlock', ['student' => $student, 'stage' => 'ijazah']) }}" onsubmit="return confirm('Buka kembali akun & status ijazah?')">
                            @csrf
                            <button type="submit" class="px-3 py-1 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 font-bold hover:bg-slate-200 cursor-pointer">Buka Kembali</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        {{-- Footer Card: Progress Bar dengan Pembatas Halus (Bukan Kartu Terpisah) --}}
        <div class="relative z-10 px-5 sm:px-6 py-3 bg-black/15 border-t border-white/15 flex flex-col sm:flex-row sm:items-center gap-3">
            <span class="text-xs font-semibold text-white/85 whitespace-nowrap">Progres Verifikasi</span>
            <div class="flex-1 h-2 rounded-full bg-white/20 overflow-hidden">
                <div class="h-full rounded-full bg-white transition-all duration-300" style="width: {{ $progressPct }}%"></div>
            </div>
            <span class="text-xs font-bold text-white whitespace-nowrap">
                {{ $approvedDocs }}/{{ $totalDocs }} selesai <span class="text-white/75 font-medium">({{ $progressPct }}%)</span>
            </span>
        </div>
    </div>

    {{-- ── Compact Checklist Container (Filter Bar Berwarna Harmonis + List dalam 1 Kartu) ── --}}
    <div class="mac-card overflow-hidden">
        {{-- Filter Strip (Card Header Berwarna Lembut Mengikuti Tahap) --}}
        <div class="px-5 py-3.5 border-b flex flex-wrap items-center justify-between gap-2.5 {{ $isIjazah ? 'bg-gradient-to-r from-sky-50 via-blue-50/60 to-sky-50/80 border-sky-100' : 'bg-gradient-to-r from-orange-50 via-amber-50/60 to-orange-50/80 border-orange-100' }}">
            <div class="flex flex-wrap items-center gap-2" id="docFilterBar">
                <button type="button" data-tone="all" onclick="filterDocs('all', this)"
                    class="doc-filter-btn is-active px-3.5 py-1.5 rounded-xl text-xs font-bold cursor-pointer">
                    Semua ({{ $totalDocs }})
                </button>
                <button type="button" data-tone="review" onclick="filterDocs('review', this)"
                    class="doc-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold cursor-pointer">
                    Perlu Periksa ({{ $needsReviewDocs }})
                </button>
                <button type="button" data-tone="incomplete" onclick="filterDocs('incomplete', this)"
                    class="doc-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold cursor-pointer">
                    Belum Selesai ({{ $totalDocs - $approvedDocs }})
                </button>
                <button type="button" data-tone="approved" onclick="filterDocs('approved', this)"
                    class="doc-filter-btn px-3.5 py-1.5 rounded-xl text-xs font-bold cursor-pointer">
                    Disetujui ({{ $approvedDocs }})
                </button>
            </div>
            <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/90 border {{ $isIjazah ? 'border-sky-200/70 text-sky-900' : 'border-orange-200/70 text-orange-900' }} text-[11px] font-medium shadow-2xs">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 {{ $isIjazah ? 'text-sky-600' : 'text-[#EA580C]' }}"></i>
                <span>Klik <strong>Periksa</strong> untuk preview &amp; verifikasi cepat dalam popup</span>
            </span>
        </div>

        {{-- Compact Document Rows --}}
        <div class="divide-y divide-gray-100" id="docList">
            @foreach($documents as $doc)
                @php
                    $sub = $submissions->get($doc->id);
                    $fullyOk = $sub && $sub->isFullyApproved($doc);
                    $softStatus = $sub?->softcopy_status ?? 'not_uploaded';
                    $hardStatus = $sub?->hardcopy_status ?? 'not_submitted';
                    $hasFile = $sub && ($sub->local_temp_path || $sub->gdrive_web_view_link);
                    $isSoftApproved = $softStatus === 'approved';
                    $isHardApproved = $hardStatus === 'approved';
                    $isReviewItem = in_array($softStatus, ['pending_review', 'resubmitted'], true);
                    $isRevisionItem = $softStatus === 'revision_needed' || $hardStatus === 'revision_needed';

                    $metaFields = is_array($doc->metadata_fields) ? $doc->metadata_fields : [];
                    $savedMeta = is_array($sub?->metadata) ? $sub->metadata : [];
                    $metaList = [];
                    foreach ($metaFields as $mf) {
                        $val = $savedMeta[$mf['key']] ?? null;
                        if ($val) {
                            $metaList[] = [
                                'label' => $mf['label'],
                                'value' => $val,
                                'is_url' => ($mf['type'] ?? '') === 'url',
                            ];
                        }
                    }

                    // URL untuk embed preview di dalam popup (lokal inline atau GDrive /preview)
                    $embedUrl = null;
                    $openUrl = null;
                    $isImage = false;
                    if ($hasFile) {
                        $openUrl = route('graduation.submissions.preview', $sub);
                        $isImage = str_starts_with((string) ($sub->mime_type ?? ''), 'image/');
                        if ($sub->gdrive_file_id && $sub->sync_status === \App\Models\StudentSubmission::SYNC_SYNCED) {
                            $embedUrl = "https://drive.google.com/file/d/{$sub->gdrive_file_id}/preview";
                            $isImage = false; // GDrive preview uses iframe cleanly
                        } else {
                            $embedUrl = $openUrl;
                        }
                    }

                    $softBadge = $softcopyLabels[$softStatus] ?? ['Belum Diunggah', 'bg-gray-100 text-gray-500'];
                    $docLocked = $isLocked
                        || ($doc->stage === \App\Models\RequirementDocument::STAGE_WISUDA && $student->isWisudaLocked())
                        || ($doc->stage === \App\Models\RequirementDocument::STAGE_IJAZAH && $student->isIjazahLocked())
                        || ($doc->stage === \App\Models\RequirementDocument::STAGE_BOTH && ($student->isWisudaLocked() || $student->isIjazahLocked()));

                    $modalPayload = $hasFile ? [
                        'doc_name' => $doc->name,
                        'filename' => $sub->original_filename ?: 'Berkas Mahasiswa',
                        'embed_url' => $embedUrl,
                        'open_url' => $openUrl,
                        'is_image' => $isImage,
                        'soft_status' => $softStatus,
                        'soft_label' => $softBadge[0],
                        'soft_note' => $sub->softcopy_note,
                        'is_approved' => $isSoftApproved,
                        'is_locked' => $docLocked,
                        'can_unverify' => $isSoftApproved && !$docLocked,
                        'verified_by' => $sub->softcopyVerifier?->name,
                        'verified_at' => $sub->softcopy_verified_at?->format('d M Y H:i'),
                        'verify_url' => route('graduation.submissions.verify-softcopy', $sub),
                        'unverify_url' => route('graduation.submissions.unverify-softcopy', $sub),
                        'needs_sign' => $doc->requires_admin_signature && !$docLocked,
                        'is_signed' => (bool) $sub->is_signed,
                        'studio_url' => route('graduation.studio.show', $sub),
                        'metadata' => $metaList,
                    ] : null;

                    $hardPayload = ($doc->requiresHardcopy() && !$isHardApproved && !$docLocked) ? [
                        'doc_name' => $doc->name,
                        'action_url' => route('graduation.submissions.verify-hardcopy', ['student' => $student, 'document' => $doc]),
                        'current_note' => $sub?->hardcopy_note ?? '',
                    ] : null;

                    $hardUnverifyPayload = ($doc->requiresHardcopy() && $isHardApproved && !$docLocked) ? [
                        'doc_name' => $doc->name,
                        'action_url' => route('graduation.submissions.unverify-hardcopy', ['student' => $student, 'document' => $doc]),
                    ] : null;
                @endphp

                <div class="doc-item px-5 py-3.5 flex flex-col md:flex-row md:items-center justify-between gap-3 transition-colors {{ $fullyOk ? 'bg-emerald-50/25' : 'hover:bg-gray-50/70' }}"
                    data-approved="{{ $fullyOk ? '1' : '0' }}"
                    data-review="{{ $isReviewItem ? '1' : '0' }}">

                    {{-- Kiri: Indikator Status + Nama Dokumen + Info Ringkas --}}
                    <div class="flex items-center gap-3 min-w-0 flex-1">
                        @if($fullyOk)
                            <span class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0 shadow-2xs" title="Disetujui Final">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </span>
                        @elseif($isRevisionItem)
                            <span class="w-7 h-7 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 font-extrabold text-xs" title="Perlu Revisi">
                                !
                            </span>
                        @elseif($isReviewItem)
                            <span class="w-7 h-7 rounded-full bg-orange-100 text-[#FF4D00] flex items-center justify-center flex-shrink-0 font-extrabold text-xs" title="Menunggu Review">
                                {{ $loop->iteration }}
                            </span>
                        @else
                            <span class="w-7 h-7 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center flex-shrink-0 font-bold text-xs">
                                {{ $loop->iteration }}
                            </span>
                        @endif

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 leading-snug">
                                <span class="text-xs sm:text-[13px] font-bold leading-snug {{ $fullyOk ? 'text-gray-900' : 'text-gray-800' }}">{{ $doc->name }}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold leading-none bg-gray-100 text-gray-500">{{ $doc->submission_type_label }}</span>
                                @if($doc->requires_admin_signature)
                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $sub?->is_signed ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">
                                        {{ $sub?->is_signed ? '✓ TTD Admin' : 'Perlu TTD' }}
                                    </span>
                                @endif
                            </div>

                            {{-- Inline Metadata (mis. Link Jurnal) & Catatan Revisi --}}
                            @if(!empty($metaList))
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1 text-[11px] text-gray-500">
                                    @foreach($metaList as $m)
                                        <span>
                                            <span class="text-gray-400">{{ $m['label'] }}:</span>
                                            @if($m['is_url'])
                                                <a href="{{ $m['value'] }}" target="_blank" rel="noopener" class="font-semibold text-sky-600 hover:underline">{{ \Illuminate\Support\Str::limit($m['value'], 45) }}</a>
                                            @else
                                                <strong class="text-gray-700">{{ $m['value'] }}</strong>
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            @if($sub?->softcopy_note && !$isSoftApproved)
                                <p class="text-[11px] text-rose-600 mt-1"><strong>Revisi:</strong> {{ $sub->softcopy_note }}</p>
                            @endif
                            @if($sub?->hardcopy_note && !$isHardApproved)
                                <p class="text-[11px] text-rose-600 mt-1"><strong>Catatan Fisik:</strong> {{ $sub->hardcopy_note }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- Kanan: Status Final / Tombol Aksi Ringkas --}}
                    <div class="flex flex-wrap items-center justify-end gap-2 flex-shrink-0 pl-10 md:pl-0">
                        {{-- 1. Status & Aksi Softcopy --}}
                        @if($doc->requiresUpload())
                            @if($isSoftApproved)
                                {{-- Disetujui: tampilkan penanda jelas + tombol Lihat (di dalamnya bisa Buka Verifikasi selama belum finalisasi tahap) --}}
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                    <span>{{ $docLocked ? 'Disetujui Final' : 'Disetujui' }}</span>
                                </span>
                                @if($modalPayload)
                                    <button type="button" onclick='openReviewModal(@json($modalPayload))'
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-semibold text-gray-500 hover:text-gray-900 hover:bg-gray-100 transition-colors cursor-pointer"
                                        title="{{ $docLocked ? 'Lihat berkas (terkunci final)' : 'Lihat berkas atau buka verifikasi ulang' }}">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        <span>Lihat</span>
                                    </button>
                                @endif
                            @elseif($hasFile)
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold {{ $softBadge[1] }}">{{ $softBadge[0] }}</span>
                                <button type="button" onclick='openReviewModal(@json($modalPayload))'
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold text-white bg-gray-900 hover:bg-[#FF4D00] transition-colors shadow-2xs cursor-pointer">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>Periksa</span>
                                </button>
                            @else
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-gray-100 text-gray-400">Belum Diunggah</span>
                            @endif

                            {{-- Studio TTD jika perlu & belum dikunci --}}
                            @if($hasFile && $doc->requires_admin_signature && !$isLocked && !$sub->is_signed)
                                <a href="{{ route('graduation.studio.show', $sub) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-200 transition-colors">
                                    <i data-lucide="pen-tool" class="w-3.5 h-3.5"></i>
                                    <span>TTD</span>
                                </a>
                            @endif

                            {{-- Retry GDrive hanya jika gagal --}}
                            @if($hasFile && $sub->sync_status === 'failed' && $sub->local_temp_path)
                                <form method="POST" action="{{ route('graduation.submissions.sync-drive', $sub) }}">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 cursor-pointer" title="{{ $sub->sync_error }}">
                                        Sync Ulang
                                    </button>
                                </form>
                            @endif
                        @endif

                        {{-- 2. Status & Aksi Hardcopy --}}
                        @if($doc->requiresHardcopy())
                            @if($isHardApproved)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                    <span>Fisik Diterima</span>
                                </span>
                                @if($hardUnverifyPayload)
                                    <button type="button" onclick='openHardcopyUnverifyModal(@json($hardUnverifyPayload))'
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-semibold text-amber-700 hover:text-amber-900 hover:bg-amber-50 border border-transparent hover:border-amber-200 transition-colors cursor-pointer"
                                        title="Batalkan verifikasi fisik untuk menilai ulang">
                                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                        <span>Buka Ulang</span>
                                    </button>
                                @endif
                            @elseif(!$docLocked && $hardPayload)
                                <button type="button" onclick='openHardcopyModal(@json($hardPayload))'
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-amber-900 bg-amber-50 hover:bg-amber-100 border border-amber-200/90 transition-colors cursor-pointer">
                                    <i data-lucide="file-check" class="w-3.5 h-3.5"></i>
                                    <span>Verif Fisik</span>
                                </button>
                            @else
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-amber-50 text-amber-700">Fisik Belum Diterima</span>
                            @endif
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
{{-- MODAL 1: SPLIT-SCREEN PREVIEW & VERIFIKASI BERKAS SOFTCOPY (POPUP UTAMA)   --}}
{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
<div id="reviewModal" class="fixed inset-0 z-[9990] hidden items-center justify-center p-3 sm:p-5 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-6xl h-[88vh] flex flex-col overflow-hidden border border-gray-200/80">
        {{-- Modal Top Bar --}}
        <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between gap-3 bg-white flex-shrink-0">
            <div class="min-w-0 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-orange-50 text-[#FF4D00] flex items-center justify-center flex-shrink-0">
                    <i data-lucide="file-search" class="w-4 h-4"></i>
                </div>
                <div class="min-w-0">
                    <h2 id="rmDocName" class="text-sm font-extrabold text-gray-900 truncate">Preview Berkas</h2>
                    <p id="rmSubInfo" class="text-[11px] text-gray-500 truncate">{{ $student->name }} ({{ $student->nim }})</p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <a id="rmOpenTab" href="#" target="_blank" rel="noopener"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold text-gray-600 hover:text-gray-900 bg-gray-100 hover:bg-gray-200 transition-colors">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    <span class="hidden sm:inline">Tab Baru</span>
                </a>
                <button type="button" onclick="closeReviewModal()"
                    class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center transition-colors cursor-pointer" title="Tutup (ESC)">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        {{-- Split Body: Left Preview (68%) + Right Decision Panel (32%) --}}
        <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 min-h-0">
            {{-- Left: Document Canvas --}}
            <div class="lg:col-span-8 bg-slate-100 relative flex items-center justify-center overflow-auto min-h-[45vh] lg:min-h-0">
                <div id="rmLoader" class="absolute inset-0 flex flex-col items-center justify-center gap-2 text-slate-400 pointer-events-none">
                    <span class="text-xs font-semibold">Memuat pratinjau berkas...</span>
                </div>
                <iframe id="rmIframe" src="about:blank" class="w-full h-full border-0 hidden relative z-10 bg-white"></iframe>
                <img id="rmImage" src="" alt="Preview Berkas" class="max-w-full max-h-full object-contain p-4 hidden relative z-10 rounded-xl shadow-sm">
            </div>

            {{-- Right: Verification Decision Panel --}}
            <div class="lg:col-span-4 border-t lg:border-t-0 lg:border-l border-gray-100 bg-white p-5 flex flex-col justify-between overflow-y-auto gap-4">
                <div class="space-y-4">
                    {{-- Status Badge --}}
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Status Berkas</span>
                        <span id="rmStatusBadge" class="px-2.5 py-1 rounded-lg text-xs font-bold bg-gray-100 text-gray-700">-</span>
                    </div>

                    {{-- Dynamic Metadata Box (hidden if empty) --}}
                    <div id="rmMetaBox" class="hidden p-3.5 rounded-2xl bg-sky-50/70 border border-sky-100 space-y-2 text-xs">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-sky-700">Data Tambahan</p>
                        <div id="rmMetaList" class="space-y-1.5"></div>
                    </div>

                    {{-- Previous Revision Note (hidden if empty) --}}
                    <div id="rmPrevNoteBox" class="hidden p-3.5 rounded-2xl bg-rose-50/70 border border-rose-100 text-xs text-rose-800">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-rose-600 mb-1">Catatan Revisi Sebelumnya</p>
                        <p id="rmPrevNoteText"></p>
                    </div>

                    {{-- APPROVED STATE (with inline 2-step Un-verify when stage is not yet finalized) --}}
                    <div id="rmFinalState" class="hidden space-y-3">
                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 space-y-1.5">
                            <div class="flex items-center gap-2 text-emerald-800 font-extrabold text-sm">
                                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i>
                                <span id="rmApprovedHeading">Berkas Disetujui</span>
                            </div>
                            <p id="rmVerifiedMeta" class="text-xs text-emerald-700">Status berkas ini telah disetujui.</p>
                        </div>

                        {{-- Un-verify control (only visible while stage is NOT finalized/locked) --}}
                        <div id="rmUnverifyWrap" class="hidden space-y-2.5">
                            <button type="button" id="rmUnverifyBtn" onclick="showUnverifyConfirm()"
                                class="w-full py-2.5 px-4 rounded-2xl bg-white hover:bg-amber-50 text-amber-800 border border-amber-200/90 text-xs font-bold flex items-center justify-center gap-2 transition-colors cursor-pointer">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                <span>Buka Verifikasi (Nilai Ulang)</span>
                            </button>

                            <form id="rmUnverifyForm" method="POST" action="#" class="hidden p-4 rounded-2xl bg-amber-50 border border-amber-200 space-y-3">
                                @csrf
                                <div class="space-y-1">
                                    <p class="text-xs font-extrabold text-amber-900">Batalkan Verifikasi Berkas?</p>
                                    <p class="text-[11px] text-amber-800 leading-relaxed">
                                        Status berkas akan dikembalikan ke <strong>Menunggu Review</strong> agar Anda dapat memilih <strong>Setujui</strong> atau <strong>Tolak (Revisi)</strong> kembali.
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="submit" class="flex-1 py-2.5 px-3 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-extrabold cursor-pointer">
                                        Ya, Buka Verifikasi
                                    </button>
                                    <button type="button" onclick="resetUnverifyStep()" class="px-3.5 py-2.5 rounded-xl bg-white border border-amber-200 text-amber-800 text-xs font-bold hover:bg-amber-100 cursor-pointer">
                                        Batal
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- ACTION AREA (Only shown when NOT approved and NOT locked) --}}
                    <div id="rmActionArea" class="hidden space-y-3 pt-1">
                        {{-- Step 1: Primary Buttons --}}
                        <div id="rmStepButtons" class="space-y-2.5">
                            <button type="button" onclick="showApproveConfirm()"
                                class="w-full py-3 px-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-sm flex items-center justify-center gap-2 transition-colors cursor-pointer">
                                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                <span>Setujui Berkas</span>
                            </button>

                            <button type="button" onclick="showRejectForm()"
                                class="w-full py-2.5 px-4 rounded-2xl bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold flex items-center justify-center gap-2 transition-colors cursor-pointer">
                                <i data-lucide="x-circle" class="w-4 h-4"></i>
                                <span>Tolak &amp; Minta Revisi</span>
                            </button>
                        </div>

                        {{-- Step 2A: In-Panel Approve Confirmation --}}
                        <form id="rmApproveForm" method="POST" action="#" class="hidden p-4 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-3">
                            @csrf
                            <input type="hidden" name="decision" value="approved">
                            <div class="space-y-1">
                                <p class="text-xs font-extrabold text-emerald-900">Konfirmasi Persetujuan Berkas</p>
                                <p class="text-[11px] text-emerald-800 leading-relaxed">
                                    Pastikan isi berkas sudah sesuai ketentuan. Selama tahap belum difinalisasi, Anda tetap dapat membuka kembali verifikasi berkas ini bila diperlukan.
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="submit" class="flex-1 py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold cursor-pointer">
                                    Ya, Setujui Berkas
                                </button>
                                <button type="button" onclick="resetModalSteps()" class="px-3.5 py-2.5 rounded-xl bg-white border border-emerald-200 text-emerald-800 text-xs font-bold hover:bg-emerald-100 cursor-pointer">
                                    Batal
                                </button>
                            </div>
                        </form>

                        {{-- Step 2B: In-Panel Reject / Revision Form --}}
                        <form id="rmRejectForm" method="POST" action="#" class="hidden p-4 rounded-2xl bg-rose-50/80 border border-rose-200 space-y-3">
                            @csrf
                            <input type="hidden" name="decision" value="revision_needed">
                            <div>
                                <label class="block text-xs font-extrabold text-rose-900 mb-1.5">Alasan Penolakan / Revisi</label>
                                <textarea id="rmRejectNote" name="note" rows="3" required class="modal-textarea"
                                    placeholder="Jelaskan bagian yang perlu diperbaiki mahasiswa..."></textarea>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="submit" class="flex-1 py-2.5 px-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold cursor-pointer">
                                    Kirim Revisi
                                </button>
                                <button type="button" onclick="resetModalSteps()" class="px-3.5 py-2.5 rounded-xl bg-white border border-rose-200 text-rose-700 text-xs font-bold hover:bg-rose-100 cursor-pointer">
                                    Batal
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Footer Shortcut: Studio TTD if required --}}
                <div id="rmStudioWrap" class="hidden pt-3 border-t border-gray-100">
                    <a id="rmStudioLink" href="#"
                        class="w-full py-2.5 px-4 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 text-xs font-bold flex items-center justify-center gap-2 transition-colors">
                        <i data-lucide="pen-tool" class="w-4 h-4"></i>
                        <span id="rmStudioLabel">Buka Studio TTD</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
{{-- MODAL 2: KONFIRMASI VERIFIKASI HARDCOPY (FISIK LOKET)                      --}}
{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
<div id="hardcopyModal" class="fixed inset-0 z-[9990] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-200/80">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-extrabold text-gray-900">Verifikasi Hardcopy (Fisik)</h3>
                <p id="hmDocName" class="text-xs text-gray-500 mt-0.5"></p>
            </div>
            <button type="button" onclick="closeHardcopyModal()" class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="p-5 space-y-4">
            {{-- Approve Hardcopy --}}
            <form id="hmApproveForm" method="POST" action="#" class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-3">
                @csrf
                <input type="hidden" name="decision" value="approved">
                <div>
                    <p class="text-xs font-extrabold text-emerald-900">Konfirmasi Berkas Fisik Diterima</p>
                    <p class="text-[11px] text-emerald-800 mt-0.5">Selama tahap belum difinalisasi, status hardcopy tetap dapat dibuka kembali jika ada kekeliruan.</p>
                </div>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold cursor-pointer">
                    Ya, Hardcopy Sudah Diterima
                </button>
            </form>

            {{-- Reject / Note Hardcopy --}}
            <form id="hmRejectForm" method="POST" action="#" class="space-y-2.5 pt-2 border-t border-gray-100">
                @csrf
                <input type="hidden" name="decision" value="revision_needed">
                <label class="block text-xs font-bold text-gray-700">Atau catat kekurangan berkas fisik:</label>
                <textarea id="hmNote" name="note" rows="2" required class="modal-textarea" placeholder="Misal: Fotokopi belum dilegalisir / kurang pas foto..."></textarea>
                <button type="submit" class="w-full py-2 px-4 rounded-xl bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold cursor-pointer">
                    Simpan Catatan Kekurangan
                </button>
            </form>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
{{-- MODAL 3: KONFIRMASI BUKA ULANG (UN-VERIFY) HARDCOPY                        --}}
{{-- ═══════════════════════════════════════════════════════════════════════════ --}}
<div id="hardcopyUnverifyModal" class="fixed inset-0 z-[9990] hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden border border-gray-200/80">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center flex-shrink-0">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm font-extrabold text-gray-900">Buka Verifikasi Hardcopy</h3>
                    <p id="humDocName" class="text-xs text-gray-500 truncate mt-0.5"></p>
                </div>
            </div>
            <button type="button" onclick="closeHardcopyUnverifyModal()" class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 flex items-center justify-center cursor-pointer flex-shrink-0">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form id="humForm" method="POST" action="#" class="p-5 space-y-4">
            @csrf
            <p class="text-xs text-gray-600 leading-relaxed">
                Status penerimaan berkas fisik akan dikembalikan ke <strong>Belum Diterima</strong> agar Anda dapat menilai ulang (Diterima atau Catat Kekurangan).
            </p>
            <div class="flex items-center justify-end gap-2">
                <button type="button" onclick="closeHardcopyUnverifyModal()" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-extrabold cursor-pointer">
                    Ya, Buka Verifikasi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function filterDocs(mode, btn) {
    document.querySelectorAll('.doc-filter-btn').forEach(b => b.classList.remove('is-active'));
    btn.classList.add('is-active');

    document.querySelectorAll('.doc-item').forEach(el => {
        const isApproved = el.dataset.approved === '1';
        const isReview = el.dataset.review === '1';
        let show = true;
        if (mode === 'review') show = isReview;
        else if (mode === 'incomplete') show = !isApproved;
        else if (mode === 'approved') show = isApproved;
        el.classList.toggle('hidden', !show);
    });
}

function resetModalSteps() {
    document.getElementById('rmStepButtons').classList.remove('hidden');
    document.getElementById('rmApproveForm').classList.add('hidden');
    document.getElementById('rmRejectForm').classList.add('hidden');
}

function resetUnverifyStep() {
    document.getElementById('rmUnverifyBtn').classList.remove('hidden');
    document.getElementById('rmUnverifyForm').classList.add('hidden');
}

function showUnverifyConfirm() {
    document.getElementById('rmUnverifyBtn').classList.add('hidden');
    document.getElementById('rmUnverifyForm').classList.remove('hidden');
}

function showApproveConfirm() {
    document.getElementById('rmStepButtons').classList.add('hidden');
    document.getElementById('rmRejectForm').classList.add('hidden');
    document.getElementById('rmApproveForm').classList.remove('hidden');
}

function showRejectForm() {
    document.getElementById('rmStepButtons').classList.add('hidden');
    document.getElementById('rmApproveForm').classList.add('hidden');
    document.getElementById('rmRejectForm').classList.remove('hidden');
    document.getElementById('rmRejectNote').focus();
}

function openReviewModal(data) {
    const modal = document.getElementById('reviewModal');
    const iframe = document.getElementById('rmIframe');
    const img = document.getElementById('rmImage');
    const loader = document.getElementById('rmLoader');

    document.getElementById('rmDocName').textContent = data.doc_name;
    document.getElementById('rmSubInfo').textContent = `${data.filename} • {{ $student->name }} ({{ $student->nim }})`;
    document.getElementById('rmOpenTab').href = data.open_url;

    // Preview canvas (Image vs PDF/GDrive iframe)
    iframe.classList.add('hidden');
    img.classList.add('hidden');
    loader.classList.remove('hidden');

    if (data.is_image) {
        iframe.src = 'about:blank';
        img.onload = () => loader.classList.add('hidden');
        img.src = data.embed_url;
        img.classList.remove('hidden');
    } else {
        img.src = '';
        iframe.onload = () => loader.classList.add('hidden');
        iframe.src = data.embed_url;
        iframe.classList.remove('hidden');
    }

    // Status badge
    const badge = document.getElementById('rmStatusBadge');
    badge.textContent = data.soft_label;
    badge.className = 'px-2.5 py-1 rounded-lg text-xs font-bold ' + (
        data.is_approved ? 'bg-emerald-50 text-emerald-700' :
        data.soft_status === 'revision_needed' ? 'bg-rose-50 text-rose-700' :
        data.soft_status === 'resubmitted' ? 'bg-sky-50 text-sky-700' :
        'bg-orange-50 text-orange-700'
    );

    // Metadata
    const metaBox = document.getElementById('rmMetaBox');
    const metaList = document.getElementById('rmMetaList');
    metaList.innerHTML = '';
    if (data.metadata && data.metadata.length > 0) {
        data.metadata.forEach(m => {
            const row = document.createElement('div');
            const lbl = document.createElement('span');
            lbl.className = 'block text-[10px] font-bold text-sky-600';
            lbl.textContent = m.label;
            row.appendChild(lbl);
            if (m.is_url) {
                const a = document.createElement('a');
                a.href = m.value;
                a.target = '_blank';
                a.rel = 'noopener';
                a.className = 'font-semibold text-sky-800 hover:underline break-all';
                a.textContent = m.value;
                row.appendChild(a);
            } else {
                const v = document.createElement('span');
                v.className = 'font-semibold text-gray-800';
                v.textContent = m.value;
                row.appendChild(v);
            }
            metaList.appendChild(row);
        });
        metaBox.classList.remove('hidden');
    } else {
        metaBox.classList.add('hidden');
    }

    // Previous revision note
    const prevBox = document.getElementById('rmPrevNoteBox');
    if (data.soft_note && !data.is_approved) {
        document.getElementById('rmPrevNoteText').textContent = data.soft_note;
        prevBox.classList.remove('hidden');
    } else {
        prevBox.classList.add('hidden');
    }

    // Approved vs Actionable state
    const finalState = document.getElementById('rmFinalState');
    const actionArea = document.getElementById('rmActionArea');
    const unverifyWrap = document.getElementById('rmUnverifyWrap');
    resetModalSteps();
    resetUnverifyStep();

    if (data.is_approved) {
        finalState.classList.remove('hidden');
        actionArea.classList.add('hidden');
        document.getElementById('rmApprovedHeading').textContent = data.is_locked
            ? 'Berkas Disetujui (Final)'
            : 'Berkas Disetujui';
        const metaTxt = data.verified_by
            ? `Disetujui oleh ${data.verified_by}${data.verified_at ? ' pada ' + data.verified_at : ''}.`
            : (data.is_locked ? 'Status berkas ini sudah final dan terkunci.' : 'Status berkas ini telah disetujui.');
        document.getElementById('rmVerifiedMeta').textContent = metaTxt;

        if (data.can_unverify && data.unverify_url) {
            document.getElementById('rmUnverifyForm').action = data.unverify_url;
            unverifyWrap.classList.remove('hidden');
        } else {
            unverifyWrap.classList.add('hidden');
        }
    } else if (!data.is_locked) {
        finalState.classList.add('hidden');
        actionArea.classList.remove('hidden');
        document.getElementById('rmApproveForm').action = data.verify_url;
        document.getElementById('rmRejectForm').action = data.verify_url;
        document.getElementById('rmRejectNote').value = data.soft_note || '';
    } else {
        finalState.classList.add('hidden');
        actionArea.classList.add('hidden');
    }

    // Studio TTD shortcut
    const studioWrap = document.getElementById('rmStudioWrap');
    if (data.needs_sign) {
        document.getElementById('rmStudioLink').href = data.studio_url;
        document.getElementById('rmStudioLabel').textContent = data.is_signed ? 'TTD Ulang di Studio' : 'Buka Studio TTD Admin';
        studioWrap.classList.remove('hidden');
    } else {
        studioWrap.classList.add('hidden');
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeReviewModal() {
    const modal = document.getElementById('reviewModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.getElementById('rmIframe').src = 'about:blank';
    document.body.style.overflow = '';
}

function openHardcopyModal(data) {
    document.getElementById('hmDocName').textContent = data.doc_name;
    document.getElementById('hmApproveForm').action = data.action_url;
    document.getElementById('hmRejectForm').action = data.action_url;
    document.getElementById('hmNote').value = data.current_note || '';
    const modal = document.getElementById('hardcopyModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeHardcopyModal() {
    const modal = document.getElementById('hardcopyModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

function openHardcopyUnverifyModal(data) {
    document.getElementById('humDocName').textContent = data.doc_name;
    document.getElementById('humForm').action = data.action_url;
    const modal = document.getElementById('hardcopyUnverifyModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeHardcopyUnverifyModal() {
    const modal = document.getElementById('hardcopyUnverifyModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeReviewModal();
        closeHardcopyModal();
        closeHardcopyUnverifyModal();
    }
});

document.getElementById('reviewModal')?.addEventListener('click', (e) => {
    if (e.target.id === 'reviewModal') closeReviewModal();
});
document.getElementById('hardcopyModal')?.addEventListener('click', (e) => {
    if (e.target.id === 'hardcopyModal') closeHardcopyModal();
});
document.getElementById('hardcopyUnverifyModal')?.addEventListener('click', (e) => {
    if (e.target.id === 'hardcopyUnverifyModal') closeHardcopyUnverifyModal();
});
</script>
@endsection

@php
    $p = $prefix; // 'item' untuk Edit Mode, 'draft' untuk Create Mode
    $blockTypes = [
        'link' => [
            'label' => 'Tombol Link',
            'desc' => 'Tautan langsung atau folder grup',
            'icon' => 'link',
            'active_card' => 'bg-orange-50/90 border-[#FF4D00] text-gray-900 ring-2 ring-[#FF4D00]/20 shadow-xs',
            'active_icon' => 'bg-[#FF4D00] text-white',
            'idle_icon' => 'bg-orange-50 text-[#FF4D00]',
            'active_check' => 'bg-[#FF4D00] border-[#FF4D00] text-white',
        ],
        'header' => [
            'label' => 'Header Kategori',
            'desc' => 'Pemisah judul antar kelompok',
            'icon' => 'heading',
            'active_card' => 'bg-sky-50/90 border-sky-500 text-gray-900 ring-2 ring-sky-500/20 shadow-xs',
            'active_icon' => 'bg-sky-600 text-white',
            'idle_icon' => 'bg-sky-50 text-sky-600',
            'active_check' => 'bg-sky-600 border-sky-600 text-white',
        ],
        'notice' => [
            'label' => 'Pengumuman',
            'desc' => 'Info penting, jadwal & himbauan',
            'icon' => 'megaphone',
            'active_card' => 'bg-violet-50/90 border-violet-500 text-gray-900 ring-2 ring-violet-500/20 shadow-xs',
            'active_icon' => 'bg-violet-600 text-white',
            'idle_icon' => 'bg-violet-50 text-violet-600',
            'active_check' => 'bg-violet-600 border-violet-600 text-white',
        ],
        'social' => [
            'label' => 'Ikon Sosmed',
            'desc' => 'Bar ikon media sosial resmi',
            'icon' => 'share-2',
            'active_card' => 'bg-rose-50/90 border-rose-500 text-gray-900 ring-2 ring-rose-500/20 shadow-xs',
            'active_icon' => 'bg-rose-600 text-white',
            'idle_icon' => 'bg-rose-50 text-rose-600',
            'active_check' => 'bg-rose-600 border-rose-600 text-white',
        ],
    ];
    $variants = [
        'default' => 'Standar',
        'featured' => 'Featured',
        'soft' => 'Tinted',
        'outline' => 'Outline',
    ];
    $anims = [
        'none' => 'Normal',
        'shimmer' => 'Shimmer Kilau',
        'pulse' => 'Pulse Halus',
    ];
    $headerTemplates = [
        'divider_center' => ['label' => 'Garis Tengah', 'desc' => 'Pemisah klasik simetris'],
        'pill_badge' => ['label' => 'Pill Kapsul', 'desc' => 'Badge kapsul modern'],
        'left_accent' => ['label' => 'Aksen Kiri', 'desc' => 'Bar warna + judul tegas'],
        'gradient_banner' => ['label' => 'Banner Strip', 'desc' => 'Kartu gradasi berikon'],
        'minimal_caps' => ['label' => 'Minimal Caps', 'desc' => 'Tipografi rapi bersih'],
    ];
    $noticeTemplates = [
        'accent_left' => ['label' => 'Aksen Kiri', 'desc' => 'Bar warna vertikal tegas'],
        'soft_callout' => ['label' => 'Soft Callout', 'desc' => 'Kartu tinted lembut modern'],
        'gradient_banner' => ['label' => 'Banner Gradasi', 'desc' => 'Hero gradasi penuh kontras'],
        'urgent_ribbon' => ['label' => 'Sorotan Urgent', 'desc' => 'Strip atas + indikator aktif'],
        'glass_pill' => ['label' => 'Floating Strip', 'desc' => 'Bar pengumuman ringkas glass'],
        'minimal_quote' => ['label' => 'Editorial Note', 'desc' => 'Gaya catatan bersih minimalis'],
    ];
    $noticeTones = [
        'theme' => ['label' => 'Ikuti Tema', 'dot' => '#FF4D00'],
        'info' => ['label' => 'Info', 'dot' => '#2563EB'],
        'warning' => ['label' => 'Peringatan', 'dot' => '#D97706'],
        'success' => ['label' => 'Sukses', 'dot' => '#059669'],
        'danger' => ['label' => 'Penting', 'dot' => '#E11D48'],
    ];
    $folderTemplates = [
        'drilldown_page' => ['label' => 'Halaman Sub-Menu', 'desc' => 'Masuk menu + tombol Kembali'],
        'accordion_card' => ['label' => 'Accordion Card', 'desc' => 'Kartu lipat inline'],
        'tree_indent' => ['label' => 'Tree Indented', 'desc' => 'Garis cabang pohon'],
        'bento_subgrid' => ['label' => 'Bento Sub-Grid', 'desc' => 'Grid 2 kolom sub-link'],
    ];
    $brandColorPresets = [
        ['label' => 'Instagram', 'hex' => '#E1306C'],
        ['label' => 'YouTube', 'hex' => '#FF0000'],
        ['label' => 'WhatsApp', 'hex' => '#25D366'],
        ['label' => 'TikTok', 'hex' => '#111827'],
        ['label' => 'LinkedIn', 'hex' => '#0A66C2'],
        ['label' => 'Facebook', 'hex' => '#1877F2'],
        ['label' => 'X', 'hex' => '#0F172A'],
    ];
@endphp

{{-- SECTION 1: PILIH TIPE BLOK KONTEN --}}
<section class="space-y-2.5">
    <div class="flex items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <span class="w-5 h-5 rounded-full bg-gray-900 text-white text-[10px] font-extrabold flex items-center justify-center">1</span>
            <h4 class="text-xs font-extrabold text-gray-900 tracking-tight">Pilih Tipe Blok Konten</h4>
        </div>
        <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 border border-rose-200/70 text-[9px] font-extrabold uppercase tracking-wider">Wajib Dipilih</span>
    </div>

    <input type="hidden" id="{{ $p }}TypeInput" @if ($isEditMode) name="type" @endif value="link">
    <div id="{{ $p }}TypePills" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
        @foreach ($blockTypes as $btKey => $btMeta)
            @php $isDefaultType = $btKey === 'link'; @endphp
            <button type="button" data-type-val="{{ $btKey }}"
                onclick="setBlockType('{{ $p }}', '{{ $btKey }}')"
                class="group relative flex items-center gap-3 p-3 rounded-2xl border text-left transition-all cursor-pointer {{ $isDefaultType ? $btMeta['active_card'] : 'bg-white border-gray-200 text-gray-600 hover:border-gray-300 hover:bg-gray-50/70' }}">
                <span data-type-icon class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors {{ $isDefaultType ? $btMeta['active_icon'] : $btMeta['idle_icon'] }}">
                    <i data-lucide="{{ $btMeta['icon'] }}" class="w-4 h-4"></i>
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-extrabold leading-snug">{{ $btMeta['label'] }}</p>
                    <p class="text-[10.5px] leading-snug text-gray-500 mt-0.5">{{ $btMeta['desc'] }}</p>
                </div>
                <span data-type-check class="w-5 h-5 rounded-full border flex items-center justify-center flex-shrink-0 transition-all {{ $isDefaultType ? $btMeta['active_check'] : 'border-gray-300 bg-white text-transparent' }}">
                    <svg class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 010 1.415l-7.25 7.25a1 1 0 01-1.414 0l-3.5-3.5a1 1 0 011.414-1.414L8.75 11.836l6.54-6.546a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
            </button>
        @endforeach
    </div>

    <div id="{{ $p }}TypeContextBanner" class="flex items-start gap-2 px-3 py-2 rounded-xl bg-orange-50/70 border border-orange-200/70 text-[11px] text-orange-950">
        <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#FF4D00] flex-shrink-0 mt-0.5"></i>
        <span><strong>Tombol Link:</strong> Mengarahkan pengunjung ke URL tujuan atau berfungsi sebagai <em>Induk Folder</em> berisi sub-tautan. Wajib isi nama tombol (dan URL untuk tombol langsung).</span>
    </div>
</section>

{{-- SECTION 2: KONTEN UTAMA (INPUT WAJIB & TEKS) --}}
<section class="rounded-2xl border border-gray-200/90 bg-white p-3.5 sm:p-4 space-y-3.5 shadow-2xs">
    <div class="flex items-center justify-between gap-2 pb-2 border-b border-gray-100">
        <div class="flex items-center gap-2">
            <span class="w-5 h-5 rounded-full bg-gray-900 text-white text-[10px] font-extrabold flex items-center justify-center">2</span>
            <h4 class="text-xs font-extrabold text-gray-900 tracking-tight">Konten Utama</h4>
        </div>
        <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 border border-rose-200/70 text-[9px] font-extrabold uppercase tracking-wider">Wajib Diisi</span>
    </div>

    {{-- Parent / Folder Role (only for Link type) --}}
    <div id="{{ $p }}HierarchyWrap" class="p-3 rounded-xl bg-slate-50/80 border border-slate-200/80 space-y-2.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center">
            <div>
                <div class="flex items-center gap-1.5 mb-1">
                    <label class="text-[11px] font-bold text-gray-700">Peran Tombol Link</label>
                    <span class="px-1.5 py-0.5 rounded bg-slate-200/70 text-slate-600 text-[8.5px] font-bold uppercase">Opsional</span>
                </div>
                <input type="hidden" id="{{ $p }}IsFolderInput" @if ($isEditMode) name="style_is_folder" @endif value="0">
                <div id="{{ $p }}LinkRolePills" class="grid grid-cols-2 gap-1.5">
                    <button type="button" data-role-val="0" onclick="setBlockFolderMode('{{ $p }}', false)"
                        class="py-1.5 px-2.5 rounded-lg border text-[11px] font-bold transition-all cursor-pointer bg-gray-900 border-gray-900 text-white">
                        Tombol Langsung
                    </button>
                    <button type="button" data-role-val="1" onclick="setBlockFolderMode('{{ $p }}', true)"
                        class="py-1.5 px-2.5 rounded-lg border text-[11px] font-bold transition-all cursor-pointer bg-white border-gray-200 text-gray-600 hover:bg-gray-100">
                        Induk Folder (Grup)
                    </button>
                </div>
            </div>

            <div id="{{ $p }}ParentSelectWrap">
                <div class="flex items-center gap-1.5 mb-1">
                    <label class="text-[11px] font-bold text-gray-700">Masuk ke Induk Folder</label>
                    <span class="px-1.5 py-0.5 rounded bg-slate-200/70 text-slate-600 text-[8.5px] font-bold uppercase">Opsional</span>
                </div>
                <select id="{{ $p }}ParentSelect" @if ($isEditMode) name="parent_id" @endif
                    onchange="onBlockParentChange('{{ $p }}')"
                    class="w-full px-3 py-1.5 text-xs font-semibold bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00]">
                    <option value="">&mdash; Tampil Mandiri (Top-Level) &mdash;</option>
                </select>
            </div>
        </div>
    </div>

    {{-- Judul Utama & Badge Sorotan --}}
    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-start">
        <div id="{{ $p }}LabelFieldWrap" class="sm:col-span-8">
            <div class="flex items-center justify-between gap-2 mb-1">
                <label for="{{ $p }}LabelInput" class="text-[11px] font-bold text-gray-700">
                    <span id="{{ $p }}LabelFieldTitle">Nama Tombol Tautan</span>
                </label>
                <span class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-600 border border-rose-200/70 text-[9px] font-extrabold uppercase">Wajib</span>
            </div>
            <input type="text" id="{{ $p }}LabelInput" @if ($isEditMode) name="label" required @endif maxlength="160"
                oninput="updateBlockModalPreview()"
                placeholder="Contoh: Pendaftaran Magang Merdeka FEB UNJ"
                class="w-full px-3 py-2 text-xs font-semibold bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00] focus:ring-2 focus:ring-orange-500/10">
        </div>
        <div id="{{ $p }}BadgeWrap" class="sm:col-span-4">
            <div class="flex items-center justify-between gap-1.5 mb-1">
                <label for="{{ $p }}BadgeInput" class="text-[11px] font-bold text-gray-700 truncate">
                    <span id="{{ $p }}BadgeFieldTitle">Badge Sorotan</span>
                </label>
                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 text-[9px] font-bold uppercase shrink-0">Opsional</span>
            </div>
            <input type="text" id="{{ $p }}BadgeInput" @if ($isEditMode) name="badge_text" @endif maxlength="25" placeholder="Contoh: BARU"
                oninput="updateBlockModalPreview()"
                class="w-full px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00] focus:ring-2 focus:ring-orange-500/10">
        </div>
    </div>

    {{-- URL Tujuan (Full Width) --}}
    <div id="{{ $p }}UrlRow">
        <div id="{{ $p }}UrlFieldWrap" class="w-full">
            <div class="flex items-center justify-between gap-2 mb-1">
                <label for="{{ $p }}UrlInput" class="text-[11px] font-bold text-gray-700">
                    <span id="{{ $p }}UrlFieldTitle">URL Tujuan (https:// / mailto: / tel:)</span>
                    <span id="{{ $p }}UrlRequiredStar" class="text-rose-500 ml-0.5">*</span>
                    <span id="{{ $p }}UrlOptionalHint" class="hidden text-[10px] font-semibold text-gray-400 ml-1">(Kosongkan jika Folder)</span>
                </label>
                <span id="{{ $p }}UrlReqBadge" class="px-1.5 py-0.5 rounded bg-rose-50 text-rose-600 border border-rose-200/70 text-[9px] font-extrabold uppercase">Wajib</span>
                <span id="{{ $p }}UrlOptBadge" class="hidden px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 text-[9px] font-bold uppercase">Opsional</span>
            </div>
            <input type="text" id="{{ $p }}UrlInput" @if ($isEditMode) name="url" @endif placeholder="https://forms.gle/..."
                oninput="updateBlockModalPreview()"
                class="w-full px-3 py-2 text-xs font-mono bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00] focus:ring-2 focus:ring-orange-500/10">
        </div>
    </div>

    {{-- Sub-keterangan / Isi Pengumuman --}}
    <div id="{{ $p }}SubtitleWrap">
        <div class="flex items-center justify-between gap-2 mb-1">
            <label for="{{ $p }}SubtitleInput" class="text-[11px] font-bold text-gray-700">
                <span id="{{ $p }}SubtitleFieldTitle">Keterangan Singkat</span>
            </label>
            <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 text-[9px] font-bold uppercase">Opsional</span>
        </div>
        <input type="text" id="{{ $p }}SubtitleInput" @if ($isEditMode) name="subtitle" @endif maxlength="220"
            oninput="updateBlockModalPreview()"
            placeholder="Opsional: Tambahkan deskripsi singkat di bawah judul tombol"
            class="w-full px-3 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00] focus:ring-2 focus:ring-orange-500/10">
    </div>
</section>

{{-- SECTION 3: DESAIN, TEMPLATE & GAYA (OPSIONAL) --}}
<section class="rounded-2xl border border-slate-200/90 bg-slate-50/75 p-3.5 sm:p-4 space-y-3.5">
    <div class="flex items-center justify-between gap-2 pb-2 border-b border-slate-200/80">
        <div class="flex items-center gap-2">
            <span class="w-5 h-5 rounded-full bg-slate-700 text-white text-[10px] font-extrabold flex items-center justify-center">3</span>
            <h4 class="text-xs font-extrabold text-gray-900 tracking-tight">Desain, Template &amp; Gaya</h4>
        </div>
        <span class="px-2 py-0.5 rounded-full bg-white text-slate-500 border border-slate-200 text-[9px] font-bold uppercase tracking-wider">Opsional</span>
    </div>

    {{-- Folder Template Options (shown when Induk Folder is active) --}}
    <div id="{{ $p }}FolderOptionsWrap" class="hidden p-3 rounded-xl bg-white border border-amber-200/90 space-y-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="text-[11px] font-extrabold text-slate-700">Template Tampilan Folder Anak</span>
            <label id="{{ $p }}DefaultOpenWrap" class="inline-flex items-center gap-1.5 text-[11px] font-bold text-gray-700 cursor-pointer">
                <input type="checkbox" id="{{ $p }}DefaultOpenInput" @if ($isEditMode) name="style_default_open" value="1" @endif
                    onchange="updateBlockModalPreview()"
                    class="w-3.5 h-3.5 rounded text-[#FF4D00]">
                <span>Terbuka otomatis</span>
            </label>
        </div>
        <input type="hidden" id="{{ $p }}FolderTemplateInput" @if ($isEditMode) name="style_folder_template" @endif value="accordion_card">
        <div id="{{ $p }}FolderTemplatePills" class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
            @foreach ($folderTemplates as $ftKey => $ftMeta)
                <button type="button" data-folder-tpl="{{ $ftKey }}"
                    onclick="setBlockFolderTemplate('{{ $p }}', '{{ $ftKey }}')"
                    class="p-2 rounded-xl border text-left transition-all cursor-pointer {{ $ftKey === 'accordion_card' ? 'bg-orange-50 border-[#FF4D00] text-[#FF4D00]' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-100' }}">
                    <p class="text-[11px] font-extrabold truncate">{{ $ftMeta['label'] }}</p>
                    <p class="text-[9.5px] opacity-75 truncate">{{ $ftMeta['desc'] }}</p>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Header Kategori Templates (only for Header type) --}}
    <div id="{{ $p }}HeaderTplWrap" class="hidden p-3 rounded-xl bg-white border border-sky-200/90 space-y-2">
        <label class="block text-[11px] font-extrabold text-slate-700">Template Desain Header Kategori</label>
        <input type="hidden" id="{{ $p }}HeaderTemplateInput" @if ($isEditMode) name="style_header_template" @endif value="divider_center">
        <div id="{{ $p }}HeaderTemplatePills" class="grid grid-cols-2 sm:grid-cols-5 gap-1.5">
            @foreach ($headerTemplates as $htKey => $htMeta)
                <button type="button" data-header-tpl="{{ $htKey }}"
                    onclick="setBlockHeaderTemplate('{{ $p }}', '{{ $htKey }}')"
                    class="p-2 rounded-xl border text-left transition-all cursor-pointer {{ $htKey === 'divider_center' ? 'bg-gray-900 border-gray-900 text-white' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-100' }}">
                    <p class="text-[10.5px] font-extrabold truncate">{{ $htMeta['label'] }}</p>
                    <p class="text-[9px] opacity-75 truncate">{{ $htMeta['desc'] }}</p>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Pengumuman / Notice Templates & Tone (only for Notice type) --}}
    <div id="{{ $p }}NoticeTplWrap" class="hidden p-3 rounded-xl bg-white border border-violet-200/90 space-y-3">
        <div class="space-y-1.5">
            <label class="block text-[11px] font-extrabold text-slate-700">Template Desain Pengumuman</label>
            <input type="hidden" id="{{ $p }}NoticeTemplateInput" @if ($isEditMode) name="style_notice_template" @endif value="accent_left">
            <div id="{{ $p }}NoticeTemplatePills" class="grid grid-cols-2 sm:grid-cols-3 gap-1.5">
                @foreach ($noticeTemplates as $ntKey => $ntMeta)
                    <button type="button" data-notice-tpl="{{ $ntKey }}"
                        onclick="setBlockNoticeTemplate('{{ $p }}', '{{ $ntKey }}')"
                        class="p-2 rounded-xl border text-left transition-all cursor-pointer {{ $ntKey === 'accent_left' ? 'bg-gray-900 border-gray-900 text-white' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-100' }}">
                        <p class="text-[10.5px] font-extrabold truncate">{{ $ntMeta['label'] }}</p>
                        <p class="text-[9px] opacity-75 truncate">{{ $ntMeta['desc'] }}</p>
                    </button>
                @endforeach
            </div>
        </div>

        <div class="pt-2 border-t border-slate-200/80 space-y-1.5">
            <label class="block text-[11px] font-extrabold text-slate-700">Nuansa Warna Pengumuman</label>
            <input type="hidden" id="{{ $p }}NoticeToneInput" @if ($isEditMode) name="style_notice_tone" @endif value="theme">
            <div id="{{ $p }}NoticeTonePills" class="flex flex-wrap gap-1.5">
                @foreach ($noticeTones as $toneKey => $toneMeta)
                    <button type="button" data-notice-tone="{{ $toneKey }}"
                        onclick="setBlockNoticeTone('{{ $p }}', '{{ $toneKey }}')"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[10.5px] font-bold transition-all cursor-pointer {{ $toneKey === 'theme' ? 'bg-gray-900 border-gray-900 text-white shadow-xs' : 'bg-white border-gray-200 text-gray-700 hover:bg-gray-100' }}">
                        <span class="w-2.5 h-2.5 rounded-full border border-black/10" style="background-color: {{ $toneMeta['dot'] }};"></span>
                        <span>{{ $toneMeta['label'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Visual Icon Picker Grid --}}
    <div id="{{ $p }}IconWrap" class="space-y-1.5">
        <div class="flex items-center justify-between gap-2">
            <label class="text-[11px] font-bold text-gray-700">Pilih Ikon Visual</label>
            <span id="{{ $p }}SelectedIconName" class="px-2 py-0.5 rounded-full bg-white border border-gray-200 text-[10px] font-mono font-bold text-gray-600">link</span>
        </div>
        <input type="hidden" id="{{ $p }}IconInput" @if ($isEditMode) name="icon" @endif value="link">
        <div id="{{ $p }}IconGrid" class="grid grid-cols-7 sm:grid-cols-10 gap-1.5">
            @foreach ($iconOptions as $iKey => $iLabel)
                <button type="button" data-icon-val="{{ $iKey }}" title="{{ $iLabel }}"
                    onclick="setBlockIcon('{{ $p }}', '{{ $iKey }}')"
                    class="h-9 rounded-xl border flex items-center justify-center transition-all cursor-pointer {{ $iKey === 'link' ? 'bg-orange-50 border-[#FF4D00] text-[#FF4D00] ring-2 ring-orange-500/20' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-100' }}">
                    @include('link_hub._icon', ['icon' => $iKey, 'class' => 'w-4 h-4'])
                </button>
            @endforeach
        </div>
    </div>

    {{-- Per-Block Style Customization --}}
    <div id="{{ $p }}StyleWrap" class="p-3 rounded-xl bg-white border border-gray-200/80 space-y-2.5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="text-[11px] font-extrabold text-slate-700 flex items-center gap-1.5">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-[#FF4D00]"></i>
                <span>Kustomisasi Warna &amp; Gaya Kartu</span>
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-center">
            {{-- Variant (link only) --}}
            <div id="{{ $p }}VariantWrap" class="sm:col-span-2">
                <input type="hidden" id="{{ $p }}VariantInput" @if ($isEditMode) name="style_variant" @endif value="default">
                <div id="{{ $p }}VariantPills" class="grid grid-cols-4 gap-1">
                    @foreach ($variants as $vKey => $vLbl)
                        <button type="button" data-variant-val="{{ $vKey }}"
                            onclick="setBlockVariant('{{ $p }}', '{{ $vKey }}')"
                            class="py-1.5 px-2 rounded-lg border text-[10.5px] font-bold transition-all cursor-pointer {{ $vKey === 'default' ? 'bg-gray-900 border-gray-900 text-white' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-100' }}">
                            {{ $vLbl }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Custom Color --}}
            <div class="flex items-center justify-between gap-2">
                <input type="hidden" id="{{ $p }}CustomColorInput" @if ($isEditMode) name="style_custom_color" @endif value="">
                <label class="flex items-center gap-1.5 text-[10.5px] font-bold text-gray-600 cursor-pointer">
                    <input type="color" id="{{ $p }}CustomColorPicker" value="#FF4D00"
                        oninput="setBlockCustomColor('{{ $p }}', this.value)"
                        class="w-7 h-7 rounded-lg border border-gray-200 cursor-pointer">
                    <span id="{{ $p }}CustomColorLabel">Ikuti Tema</span>
                </label>
                <button type="button" id="{{ $p }}CustomColorResetBtn"
                    onclick="clearBlockCustomColor('{{ $p }}')"
                    class="hidden text-[10px] font-bold text-rose-600 hover:underline cursor-pointer">
                    Reset
                </button>
            </div>
        </div>

        {{-- Social Brand Color Quick Presets --}}
        <div id="{{ $p }}BrandPresetsWrap" class="hidden flex-wrap items-center gap-1.5 pt-1.5 border-t border-slate-200/80">
            <span class="text-[10.5px] font-bold text-gray-500 mr-1">Warna Brand:</span>
            @foreach ($brandColorPresets as $bp)
                <button type="button" onclick="setBlockCustomColor('{{ $p }}', '{{ $bp['hex'] }}')"
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-white border border-gray-200 hover:border-gray-400 text-[10px] font-bold text-gray-700 cursor-pointer">
                    <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $bp['hex'] }};"></span>
                    <span>{{ $bp['label'] }}</span>
                </button>
            @endforeach
        </div>

        {{-- Highlight Animation (for link & notice) --}}
        <div id="{{ $p }}AnimWrap" class="flex flex-wrap items-center gap-2 pt-1.5 border-t border-slate-200/80">
            <span class="text-[10.5px] font-bold text-gray-500">Efek Sorotan:</span>
            <input type="hidden" id="{{ $p }}AnimInput" @if ($isEditMode) name="style_highlight_anim" @endif value="none">
            <div id="{{ $p }}AnimPills" class="flex flex-wrap gap-1.5">
                @foreach ($anims as $aKey => $aLbl)
                    <button type="button" data-anim-val="{{ $aKey }}"
                        onclick="setBlockAnim('{{ $p }}', '{{ $aKey }}')"
                        class="px-2.5 py-1 rounded-full border text-[10px] font-bold transition-all cursor-pointer {{ $aKey === 'none' ? 'bg-orange-50 border-[#FF4D00] text-[#FF4D00]' : 'bg-white border-gray-200 text-gray-600 hover:bg-gray-100' }}">
                        {{ $aLbl }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</section>

@if ($isEditMode)
    {{-- SECTION 4: VISIBILITAS & JADWAL TAYANG (OPSIONAL) --}}
    <section class="rounded-2xl border border-gray-200/90 bg-white p-3.5 sm:p-4 space-y-3 shadow-2xs">
        <div class="flex items-center justify-between gap-2 pb-2 border-b border-gray-100">
            <div class="flex items-center gap-2">
                <span class="w-5 h-5 rounded-full bg-slate-700 text-white text-[10px] font-extrabold flex items-center justify-center">4</span>
                <h4 class="text-xs font-extrabold text-gray-900 tracking-tight">Visibilitas &amp; Jadwal Tayang</h4>
            </div>
            <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[9px] font-bold uppercase tracking-wider">Opsional</span>
        </div>

        <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/90 cursor-pointer">
            <div>
                <p class="text-xs font-extrabold text-emerald-950">Blok Aktif Tampil di Halaman Publik</p>
                <p class="text-[10.5px] text-emerald-800/80">Matikan centang jika ingin menyembunyikan blok ini sementara.</p>
            </div>
            <input type="checkbox" name="item_is_active" id="itemActiveInput" value="1" checked class="w-4 h-4 rounded text-emerald-600 cursor-pointer">
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <div class="flex items-center justify-between gap-2 mb-1">
                    <label for="itemStartsInput" class="text-[11px] font-bold text-gray-600">Mulai Tayang</label>
                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 text-[9px] font-bold uppercase">Opsional</span>
                </div>
                <input type="datetime-local" name="starts_at" id="itemStartsInput" class="w-full px-2.5 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00]">
            </div>
            <div>
                <div class="flex items-center justify-between gap-2 mb-1">
                    <label for="itemEndsInput" class="text-[11px] font-bold text-gray-600">Selesai Tayang</label>
                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 text-[9px] font-bold uppercase">Opsional</span>
                </div>
                <input type="datetime-local" name="ends_at" id="itemEndsInput" class="w-full px-2.5 py-2 text-xs bg-white border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00]">
            </div>
        </div>
    </section>
@endif

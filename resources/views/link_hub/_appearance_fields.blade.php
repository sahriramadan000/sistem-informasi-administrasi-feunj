@php
    $curAvatarShape = old('appearance.avatar_shape', $app['avatar_shape'] ?? 'circle');
    $curBgMode = old('appearance.bg_mode', $app['bg_mode'] ?? 'theme');
    $curBgColor1 = old('appearance.bg_color_1', $app['bg_color_1'] ?? '#FFF7ED');
    $curBgColor2 = old('appearance.bg_color_2', $app['bg_color_2'] ?? '#FFEDD5');
    $curBgPattern = old('appearance.bg_pattern', $app['bg_pattern'] ?? 'mesh');
    $curButtonStyle = old('appearance.button_style', $app['button_style'] ?? 'soft_card');
    $curLayoutMode = old('appearance.layout_mode', $app['layout_mode'] ?? 'list');
    $curFontFamily = old('appearance.font_family', $app['font_family'] ?? 'plus_jakarta');
    $curSocialStyle = old('appearance.social_style', $app['social_style'] ?? 'icon_squircle');
    $curFooterText = old('appearance.footer_text', $app['footer_text'] ?? 'Fakultas Ekonomi dan Bisnis • Universitas Negeri Jakarta');
    $curShowShare = old('appearance.show_share_button', $app['show_share_button'] ?? true);

    $defaultSubTab = 'profile';
    if ($errors->has('pin_code')) {
        $defaultSubTab = 'security';
    } elseif ($errors->hasAny(['theme', 'accent_color'])) {
        $defaultSubTab = 'theme';
    }

    $avatarShapes = [
        'circle' => ['label' => 'Bulat', 'cls' => 'rounded-full'],
        'squircle' => ['label' => 'Squircle', 'cls' => 'rounded-xl'],
        'rounded' => ['label' => 'Kotak', 'cls' => 'rounded-md'],
    ];

    $bgPatterns = [
        'mesh' => ['label' => 'Mesh Glow', 'icon' => 'sparkles'],
        'dots' => ['label' => 'Titik Halus', 'icon' => 'grip'],
        'grid' => ['label' => 'Kotak Grid', 'icon' => 'grid-3x3'],
        'none' => ['label' => 'Polos', 'icon' => 'square'],
    ];

    $buttonStyles = [
        'soft_card' => ['name' => 'Soft Card', 'desc' => 'Halus & bersih', 'preview' => 'rounded-lg bg-white border border-gray-300 shadow-2xs'],
        'pill' => ['name' => 'Pill Kapsul', 'desc' => 'Sudut bulat penuh', 'preview' => 'rounded-full bg-white border border-gray-300 shadow-2xs'],
        'glass' => ['name' => 'Glass Blur', 'desc' => 'Transparan modern', 'preview' => 'rounded-lg bg-slate-900/10 border border-white shadow-inner'],
        'outline' => ['name' => 'Outline', 'desc' => 'Garis tepi tegas', 'preview' => 'rounded-lg bg-transparent border-2 border-gray-700'],
        'brutal' => ['name' => 'Neo-Brutal', 'desc' => 'Shadow solid tegas', 'preview' => 'rounded-md bg-white border-2 border-gray-900 shadow-[2px_2px_0_0_#111827]'],
    ];

    $socialStyles = [
        'icon_circle' => ['name' => 'Bulat Bersih', 'desc' => 'Lingkaran minimalis'],
        'icon_squircle' => ['name' => 'Squircle', 'desc' => 'Sudut tumpul modern'],
        'brand_filled' => ['name' => 'Warna Brand', 'desc' => 'Isian warna solid'],
        'pill_labeled' => ['name' => 'Pill Berlabel', 'desc' => 'Ikon + nama sosmed'],
        'dock_floating' => ['name' => 'Floating Dock', 'desc' => 'Kapsul kaca menyatu'],
    ];

    $fontOptions = [
        'plus_jakarta' => 'Plus Jakarta Sans',
        'inter' => 'Inter Modern',
        'poppins' => 'Poppins',
        'playfair' => 'Playfair Editorial',
    ];

    $settingsSubTabs = [
        'profile' => ['label' => 'Profil & Media', 'icon' => 'user-circle-2'],
        'theme' => ['label' => 'Tema & Latar', 'icon' => 'palette'],
        'style' => ['label' => 'Gaya & Layout', 'icon' => 'layout-grid'],
        'security' => ['label' => 'Keamanan (PIN)', 'icon' => 'lock'],
    ];
@endphp

{{-- 4 Sub-Tab Pill Bar for Clean, Zero-Clutter Customization --}}
<div class="p-1.5 rounded-2xl bg-slate-100 border border-slate-200/80 grid grid-cols-2 sm:grid-cols-4 gap-1.5">
    @foreach ($settingsSubTabs as $stKey => $stMeta)
        @php $isStActive = $defaultSubTab === $stKey; @endphp
        <button type="button" data-settings-subtab="{{ $stKey }}"
            onclick="switchSettingsSubTab('{{ $stKey }}')"
            class="flex items-center justify-center gap-1.5 px-2.5 py-2 rounded-xl text-[11px] font-extrabold transition-all cursor-pointer {{ $isStActive ? 'bg-white text-gray-900 shadow-xs ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-800 hover:bg-white/60' }}">
            <i data-lucide="{{ $stMeta['icon'] }}" class="w-3.5 h-3.5 {{ $isStActive ? 'text-[#FF4D00]' : '' }}"></i>
            <span class="truncate">{{ $stMeta['label'] }}</span>
        </button>
    @endforeach
</div>

{{-- ==================== SUB-TAB 1: PROFIL & MEDIA ==================== --}}
<div id="subPanelProfile" class="{{ $defaultSubTab === 'profile' ? '' : 'hidden' }} space-y-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Judul Halaman <span class="text-rose-500">*</span></label>
            <input type="text" name="title" id="builderTitleInput" required
                value="{{ old('title', $page->title) }}"
                placeholder="Contoh: Portal Layanan FEB UNJ"
                oninput="syncSlugIfCreate(); updateLivePreview();"
                class="w-full px-3.5 py-2.5 text-xs font-semibold bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00] focus:bg-white">
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-700 mb-1">Slug URL Publik <span class="text-rose-500">*</span></label>
            <div class="flex items-center rounded-xl border border-gray-200 bg-gray-50 overflow-hidden focus-within:border-[#FF4D00] focus-within:bg-white">
                <span class="px-2.5 py-2.5 text-[11px] font-mono text-gray-500 bg-gray-100 border-r border-gray-200">/l/</span>
                <input type="text" name="slug" id="builderSlugInput" required
                    value="{{ old('slug', $page->slug) }}"
                    placeholder="layanan-feb-unj"
                    oninput="this.dataset.manual='1'; this.value=this.value.toLowerCase().replace(/[^a-z0-9-]/g,'-');"
                    class="w-full px-3 py-2.5 text-xs font-mono font-bold text-gray-900 bg-transparent focus:outline-none">
            </div>
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi Singkat (Bio)</label>
        <textarea name="bio" id="builderBioInput" rows="2"
            oninput="updateLivePreview()"
            placeholder="Pusat formulir resmi, panduan mahasiswa, dan tautan layanan FEB UNJ."
            class="w-full px-3.5 py-2 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00] focus:bg-white">{{ old('bio', $page->bio) }}</textarea>
    </div>

    {{-- Avatar + Bentuk Avatar --}}
    <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-200/80 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <img id="builderAvatarPreview" src="{{ $page->avatar_url }}" alt="Avatar"
                    class="w-12 h-12 rounded-2xl object-contain border border-gray-200 bg-white p-1">
                <div>
                    <p class="text-xs font-bold text-gray-800">Logo / Foto Profil Halaman</p>
                    <p class="text-[10.5px] text-gray-500">Default Logo UNJ. Maks. 2 MB (PNG/JPG/WebP).</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <label class="px-3 py-1.5 rounded-xl bg-white hover:bg-gray-100 border border-gray-200 text-xs font-bold text-gray-700 cursor-pointer">
                    <span>Upload Foto</span>
                    <input type="file" name="avatar" accept="image/*" class="hidden" onchange="previewBuilderAvatar(this.files[0])">
                </label>
                @if ($isEdit && $page->avatar_path)
                    <label class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-bold cursor-pointer">
                        <input type="checkbox" name="remove_avatar" value="1" class="rounded text-rose-600">
                        <span>Pakai Logo UNJ</span>
                    </label>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-gray-200/70">
            <span class="text-[11px] font-bold text-gray-600">Bentuk Bingkai Avatar</span>
            <div class="flex items-center gap-1.5">
                @foreach ($avatarShapes as $sKey => $sMeta)
                    <label class="cursor-pointer">
                        <input type="radio" name="appearance[avatar_shape]" value="{{ $sKey }}" class="sr-only peer"
                            {{ $curAvatarShape === $sKey ? 'checked' : '' }}
                            onchange="updateLivePreview()">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-gray-200 bg-white text-[11px] font-bold text-gray-600 peer-checked:border-[#FF4D00] peer-checked:bg-orange-50 peer-checked:text-[#FF4D00] transition-all">
                            <span class="w-3 h-3 border-2 border-current {{ $sMeta['cls'] }}"></span>
                            {{ $sMeta['label'] }}
                        </span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Cover Banner Upload --}}
    <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-200/80 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <img id="builderCoverPreview" src="{{ $page->cover_url ?? '' }}" alt="Cover Banner"
                class="{{ $page->cover_url ? '' : 'hidden' }} w-20 h-12 rounded-xl object-cover border border-gray-200 bg-white">
            <div id="builderCoverPlaceholder" class="{{ $page->cover_url ? 'hidden' : '' }} w-20 h-12 rounded-xl border border-dashed border-gray-300 bg-white flex items-center justify-center text-gray-400">
                <i data-lucide="image" class="w-4 h-4"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-800">Cover Banner Opsional (Event)</p>
                <p class="text-[10.5px] text-gray-500">Banner hero di bagian atas halaman (Wisuda, Seminar, Gedung). Maks. 3 MB.</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <label class="px-3 py-1.5 rounded-xl bg-white hover:bg-gray-100 border border-gray-200 text-xs font-bold text-gray-700 cursor-pointer">
                <span>Upload Banner</span>
                <input type="file" name="cover" accept="image/*" class="hidden" onchange="previewBuilderCover(this.files[0])">
            </label>
            @if ($isEdit && $page->cover_path)
                <label class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-bold cursor-pointer">
                    <input type="checkbox" name="remove_cover" value="1" onchange="toggleRemoveCoverPreview(this.checked)" class="rounded text-rose-600">
                    <span>Hapus Banner</span>
                </label>
            @endif
        </div>
    </div>

    {{-- Custom Footer Text --}}
    <div>
        <label class="block text-xs font-bold text-gray-700 mb-1">Teks Footer Bawah Halaman</label>
        <input type="text" name="appearance[footer_text]" id="builderFooterInput" maxlength="120"
            value="{{ $curFooterText }}"
            oninput="updateLivePreview()"
            placeholder="Fakultas Ekonomi dan Bisnis • Universitas Negeri Jakarta"
            class="w-full px-3.5 py-2.5 text-xs bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00] focus:bg-white">
    </div>
</div>

{{-- ==================== SUB-TAB 2: TEMA & LATAR ==================== --}}
<div id="subPanelTheme" class="{{ $defaultSubTab === 'theme' ? '' : 'hidden' }} space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <label class="block text-xs font-bold text-gray-800">Pilih Tema Kurasi (8 Preset)</label>
            <p class="text-[11px] text-gray-500">Pilih palet tema instan lalu sesuaikan warna aksen jika perlu.</p>
        </div>
        <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-gray-50 border border-gray-200">
            <span class="text-[11px] font-bold text-gray-600">Warna Aksen:</span>
            <input type="color" name="accent_color" id="builderAccentInput"
                value="{{ old('accent_color', $page->accent_color ?: '#FF4D00') }}"
                oninput="updateLivePreview()"
                class="w-7 h-7 rounded-lg border border-gray-200 cursor-pointer">
            <span id="builderAccentHex" class="text-[11px] font-mono font-bold text-gray-700">{{ old('accent_color', $page->accent_color ?: '#FF4D00') }}</span>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
        @foreach ($themes as $tKey => $tMeta)
            <label class="cursor-pointer">
                <input type="radio" name="theme" value="{{ $tKey }}" class="sr-only peer"
                    {{ old('theme', $page->theme) === $tKey ? 'checked' : '' }}
                    onchange="onThemeRadioChange('{{ $tKey }}', '{{ $tMeta['accent'] }}')">
                <div class="p-2.5 rounded-xl border border-gray-200 peer-checked:border-[#FF4D00] peer-checked:ring-2 peer-checked:ring-orange-500/20 bg-white transition-all hover:border-gray-300">
                    <div class="h-8 rounded-lg bg-gradient-to-br {{ $tMeta['preview_bg'] }} border border-black/5 mb-1.5 flex items-end justify-end p-1">
                        <span class="w-2.5 h-2.5 rounded-full ring-1 ring-white/80" style="background-color: {{ $tMeta['accent'] }};"></span>
                    </div>
                    <p class="text-[11px] font-extrabold text-gray-900 truncate">{{ $tMeta['name'] }}</p>
                    <p class="text-[10px] text-gray-400 truncate">{{ $tMeta['desc'] }}</p>
                </div>
            </label>
        @endforeach
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
        <div class="space-y-2.5">
            <label class="block text-[11px] font-extrabold text-gray-700">Mode Warna Latar Belakang</label>
            <div class="grid grid-cols-3 gap-1.5">
                @foreach (['theme' => 'Ikuti Tema', 'custom_gradient' => 'Gradasi', 'custom_solid' => 'Solid'] as $bmKey => $bmLbl)
                    <label class="cursor-pointer">
                        <input type="radio" name="appearance[bg_mode]" value="{{ $bmKey }}" class="sr-only peer"
                            {{ $curBgMode === $bmKey ? 'checked' : '' }}
                            onchange="toggleCustomBgPickers(); updateLivePreview();">
                        <span class="block text-center py-1.5 px-2 rounded-lg border border-gray-200 bg-white text-[11px] font-bold text-gray-600 peer-checked:border-[#FF4D00] peer-checked:bg-orange-50 peer-checked:text-[#FF4D00]">
                            {{ $bmLbl }}
                        </span>
                    </label>
                @endforeach
            </div>

            <div id="customBgColorsWrap" class="{{ $curBgMode === 'theme' ? 'hidden' : '' }} flex flex-wrap items-center gap-3 pt-1">
                <label class="flex items-center gap-1.5 text-[11px] font-bold text-gray-700">
                    <input type="color" name="appearance[bg_color_1]" id="bgColor1Input" value="{{ $curBgColor1 }}"
                        oninput="updateLivePreview()" class="w-8 h-8 rounded-lg border border-gray-200 cursor-pointer">
                    <span>Warna 1</span>
                </label>
                <label id="bgColor2Wrap" class="{{ $curBgMode === 'custom_gradient' ? '' : 'hidden' }} flex items-center gap-1.5 text-[11px] font-bold text-gray-700">
                    <input type="color" name="appearance[bg_color_2]" id="bgColor2Input" value="{{ $curBgColor2 }}"
                        oninput="updateLivePreview()" class="w-8 h-8 rounded-lg border border-gray-200 cursor-pointer">
                    <span>Warna 2</span>
                </label>
            </div>
        </div>

        <div class="space-y-2">
            <label class="block text-[11px] font-extrabold text-gray-700">Pola / Tekstur Latar</label>
            <div class="grid grid-cols-2 gap-1.5">
                @foreach ($bgPatterns as $patKey => $patMeta)
                    <label class="cursor-pointer">
                        <input type="radio" name="appearance[bg_pattern]" value="{{ $patKey }}" class="sr-only peer"
                            {{ $curBgPattern === $patKey ? 'checked' : '' }}
                            onchange="updateLivePreview()">
                        <span class="flex items-center gap-1.5 py-1.5 px-2.5 rounded-lg border border-gray-200 bg-white text-[11px] font-bold text-gray-600 peer-checked:border-[#FF4D00] peer-checked:bg-orange-50 peer-checked:text-[#FF4D00]">
                            <i data-lucide="{{ $patMeta['icon'] }}" class="w-3.5 h-3.5"></i>
                            <span>{{ $patMeta['label'] }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ==================== SUB-TAB 3: GAYA & LAYOUT ==================== --}}
<div id="subPanelStyle" class="{{ $defaultSubTab === 'style' ? '' : 'hidden' }} space-y-4">
    {{-- 5 Button Styles --}}
    <div class="space-y-2">
        <label class="block text-xs font-bold text-gray-700">Bentuk &amp; Gaya Kartu Tautan</label>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
            @foreach ($buttonStyles as $bsKey => $bsMeta)
                <label class="cursor-pointer">
                    <input type="radio" name="appearance[button_style]" value="{{ $bsKey }}" class="sr-only peer"
                        {{ $curButtonStyle === $bsKey ? 'checked' : '' }}
                        onchange="updateLivePreview()">
                    <div class="p-2.5 rounded-xl border border-gray-200 peer-checked:border-[#FF4D00] peer-checked:ring-2 peer-checked:ring-orange-500/20 bg-white text-center space-y-1.5 transition-all">
                        <div class="h-5 w-full {{ $bsMeta['preview'] }}"></div>
                        <p class="text-[11px] font-extrabold text-gray-900 truncate">{{ $bsMeta['name'] }}</p>
                        <p class="text-[9.5px] text-gray-400 truncate">{{ $bsMeta['desc'] }}</p>
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    {{-- 5 Social Bar Templates --}}
    <div class="space-y-2">
        <label class="block text-xs font-bold text-gray-700">Template Bar Ikon Sosmed</label>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
            @foreach ($socialStyles as $ssKey => $ssMeta)
                <label class="cursor-pointer">
                    <input type="radio" name="appearance[social_style]" value="{{ $ssKey }}" class="sr-only peer"
                        {{ $curSocialStyle === $ssKey ? 'checked' : '' }}
                        onchange="updateLivePreview()">
                    <div class="p-2.5 rounded-xl border border-gray-200 peer-checked:border-[#FF4D00] peer-checked:ring-2 peer-checked:ring-orange-500/20 bg-white text-center space-y-1 transition-all">
                        <p class="text-[11px] font-extrabold text-gray-900 truncate">{{ $ssMeta['name'] }}</p>
                        <p class="text-[9.5px] text-gray-400 truncate">{{ $ssMeta['desc'] }}</p>
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    {{-- Layout Mode, Font Family & Toggles --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start pt-1">
        <div>
            <label class="block text-[11px] font-bold text-gray-600 mb-1">Susunan Kolom Tautan</label>
            <div class="grid grid-cols-2 gap-1.5">
                <label class="cursor-pointer">
                    <input type="radio" name="appearance[layout_mode]" value="list" class="sr-only peer"
                        {{ $curLayoutMode === 'list' ? 'checked' : '' }}
                        onchange="updateLivePreview()">
                    <span class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl border border-gray-200 bg-gray-50 text-xs font-bold text-gray-600 peer-checked:border-[#FF4D00] peer-checked:bg-orange-50 peer-checked:text-[#FF4D00]">
                        <i data-lucide="rows-3" class="w-4 h-4"></i>
                        <span>List 1 Kolom</span>
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="appearance[layout_mode]" value="grid_2" class="sr-only peer"
                        {{ $curLayoutMode === 'grid_2' ? 'checked' : '' }}
                        onchange="updateLivePreview()">
                    <span class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl border border-gray-200 bg-gray-50 text-xs font-bold text-gray-600 peer-checked:border-[#FF4D00] peer-checked:bg-orange-50 peer-checked:text-[#FF4D00]">
                        <i data-lucide="layout-grid" class="w-4 h-4"></i>
                        <span>Grid 2 Kolom</span>
                    </span>
                </label>
            </div>
        </div>

        <div>
            <label class="block text-[11px] font-bold text-gray-600 mb-1">Gaya Huruf (Font)</label>
            <select name="appearance[font_family]" id="builderFontSelect" onchange="updateLivePreview()"
                class="w-full px-3 py-2.5 text-xs font-bold bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:border-[#FF4D00]">
                @foreach ($fontOptions as $fKey => $fLbl)
                    <option value="{{ $fKey }}" {{ $curFontFamily === $fKey ? 'selected' : '' }}>{{ $fLbl }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Quick Switches --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 pt-1">
        <label class="flex items-center gap-2 p-2.5 rounded-xl bg-gray-50 border border-gray-200/80 cursor-pointer" title="Tampilkan centang resmi UNJ di avatar">
            <input type="checkbox" name="show_verified_badge" id="builderVerifiedToggle" value="1"
                {{ old('show_verified_badge', $page->show_verified_badge) ? 'checked' : '' }}
                onchange="updateLivePreview()"
                class="w-4 h-4 text-[#FF4D00] rounded border-gray-300">
            <div>
                <span class="block text-xs font-bold text-gray-800">Badge Resmi</span>
                <span class="block text-[10px] text-gray-400">Centang di avatar</span>
            </div>
        </label>

        <label class="flex items-center gap-2 p-2.5 rounded-xl bg-gray-50 border border-gray-200/80 cursor-pointer" title="Tampilkan tombol Bagikan di halaman publik">
            <input type="hidden" name="appearance[show_share_button]" value="0">
            <input type="checkbox" name="appearance[show_share_button]" id="builderShareToggle" value="1"
                {{ $curShowShare ? 'checked' : '' }}
                onchange="updateLivePreview()"
                class="w-4 h-4 text-[#FF4D00] rounded border-gray-300">
            <div>
                <span class="block text-xs font-bold text-gray-800">Tombol Bagikan</span>
                <span class="block text-[10px] text-gray-400">Share ke WA / Link</span>
            </div>
        </label>

        <label class="flex items-center gap-2 p-2.5 rounded-xl bg-gray-50 border border-gray-200/80 cursor-pointer" title="Aktifkan/nonaktifkan akses publik halaman">
            <input type="checkbox" name="is_active" value="1"
                {{ old('is_active', $page->is_active ?? true) ? 'checked' : '' }}
                class="w-4 h-4 text-emerald-600 rounded border-gray-300">
            <div>
                <span class="block text-xs font-bold text-gray-800">Halaman Aktif</span>
                <span class="block text-[10px] text-gray-400">Bisa diakses publik</span>
            </div>
        </label>
    </div>
</div>

{{-- ==================== SUB-TAB 4: KEAMANAN (PIN) ==================== --}}
<div id="subPanelSecurity" class="{{ $defaultSubTab === 'security' ? '' : 'hidden' }} space-y-4">
    <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200/80 space-y-3">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <i data-lucide="lock" class="w-4 h-4 text-amber-700"></i>
                <span class="text-xs font-extrabold text-amber-950">Proteksi PIN Opsional (Khusus Halaman Internal)</span>
            </div>
            @if ($isEdit)
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $page->hasPin() ? 'bg-amber-200 text-amber-900' : 'bg-white text-gray-500 border border-gray-200' }}">
                    {{ $page->hasPin() ? 'PIN Aktif' : 'Terbuka Publik' }}
                </span>
            @endif
        </div>

        <p class="text-[11px] text-amber-900/80 leading-relaxed">
            Gunakan fitur ini bila halaman tautan ditujukan khusus internal dosen, tendik, atau panitia tertentu. Pengunjung wajib memasukkan PIN 4&ndash;6 digit sebelum daftar tautan ditampilkan.
        </p>

        @if (!$isEdit)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center pt-1">
                <label class="flex items-center gap-2 text-xs font-semibold text-amber-900 cursor-pointer">
                    <input type="checkbox" name="pin_enabled" id="createPinEnabled" value="1"
                        {{ old('pin_enabled') ? 'checked' : '' }}
                        onchange="document.getElementById('createPinInput').disabled = !this.checked;"
                        class="w-4 h-4 rounded text-amber-600">
                    <span>Kunci halaman dengan PIN 4&ndash;6 digit</span>
                </label>
                <input type="password" name="pin_code" id="createPinInput" inputmode="numeric" maxlength="6"
                    {{ old('pin_enabled') ? '' : 'disabled' }}
                    placeholder="Contoh: 196401 (4–6 angka)"
                    class="px-3 py-2 text-xs font-mono bg-white disabled:bg-gray-100 border border-amber-200 rounded-xl">
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 items-center pt-1">
                <select name="pin_action" id="editPinAction" onchange="toggleEditPinField()"
                    class="px-3 py-2 text-xs font-bold bg-white border border-amber-200 rounded-xl text-gray-800">
                    <option value="keep">{{ $page->hasPin() ? 'Pertahankan PIN saat ini' : 'Tetap tanpa PIN (Publik)' }}</option>
                    <option value="set">{{ $page->hasPin() ? 'Ganti dengan PIN baru (4–6 digit)' : 'Aktifkan PIN baru (4–6 digit)' }}</option>
                    @if ($page->hasPin())
                        <option value="remove">Hapus proteksi PIN (Buka ke Publik)</option>
                    @endif
                </select>
                <input type="password" name="pin_code" id="editPinInput" inputmode="numeric" maxlength="6" disabled
                    placeholder="Masukkan PIN baru (4–6 angka)"
                    class="px-3 py-2 text-xs font-mono bg-white disabled:bg-gray-100 border border-amber-200 rounded-xl">
            </div>
        @endif
    </div>
</div>

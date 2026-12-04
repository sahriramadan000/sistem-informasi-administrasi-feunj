<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->title }} - FEB UNJ</title>
    <link rel="icon" type="image/png" href="{{ asset('logo-unj.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @php
        $theme = $page->theme ?: 'unj_official';
        $accent = $page->accent_color ?: '#FF4D00';
        $app = $page->appearance_config;
        $metaDesc = $page->bio ?: 'Portal tautan resmi Fakultas Ekonomi dan Bisnis Universitas Negeri Jakarta.';
        $ogImage = $page->cover_url ?: $page->avatar_url;

        $hexLum = function (string $hex): float {
            $hex = ltrim($hex, '#');
            if (strlen($hex) !== 6) return 255.0;
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
            return (0.299 * $r) + (0.587 * $g) + (0.114 * $b);
        };

        $hexToRgba = function (string $hex, float $alpha): string {
            $hex = ltrim($hex, '#');
            if (strlen($hex) !== 6) return "rgba(255,77,0,{$alpha})";
            $r = hexdec(substr($hex, 0, 2));
            $g = hexdec(substr($hex, 2, 2));
            $b = hexdec(substr($hex, 4, 2));
            return "rgba({$r},{$g},{$b},{$alpha})";
        };

        $bgMode = $app['bg_mode'] ?? 'theme';
        $bgClasses = '';
        $bgInlineStyle = '';

        if ($bgMode === 'custom_gradient') {
            $c1 = $app['bg_color_1'] ?? '#FFF7ED';
            $c2 = $app['bg_color_2'] ?? '#FFEDD5';
            $isDark = (($hexLum($c1) + $hexLum($c2)) / 2) < 145;
            $bgClasses = $isDark ? 'text-white' : 'text-slate-900';
            $bgInlineStyle = "background: linear-gradient(135deg, {$c1} 0%, {$c2} 100%);";
        } elseif ($bgMode === 'custom_solid') {
            $c1 = $app['bg_color_1'] ?? '#FFF7ED';
            $isDark = $hexLum($c1) < 145;
            $bgClasses = $isDark ? 'text-white' : 'text-slate-900';
            $bgInlineStyle = "background-color: {$c1};";
        } else {
            $isDark = in_array($theme, ['unj_official', 'dark_minimal', 'ocean_breeze', 'royal_violet'], true);
            $bgClasses = match ($theme) {
                'unj_official' => 'bg-gradient-to-br from-emerald-950 via-emerald-900 to-teal-950 text-white',
                'dark_minimal' => 'bg-gradient-to-br from-slate-950 via-zinc-900 to-slate-900 text-white',
                'ocean_breeze' => 'bg-gradient-to-br from-cyan-950 via-sky-900 to-blue-950 text-white',
                'royal_violet' => 'bg-gradient-to-br from-indigo-950 via-violet-900 to-purple-950 text-white',
                'academic_clean' => 'bg-gradient-to-br from-slate-50 via-blue-50/70 to-indigo-50 text-slate-900',
                'bento_cream' => 'bg-gradient-to-br from-stone-100 via-amber-50/60 to-stone-50 text-stone-900',
                'sunset_glow' => 'bg-gradient-to-br from-rose-50 via-pink-50/70 to-orange-50 text-slate-900',
                default => 'bg-gradient-to-br from-orange-50 via-amber-50/70 to-white text-slate-900',
            };
        }

        $bgPattern = $app['bg_pattern'] ?? 'mesh';
        $patternStyle = '';
        if ($bgPattern === 'dots') {
            $dotCol = $isDark ? 'rgba(255,255,255,0.12)' : 'rgba(15,23,42,0.09)';
            $patternStyle = "background-image: radial-gradient({$dotCol} 1.25px, transparent 1.25px); background-size: 22px 22px;";
        } elseif ($bgPattern === 'grid') {
            $gridCol = $isDark ? 'rgba(255,255,255,0.07)' : 'rgba(15,23,42,0.06)';
            $patternStyle = "background-image: linear-gradient(to right, {$gridCol} 1px, transparent 1px), linear-gradient(to bottom, {$gridCol} 1px, transparent 1px); background-size: 28px 28px;";
        }

        $fontKey = $app['font_family'] ?? 'plus_jakarta';
        $bodyFontCss = match ($fontKey) {
            'inter' => "'Inter', sans-serif",
            'poppins' => "'Poppins', sans-serif",
            'playfair' => "'Inter', sans-serif",
            default => "'Plus Jakarta Sans', sans-serif",
        };
        $headingFontCss = $fontKey === 'playfair' ? "'Playfair Display', serif" : $bodyFontCss;

        $avatarShapeClass = match ($app['avatar_shape'] ?? 'circle') {
            'squircle' => 'rounded-3xl',
            'rounded' => 'rounded-xl',
            default => 'rounded-full',
        };
        $isDefaultLogo = empty($page->avatar_path);

        $buttonStyle = $app['button_style'] ?? 'soft_card';
        $btnRadiusClass = $buttonStyle === 'pill' ? 'rounded-full' : ($buttonStyle === 'brutal' ? 'rounded-xl' : 'rounded-2xl');

        $baseCardClass = match ($buttonStyle) {
            'glass' => ($isDark
                ? 'bg-white/12 hover:bg-white/18 border border-white/25 text-white backdrop-blur-xl shadow-lg shadow-black/10'
                : 'bg-white/65 hover:bg-white/85 border border-white/80 text-slate-900 backdrop-blur-xl shadow-sm'),
            'outline' => ($isDark
                ? 'bg-transparent hover:bg-white/10 border-2 border-white/35 text-white'
                : 'bg-transparent hover:bg-white/70 border-2 border-slate-300 text-slate-900'),
            'brutal' => ($isDark
                ? 'bg-slate-900/95 hover:bg-slate-800 border-2 border-white text-white shadow-[4px_4px_0_0_rgba(255,255,255,0.9)]'
                : 'bg-white hover:bg-amber-50 border-2 border-slate-900 text-slate-900 shadow-[4px_4px_0_0_rgba(15,23,42,0.9)]'),
            default => ($isDark
                ? 'bg-white/10 hover:bg-white/16 border border-white/15 text-white backdrop-blur-md shadow-sm'
                : 'bg-white hover:bg-white border border-slate-200/90 text-slate-900 shadow-xs hover:shadow-md'),
        };

        $noticeClasses = $isDark
            ? 'bg-white/10 border border-white/15 text-white backdrop-blur-md'
            : 'bg-white/95 border border-slate-200/90 text-slate-900 shadow-xs';

        $shareBtnClasses = $page->cover_url
            ? 'bg-slate-950/55 hover:bg-slate-950/75 border border-white/25 text-white backdrop-blur-md shadow-md'
            : ($isDark
                ? 'bg-white/12 hover:bg-white/20 border border-white/20 text-white backdrop-blur-md'
                : 'bg-white/90 hover:bg-white border border-slate-200 text-slate-700 shadow-xs backdrop-blur-md');

        $isGrid2 = ($app['layout_mode'] ?? 'list') === 'grid_2';
        $socialStyle = $app['social_style'] ?? 'icon_squircle';
        $footerText = $app['footer_text'] ?? 'Fakultas Ekonomi dan Bisnis • Universitas Negeri Jakarta';
        $showShareBtn = $app['show_share_button'] ?? true;

        $buildCardStyleVars = function (string $variant, string $itemColor) use ($baseCardClass, $isDark, $hexToRgba) {
            $cardCls = $baseCardClass;
            $cardInline = '';
            $iconInline = "background-color: {$itemColor}; color: #ffffff;";
            $badgeInline = $isDark
                ? "background-color: {$hexToRgba($itemColor, 0.28)}; border: 1px solid {$hexToRgba($itemColor, 0.55)}; color: rgba(255,255,255,0.95);"
                : "background-color: {$hexToRgba($itemColor, 0.14)}; color: {$itemColor};";
            $isFeatured = $variant === 'featured';

            if ($isFeatured) {
                $cardCls = 'border border-white/20 text-white shadow-lg';
                $cardInline = "background: linear-gradient(135deg, {$itemColor} 0%, {$hexToRgba($itemColor, 0.86)} 100%); box-shadow: 0 10px 24px -8px {$hexToRgba($itemColor, 0.55)};";
                $iconInline = 'background-color: rgba(255,255,255,0.22); color: #ffffff;';
                $badgeInline = 'background-color: rgba(255,255,255,0.24); color: #ffffff;';
            } elseif ($variant === 'soft') {
                $cardCls = $isDark ? 'border text-white backdrop-blur-md' : 'border text-slate-900 shadow-xs';
                $cardInline = "background-color: {$hexToRgba($itemColor, $isDark ? 0.22 : 0.10)}; border-color: {$hexToRgba($itemColor, $isDark ? 0.45 : 0.30)};";
            } elseif ($variant === 'outline') {
                $cardCls = ($isDark ? 'bg-transparent hover:bg-white/10 text-white' : 'bg-white/40 hover:bg-white text-slate-900') . ' border-2';
                $cardInline = "border-color: {$itemColor};";
            }

            return compact('cardCls', 'cardInline', 'iconInline', 'badgeInline', 'isFeatured');
        };
    @endphp
    <meta name="description" content="{{ $metaDesc }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="SIADMIN FEB UNJ">
    <meta property="og:title" content="{{ $page->title }} - FEB UNJ">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ $page->public_url }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="{{ $page->cover_url ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $page->title }} - FEB UNJ">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <style>
        body { font-family: {!! $bodyFontCss !!}; }
        .lh-heading { font-family: {!! $headingFontCss !!}; }
        .link-btn-card { transition: transform 0.18s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.18s ease, background-color 0.18s ease; }
        .link-btn-card:hover { transform: translateY(-2px); }
        .link-btn-card:active { transform: translateY(0px) scale(0.99); }
        @keyframes lhShimmer {
            0% { transform: translateX(-120%) skewX(-18deg); }
            100% { transform: translateX(220%) skewX(-18deg); }
        }
        .lh-anim-shimmer { position: relative; overflow: hidden; }
        .lh-anim-shimmer::after {
            content: '';
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.28), transparent);
            animation: lhShimmer 3.2s infinite ease-in-out;
            pointer-events: none;
        }
        @keyframes lhPulseRing {
            0%, 100% { box-shadow: 0 0 0 0 rgba(255, 77, 0, 0.32); }
            50% { box-shadow: 0 0 0 6px rgba(255, 77, 0, 0); }
        }
        .lh-anim-pulse { animation: lhPulseRing 2.4s infinite; }
        @keyframes lhSlideIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .lh-drilldown-enter {
            animation: lhSlideIn 0.24s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
    </style>
</head>
<body class="min-h-screen {{ $bgClasses }} flex flex-col items-center justify-between py-8 sm:py-10 px-4 relative overflow-x-hidden" style="{{ $bgInlineStyle }}">
    {{-- Pattern / Mesh Layer --}}
    @if ($bgPattern === 'mesh')
        <div class="fixed -top-28 -right-24 w-96 h-96 rounded-full opacity-25 blur-3xl pointer-events-none" style="background: {{ $accent }};"></div>
        <div class="fixed -bottom-28 -left-24 w-80 h-80 rounded-full opacity-20 blur-3xl pointer-events-none" style="background: {{ $accent }};"></div>
    @elseif ($patternStyle !== '')
        <div class="fixed inset-0 pointer-events-none" style="{{ $patternStyle }}"></div>
    @endif

    <main class="w-full max-w-[480px] mx-auto space-y-6 relative z-10">
        {{-- Top Share Action when NO Cover Banner --}}
        @if (!$page->cover_url && $showShareBtn)
            <div class="flex justify-end -mb-3">
                <button type="button" onclick="sharePublicLinkHub()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold transition-all cursor-pointer {{ $shareBtnClasses }}"
                    title="Bagikan halaman ini">
                    <i data-lucide="share-2" class="w-3.5 h-3.5"></i>
                    <span>Bagikan</span>
                </button>
            </div>
        @endif

        {{-- Profile Header (+ Integrated Cover Banner Hero) --}}
        <header class="text-center space-y-3">
            @if ($page->cover_url)
                <div class="relative h-40 sm:h-48 w-full rounded-3xl overflow-hidden shadow-xl border {{ $isDark ? 'border-white/15' : 'border-white/90' }}">
                    <img src="{{ $page->cover_url }}" alt="Banner {{ $page->title }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/15 pointer-events-none"></div>

                    @if ($showShareBtn)
                        <button type="button" onclick="sharePublicLinkHub()"
                            class="absolute top-3 right-3 z-20 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold transition-all cursor-pointer {{ $shareBtnClasses }}"
                            title="Bagikan halaman ini">
                            <i data-lucide="share-2" class="w-3.5 h-3.5"></i>
                            <span>Bagikan</span>
                        </button>
                    @endif
                </div>
            @endif

            <div class="relative inline-block {{ $page->cover_url ? '-mt-14 z-10' : '' }}">
                <div class="w-24 h-24 {{ $avatarShapeClass }} mx-auto shadow-xl ring-4 overflow-hidden {{ $isDark ? 'ring-white/25 bg-white' : 'ring-white bg-white' }} {{ $isDefaultLogo ? 'p-2 flex items-center justify-center' : '' }}">
                    <img src="{{ $page->avatar_url }}" alt="{{ $page->title }}"
                        class="w-full h-full {{ $isDefaultLogo ? 'object-contain' : 'object-cover' }}">
                </div>
                @if ($page->show_verified_badge)
                    <span class="absolute -bottom-0.5 -right-0.5 w-7 h-7 rounded-full flex items-center justify-center text-white shadow-md ring-2 {{ $isDark ? 'ring-slate-900' : 'ring-white' }}"
                        style="background-color: {{ $accent }};" title="Resmi FEB UNJ">
                        <i data-lucide="badge-check" class="w-4 h-4"></i>
                    </span>
                @endif
            </div>

            <div class="space-y-1.5 px-2">
                <h1 class="lh-heading text-xl sm:text-2xl font-extrabold tracking-tight">{{ $page->title }}</h1>
                @if ($page->bio)
                    <p class="text-xs sm:text-[13.5px] leading-relaxed {{ $isDark ? 'text-white/80' : 'text-slate-600' }} max-w-md mx-auto">
                        {{ $page->bio }}
                    </p>
                @endif
            </div>
        </header>

        @if ($isLocked)
            {{-- PIN Lock Screen --}}
            <section class="rounded-3xl p-6 sm:p-7 space-y-5 {{ $isDark ? 'bg-white/10 border border-white/15 backdrop-blur-lg' : 'bg-white border border-slate-200 shadow-xl' }}">
                <div class="text-center space-y-2">
                    <div class="w-12 h-12 rounded-2xl mx-auto flex items-center justify-center text-white shadow-sm" style="background-color: {{ $accent }};">
                        <i data-lucide="lock" class="w-5 h-5"></i>
                    </div>
                    <h2 class="lh-heading text-base font-extrabold">Halaman Terproteksi PIN</h2>
                    <p class="text-xs {{ $isDark ? 'text-white/75' : 'text-slate-500' }}">
                        Masukkan PIN 4&ndash;6 digit yang diberikan oleh pengelola untuk melihat daftar tautan.
                    </p>
                </div>

                @if ($errors->has('pin'))
                    <div class="p-3 rounded-xl bg-rose-500/20 border border-rose-400/50 text-xs font-semibold text-center {{ $isDark ? 'text-rose-100' : 'text-rose-700 bg-rose-50' }}">
                        {{ $errors->first('pin') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('link-hub.public.unlock', $page->slug) }}" class="space-y-3">
                    @csrf
                    <input type="password" name="pin" inputmode="numeric" pattern="[0-9]{4,6}" maxlength="6" required autofocus
                        placeholder="Masukkan PIN (4–6 angka)"
                        class="w-full px-4 py-3 text-center text-base font-mono font-bold tracking-[0.35em] rounded-2xl focus:outline-none {{ $isDark ? 'bg-white/15 border border-white/25 text-white placeholder-white/50' : 'bg-slate-50 border border-slate-300 text-slate-900' }}">
                    <button type="submit"
                        class="w-full py-3 rounded-2xl text-white text-xs font-extrabold tracking-wide shadow-md hover:opacity-95 transition-opacity cursor-pointer"
                        style="background-color: {{ $accent }};">
                        Buka Halaman Tautan
                    </button>
                </form>
            </section>
        @else
            @php
                $socialItems = $visibleItems->where('type', 'social');
                $topBodyItems = $visibleItems->whereNull('parent_id')->where('type', '!=', 'social')->values();
                $childrenByParent = $visibleItems->whereNotNull('parent_id')->groupBy('parent_id');
                $searchableCount = $visibleItems->whereIn('type', ['link', 'notice'])->count();
            @endphp

            <div id="publicMainView" class="space-y-6">

            {{-- 5 Social Bar Templates --}}
            @if ($socialItems->isNotEmpty())
                <div class="{{ $socialStyle === 'dock_floating' ? 'flex justify-center' : '' }}">
                    <div class="{{ $socialStyle === 'dock_floating'
                        ? 'inline-flex flex-wrap items-center justify-center gap-2 px-4 py-2 rounded-full border shadow-md ' . ($isDark ? 'bg-white/12 border-white/20 backdrop-blur-xl' : 'bg-white/85 border-slate-200/90 backdrop-blur-xl')
                        : 'flex flex-wrap items-center justify-center gap-2.5' }}">
                        @foreach ($socialItems as $soc)
                            @php
                                $socCustom = $soc->style_config['custom_color'] ?: null;
                                $socColor = $socCustom ?: $accent;
                            @endphp

                            @if ($socialStyle === 'pill_labeled')
                                <a href="{{ route('link-hub.public.go', ['slug' => $page->slug, 'linkItem' => $soc]) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="link-btn-card inline-flex items-center gap-2 px-3.5 py-2 rounded-full {{ $baseCardClass }} text-xs font-bold"
                                    @if ($socCustom) style="border-color: {{ $socCustom }}; color: {{ $socCustom }};" @endif
                                    title="{{ $soc->label }}">
                                    @include('link_hub._icon', ['icon' => $soc->icon ?: 'globe', 'class' => 'w-4 h-4'])
                                    <span>{{ $soc->label }}</span>
                                </a>
                            @elseif ($socialStyle === 'brand_filled')
                                <a href="{{ route('link-hub.public.go', ['slug' => $page->slug, 'linkItem' => $soc]) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="link-btn-card w-11 h-11 rounded-2xl flex items-center justify-center text-white shadow-md"
                                    style="background-color: {{ $socColor }};"
                                    title="{{ $soc->label }}">
                                    @include('link_hub._icon', ['icon' => $soc->icon ?: 'globe', 'class' => 'w-5 h-5'])
                                </a>
                            @elseif ($socialStyle === 'dock_floating')
                                <a href="{{ route('link-hub.public.go', ['slug' => $page->slug, 'linkItem' => $soc]) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="link-btn-card w-9 h-9 rounded-full flex items-center justify-center transition-colors {{ $isDark ? 'hover:bg-white/15 text-white' : 'hover:bg-slate-100 text-slate-800' }}"
                                    @if ($socCustom) style="color: {{ $socCustom }};" @endif
                                    title="{{ $soc->label }}">
                                    @include('link_hub._icon', ['icon' => $soc->icon ?: 'globe', 'class' => 'w-5 h-5'])
                                </a>
                            @else
                                @php $socRadius = $socialStyle === 'icon_circle' ? 'rounded-full' : 'rounded-2xl'; @endphp
                                <a href="{{ route('link-hub.public.go', ['slug' => $page->slug, 'linkItem' => $soc]) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="link-btn-card w-11 h-11 {{ $socRadius }} {{ $baseCardClass }} flex items-center justify-center"
                                    @if ($socCustom) style="border-color: {{ $socCustom }}; color: {{ $socCustom }};" @endif
                                    title="{{ $soc->label }}">
                                    @include('link_hub._icon', ['icon' => $soc->icon ?: 'globe', 'class' => 'w-5 h-5'])
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Quick Search Bar (muncul otomatis jika konten >= 7) --}}
            @if ($searchableCount >= 7)
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 {{ $isDark ? 'text-white/60' : 'text-slate-400' }}"></i>
                    <input type="text" id="publicLinkSearch" oninput="filterPublicLinks(this.value)"
                        placeholder="Cari tautan atau layanan di halaman ini..."
                        class="w-full pl-10 pr-9 py-2.5 rounded-2xl text-xs font-medium focus:outline-none transition-all {{ $isDark ? 'bg-white/10 border border-white/15 text-white placeholder-white/55 focus:bg-white/15' : 'bg-white border border-slate-200 text-slate-900 placeholder-slate-400 shadow-xs focus:border-slate-300' }}">
                    <button type="button" id="publicSearchClearBtn" onclick="clearPublicLinkSearch()"
                        class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full flex items-center justify-center cursor-pointer {{ $isDark ? 'text-white/70 hover:bg-white/15' : 'text-slate-400 hover:bg-slate-100' }}"
                        title="Bersihkan pencarian">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            @endif

            {{-- Main Content Blocks --}}
            <section id="publicLinksSection" class="{{ $isGrid2 ? 'grid grid-cols-2 gap-3' : 'space-y-3' }}">
                @forelse ($topBodyItems as $item)
                    @php
                        $itemStyle = $item->style_config;
                        $itemColor = $itemStyle['custom_color'] ?: $accent;
                        $children = $childrenByParent->get($item->id, collect());
                        $childSearchText = $children->map(fn ($ch) => trim(($ch->label ?? '') . ' ' . ($ch->subtitle ?? '') . ' ' . ($ch->badge_text ?? '')))->implode(' ');
                        $searchText = mb_strtolower(trim(($item->label ?? '') . ' ' . ($item->subtitle ?? '') . ' ' . ($item->badge_text ?? '') . ' ' . $childSearchText));
                    @endphp

                    @if ($item->type === 'header')
                        @php $ht = $itemStyle['header_template'] ?? 'divider_center'; @endphp
                        @if ($ht === 'pill_badge')
                            <div data-block-type="header" class="{{ $isGrid2 ? 'col-span-2' : '' }} pt-3 pb-0.5 flex flex-col items-center gap-1">
                                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-[10.5px] font-extrabold uppercase tracking-wider"
                                    style="background-color: {{ $hexToRgba($itemColor, 0.16) }}; color: {{ $itemColor }};">
                                    @if (!empty($item->icon) && $item->icon !== 'link')
                                        @include('link_hub._icon', ['icon' => $item->icon, 'class' => 'w-3.5 h-3.5'])
                                    @endif
                                    <span>{{ $item->label }}</span>
                                </span>
                                @if ($item->subtitle)
                                    <p class="text-[11px] {{ $isDark ? 'text-white/70' : 'text-slate-500' }}">{{ $item->subtitle }}</p>
                                @endif
                            </div>
                        @elseif ($ht === 'left_accent')
                            <div data-block-type="header" class="{{ $isGrid2 ? 'col-span-2' : '' }} pt-3 pb-0.5 pl-3 border-l-4 flex items-center gap-2.5"
                                style="border-color: {{ $itemColor }};">
                                @if (!empty($item->icon) && $item->icon !== 'link')
                                    <span class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0"
                                        style="background-color: {{ $hexToRgba($itemColor, 0.14) }}; color: {{ $itemColor }};">
                                        @include('link_hub._icon', ['icon' => $item->icon, 'class' => 'w-3.5 h-3.5'])
                                    </span>
                                @endif
                                <div>
                                    <h2 class="lh-heading text-xs sm:text-[13px] font-extrabold tracking-tight">{{ $item->label }}</h2>
                                    @if ($item->subtitle)
                                        <p class="text-[11px] {{ $isDark ? 'text-white/70' : 'text-slate-500' }}">{{ $item->subtitle }}</p>
                                    @endif
                                </div>
                            </div>
                        @elseif ($ht === 'gradient_banner')
                            <div data-block-type="header" class="{{ $isGrid2 ? 'col-span-2' : '' }} pt-2">
                                <div class="rounded-2xl px-4 py-3 text-white shadow-md flex items-center gap-3"
                                    style="background: linear-gradient(135deg, {{ $itemColor }} 0%, {{ $hexToRgba($itemColor, 0.78) }} 100%);">
                                    <span class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
                                        @include('link_hub._icon', ['icon' => $item->icon ?: 'sparkles', 'class' => 'w-4 h-4'])
                                    </span>
                                    <div class="min-w-0">
                                        <h2 class="lh-heading text-xs sm:text-[13px] font-extrabold tracking-tight truncate">{{ $item->label }}</h2>
                                        @if ($item->subtitle)
                                            <p class="text-[11px] text-white/85 truncate">{{ $item->subtitle }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @elseif ($ht === 'minimal_caps')
                            <div data-block-type="header" class="{{ $isGrid2 ? 'col-span-2' : '' }} pt-3 pb-0.5 px-1">
                                <h2 class="lh-heading text-[10.5px] font-extrabold uppercase tracking-[0.2em] {{ $isDark ? 'text-white/70' : 'text-slate-500' }}">
                                    {{ $item->label }}
                                </h2>
                                @if ($item->subtitle)
                                    <p class="text-[11px] mt-0.5 {{ $isDark ? 'text-white/65' : 'text-slate-400' }}">{{ $item->subtitle }}</p>
                                @endif
                            </div>
                        @else
                            <div data-block-type="header" class="{{ $isGrid2 ? 'col-span-2' : '' }} pt-3 pb-0.5 space-y-1">
                                <div class="flex items-center gap-3">
                                    <div class="h-px flex-1 {{ $isDark ? 'bg-white/15' : 'bg-slate-300/70' }}"></div>
                                    <h2 class="lh-heading text-[10.5px] font-extrabold uppercase tracking-[0.18em] {{ $isDark ? 'text-white/75' : 'text-slate-500' }}">
                                        {{ $item->label }}
                                    </h2>
                                    <div class="h-px flex-1 {{ $isDark ? 'bg-white/15' : 'bg-slate-300/70' }}"></div>
                                </div>
                                @if ($item->subtitle)
                                    <p class="text-center text-[11px] {{ $isDark ? 'text-white/65' : 'text-slate-500' }}">{{ $item->subtitle }}</p>
                                @endif
                            </div>
                        @endif
                    @elseif ($item->type === 'notice')
                        @php
                            $noticeTemplate = $itemStyle['notice_template'] ?? 'accent_left';
                            $noticeTone = $itemStyle['notice_tone'] ?? 'theme';
                            $noticeToneMap = [
                                'info' => '#2563EB',
                                'warning' => '#D97706',
                                'success' => '#059669',
                                'danger' => '#E11D48',
                            ];
                            $noticeColor = !empty($itemStyle['custom_color'])
                                ? $itemStyle['custom_color']
                                : ($noticeToneMap[$noticeTone] ?? $accent);
                            $noticeAnim = match ($itemStyle['highlight_anim'] ?? 'none') {
                                'shimmer' => 'lh-anim-shimmer',
                                'pulse' => 'lh-anim-pulse',
                                default => '',
                            };
                            $noticeIconStyle = $isDark
                                ? "background-color: {$hexToRgba($noticeColor, 0.28)}; border: 1px solid {$hexToRgba($noticeColor, 0.50)}; color: #ffffff;"
                                : "background-color: {$hexToRgba($noticeColor, 0.14)}; color: {$noticeColor};";
                            $noticeBadgeStyle = $isDark
                                ? "background-color: {$hexToRgba($noticeColor, 0.28)}; border: 1px solid {$hexToRgba($noticeColor, 0.55)}; color: rgba(255,255,255,0.95);"
                                : "background-color: {$hexToRgba($noticeColor, 0.14)}; color: {$noticeColor};";
                        @endphp

                        @if ($noticeTemplate === 'gradient_banner')
                            <div data-block-type="notice" data-search-text="{{ $searchText }}"
                                class="{{ $isGrid2 ? 'col-span-2' : '' }} rounded-2xl p-4 relative overflow-hidden text-white shadow-md {{ $noticeAnim }}"
                                style="background: linear-gradient(135deg, {{ $noticeColor }} 0%, {{ $hexToRgba($noticeColor, 0.78) }} 100%); box-shadow: 0 12px 26px -10px {{ $hexToRgba($noticeColor, 0.55) }};">
                                <div class="absolute -right-6 -top-6 w-20 h-20 rounded-full bg-white/15 blur-xl pointer-events-none"></div>
                                <div class="relative z-10 flex items-start gap-3">
                                    <span class="w-9 h-9 rounded-xl bg-white/20 border border-white/30 backdrop-blur-md flex items-center justify-center flex-shrink-0 text-white shadow-2xs">
                                        @include('link_hub._icon', ['icon' => $item->icon ?: 'megaphone', 'class' => 'w-4 h-4'])
                                    </span>
                                    <div class="min-w-0 flex-1 space-y-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h3 class="lh-heading text-xs sm:text-[13.5px] font-extrabold text-white">{{ $item->label }}</h3>
                                            @if ($item->badge_text)
                                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wide shrink-0"
                                                    style="background-color: rgba(255,255,255,0.24); color: #ffffff;">
                                                    {{ $item->badge_text }}
                                                </span>
                                            @endif
                                        </div>
                                        @if ($item->subtitle)
                                            <p class="text-xs leading-relaxed text-white/90">{{ $item->subtitle }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @elseif ($noticeTemplate === 'soft_callout')
                            <div data-block-type="notice" data-search-text="{{ $searchText }}"
                                class="{{ $isGrid2 ? 'col-span-2' : '' }} rounded-2xl p-4 border relative overflow-hidden backdrop-blur-md {{ $noticeAnim }}"
                                style="background-color: {{ $hexToRgba($noticeColor, $isDark ? 0.20 : 0.09) }}; border-color: {{ $hexToRgba($noticeColor, $isDark ? 0.45 : 0.28) }};">
                                <div class="flex items-start gap-3">
                                    <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 text-white shadow-2xs"
                                        style="background-color: {{ $noticeColor }};">
                                        @include('link_hub._icon', ['icon' => $item->icon ?: 'megaphone', 'class' => 'w-4 h-4'])
                                    </span>
                                    <div class="min-w-0 flex-1 space-y-1">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <h3 class="lh-heading text-xs sm:text-[13.5px] font-extrabold">{{ $item->label }}</h3>
                                            @if ($item->badge_text)
                                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wide shrink-0"
                                                    style="{{ $noticeBadgeStyle }}">
                                                    {{ $item->badge_text }}
                                                </span>
                                            @endif
                                        </div>
                                        @if ($item->subtitle)
                                            <p class="text-xs leading-relaxed {{ $isDark ? 'text-white/85' : 'text-slate-600' }}">{{ $item->subtitle }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @elseif ($noticeTemplate === 'urgent_ribbon')
                            <div data-block-type="notice" data-search-text="{{ $searchText }}"
                                class="{{ $isGrid2 ? 'col-span-2' : '' }} rounded-2xl border overflow-hidden relative {{ $noticeAnim }}"
                                style="background-color: {{ $isDark ? 'rgba(255,255,255,0.10)' : 'rgba(255,255,255,0.98)' }}; border-color: {{ $hexToRgba($noticeColor, $isDark ? 0.45 : 0.32) }}; box-shadow: 0 10px 24px -10px {{ $hexToRgba($noticeColor, 0.35) }};">
                                <div class="h-1.5 w-full" style="background: linear-gradient(90deg, {{ $noticeColor }} 0%, {{ $hexToRgba($noticeColor, 0.65) }} 100%);"></div>
                                <div class="p-4 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="w-2 h-2 rounded-full animate-pulse flex-shrink-0" style="background-color: {{ $noticeColor }};"></span>
                                            <span class="w-6 h-6 rounded-lg flex items-center justify-center flex-shrink-0" style="{{ $noticeIconStyle }}">
                                                @include('link_hub._icon', ['icon' => $item->icon ?: 'megaphone', 'class' => 'w-3.5 h-3.5'])
                                            </span>
                                            <h3 class="lh-heading text-xs sm:text-[13px] font-extrabold truncate">{{ $item->label }}</h3>
                                        </div>
                                        @if ($item->badge_text)
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wide shrink-0"
                                                style="{{ $noticeBadgeStyle }}">
                                                {{ $item->badge_text }}
                                            </span>
                                        @endif
                                    </div>
                                    @if ($item->subtitle)
                                        <p class="text-xs leading-relaxed {{ $isDark ? 'text-white/80' : 'text-slate-600' }} pl-4">{{ $item->subtitle }}</p>
                                    @endif
                                </div>
                            </div>
                        @elseif ($noticeTemplate === 'glass_pill')
                            <div data-block-type="notice" data-search-text="{{ $searchText }}"
                                class="{{ $isGrid2 ? 'col-span-2' : '' }} rounded-2xl px-4 py-3 border backdrop-blur-xl flex items-center gap-3 {{ $noticeAnim }}"
                                style="background-color: {{ $isDark ? 'rgba(255,255,255,0.12)' : 'rgba(255,255,255,0.86)' }}; border-color: {{ $isDark ? 'rgba(255,255,255,0.22)' : 'rgba(226,232,240,0.95)' }};">
                                <span class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0 text-white shadow-2xs"
                                    style="background-color: {{ $noticeColor }};">
                                    @include('link_hub._icon', ['icon' => $item->icon ?: 'megaphone', 'class' => 'w-4 h-4'])
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="lh-heading text-xs sm:text-[13px] font-extrabold">{{ $item->label }}</h3>
                                        @if ($item->badge_text)
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wide shrink-0"
                                                style="{{ $noticeBadgeStyle }}">
                                                {{ $item->badge_text }}
                                            </span>
                                        @endif
                                    </div>
                                    @if ($item->subtitle)
                                        <p class="text-xs leading-relaxed {{ $isDark ? 'text-white/80' : 'text-slate-600' }} mt-0.5">{{ $item->subtitle }}</p>
                                    @endif
                                </div>
                            </div>
                        @elseif ($noticeTemplate === 'minimal_quote')
                            <div data-block-type="notice" data-search-text="{{ $searchText }}"
                                class="{{ $isGrid2 ? 'col-span-2' : '' }} rounded-r-2xl py-3 px-4 border-l-[3px] space-y-1 {{ $noticeAnim }}"
                                style="border-color: {{ $noticeColor }}; background-color: {{ $isDark ? 'rgba(255,255,255,0.06)' : $hexToRgba($noticeColor, 0.045) }};">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="flex items-center justify-center flex-shrink-0" style="color: {{ $isDark ? '#ffffff' : $noticeColor }};">
                                        @include('link_hub._icon', ['icon' => $item->icon ?: 'megaphone', 'class' => 'w-4 h-4'])
                                    </span>
                                    <h3 class="lh-heading text-xs sm:text-[13px] font-extrabold">{{ $item->label }}</h3>
                                    @if ($item->badge_text)
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wide shrink-0"
                                            style="{{ $noticeBadgeStyle }}">
                                            {{ $item->badge_text }}
                                        </span>
                                    @endif
                                </div>
                                @if ($item->subtitle)
                                    <p class="text-xs leading-relaxed italic {{ $isDark ? 'text-white/80' : 'text-slate-600' }}">{{ $item->subtitle }}</p>
                                @endif
                            </div>
                        @else
                            {{-- Default: 'accent_left' --}}
                            <div data-block-type="notice" data-search-text="{{ $searchText }}"
                                class="{{ $isGrid2 ? 'col-span-2' : '' }} rounded-2xl p-4 {{ $noticeClasses }} relative overflow-hidden {{ $noticeAnim }}">
                                <div class="absolute left-0 top-0 bottom-0 w-1.5" style="background-color: {{ $noticeColor }};"></div>
                                <div class="pl-2.5 space-y-1">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="w-6 h-6 rounded-lg flex items-center justify-center flex-shrink-0"
                                            style="{{ $noticeIconStyle }}">
                                            @include('link_hub._icon', ['icon' => $item->icon ?: 'megaphone', 'class' => 'w-3.5 h-3.5'])
                                        </span>
                                        <h3 class="lh-heading text-xs sm:text-[13px] font-extrabold flex-1 min-w-0">{{ $item->label }}</h3>
                                        @if ($item->badge_text)
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wide shrink-0"
                                                style="{{ $noticeBadgeStyle }}">
                                                {{ $item->badge_text }}
                                            </span>
                                        @endif
                                    </div>
                                    @if ($item->subtitle)
                                        <p class="text-xs leading-relaxed {{ $isDark ? 'text-white/80' : 'text-slate-600' }} pl-8">{{ $item->subtitle }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @else
                        @php
                            $variant = $itemStyle['variant'] ?? 'default';
                            $animClass = match ($itemStyle['highlight_anim'] ?? 'none') {
                                'shimmer' => 'lh-anim-shimmer',
                                'pulse' => 'lh-anim-pulse',
                                default => '',
                            };
                            $cv = $buildCardStyleVars($variant, $itemColor);
                            $isFolder = !empty($itemStyle['is_folder']) || $children->isNotEmpty();
                            $folderTemplate = $itemStyle['folder_template'] ?? 'accordion_card';
                            $isOpenDefault = !empty($itemStyle['default_open']);
                        @endphp

                        @if ($isFolder)
                            @if ($folderTemplate === 'drilldown_page')
                                <button type="button" onclick="openPublicDrilldown({{ $item->id }})"
                                    data-block-type="folder" data-search-text="{{ $searchText }}"
                                    class="{{ $isGrid2 ? 'col-span-2' : '' }} w-full text-left link-btn-card group flex items-center gap-3.5 p-3.5 {{ $btnRadiusClass }} {{ $cv['cardCls'] }} {{ $animClass }} cursor-pointer"
                                    @if ($cv['cardInline']) style="{{ $cv['cardInline'] }}" @endif>
                                    <div class="w-10 h-10 {{ $buttonStyle === 'pill' ? 'rounded-full' : 'rounded-xl' }} flex items-center justify-center shadow-2xs flex-shrink-0"
                                        style="{{ $cv['iconInline'] }}">
                                        @include('link_hub._icon', ['icon' => $item->icon ?: 'folder-open', 'class' => 'w-5 h-5'])
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs sm:text-[13.5px] font-bold leading-snug truncate">{{ $item->label }}</span>
                                            <span class="px-2 py-0.5 rounded-full text-[9.5px] font-extrabold shrink-0"
                                                style="{{ $cv['badgeInline'] }}">
                                                {{ $children->count() }} tautan
                                            </span>
                                            @if ($item->badge_text)
                                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wide shrink-0"
                                                    style="{{ $cv['badgeInline'] }}">
                                                    {{ $item->badge_text }}
                                                </span>
                                            @endif
                                        </div>
                                        @if ($item->subtitle)
                                            <p class="text-[11px] mt-0.5 truncate {{ $cv['isFeatured'] ? 'text-white/85' : ($isDark ? 'text-white/70' : 'text-slate-500') }}">
                                                {{ $item->subtitle }}
                                            </p>
                                        @endif
                                    </div>
                                    <i data-lucide="chevron-right" class="w-4 h-4 opacity-60 group-hover:opacity-100 group-hover:translate-x-0.5 transition-all flex-shrink-0"></i>
                                </button>
                            @else
                                <div data-block-type="folder" data-search-text="{{ $searchText }}" class="{{ $isGrid2 ? 'col-span-2' : '' }} space-y-2">
                                    <button type="button" onclick="togglePublicFolder({{ $item->id }})"
                                        aria-expanded="{{ $isOpenDefault ? 'true' : 'false' }}"
                                    class="w-full text-left link-btn-card group flex items-center gap-3.5 p-3.5 {{ $btnRadiusClass }} {{ $cv['cardCls'] }} {{ $animClass }} cursor-pointer"
                                    @if ($cv['cardInline']) style="{{ $cv['cardInline'] }}" @endif>
                                    <div class="w-10 h-10 {{ $buttonStyle === 'pill' ? 'rounded-full' : 'rounded-xl' }} flex items-center justify-center shadow-2xs flex-shrink-0"
                                        style="{{ $cv['iconInline'] }}">
                                        @include('link_hub._icon', ['icon' => $item->icon ?: 'folder-open', 'class' => 'w-5 h-5'])
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs sm:text-[13.5px] font-bold leading-snug truncate">{{ $item->label }}</span>
                                            <span class="px-2 py-0.5 rounded-full text-[9.5px] font-extrabold shrink-0"
                                                style="{{ $cv['badgeInline'] }}">
                                                {{ $children->count() }} tautan
                                            </span>
                                            @if ($item->badge_text)
                                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wide shrink-0"
                                                    style="{{ $cv['badgeInline'] }}">
                                                    {{ $item->badge_text }}
                                                </span>
                                            @endif
                                        </div>
                                        @if ($item->subtitle)
                                            <p class="text-[11px] mt-0.5 truncate {{ $cv['isFeatured'] ? 'text-white/85' : ($isDark ? 'text-white/70' : 'text-slate-500') }}">
                                                {{ $item->subtitle }}
                                            </p>
                                        @endif
                                    </div>
                                    <span id="publicFolderChev_{{ $item->id }}" class="opacity-60 transition-transform duration-200 flex-shrink-0"
                                        style="transform: rotate({{ $isOpenDefault ? '180deg' : '0deg' }});">
                                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                    </span>
                                </button>

                                @php
                                    $childrenContainerClass = match ($folderTemplate) {
                                        'bento_subgrid' => 'grid grid-cols-2 gap-2.5 pt-0.5',
                                        'tree_indent' => 'pl-4 ml-4 border-l-2 space-y-2 pt-0.5',
                                        default => 'space-y-2 pt-0.5 px-1',
                                    };
                                @endphp
                                <div id="publicFolderBody_{{ $item->id }}"
                                    class="{{ $isOpenDefault ? '' : 'hidden' }} {{ $childrenContainerClass }}"
                                    @if ($folderTemplate === 'tree_indent') style="border-color: {{ $hexToRgba($itemColor, 0.45) }};" @endif>
                                    @if ($item->url)
                                        <a href="{{ route('link-hub.public.go', ['slug' => $page->slug, 'linkItem' => $item]) }}"
                                            target="_blank" rel="noopener noreferrer"
                                            data-child-search="{{ mb_strtolower($item->label) }}"
                                            class="{{ $folderTemplate === 'bento_subgrid' ? 'col-span-2' : '' }} link-btn-card flex items-center gap-3 p-3 rounded-xl {{ $baseCardClass }}">
                                            <span class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 text-white" style="background-color: {{ $itemColor }};">
                                                @include('link_hub._icon', ['icon' => 'external-link', 'class' => 'w-4 h-4'])
                                            </span>
                                            <span class="text-xs font-bold flex-1 truncate">Buka Halaman Utama {{ $item->label }}</span>
                                            <i data-lucide="chevron-right" class="w-3.5 h-3.5 opacity-50"></i>
                                        </a>
                                    @endif

                                    @forelse ($children as $child)
                                        @php
                                            $chStyle = $child->style_config;
                                            $chColor = $chStyle['custom_color'] ?: $itemColor;
                                            $chCv = $buildCardStyleVars($chStyle['variant'] ?? 'default', $chColor);
                                            $chSearch = mb_strtolower(trim(($child->label ?? '') . ' ' . ($child->subtitle ?? '') . ' ' . ($child->badge_text ?? '')));
                                        @endphp
                                        <a href="{{ route('link-hub.public.go', ['slug' => $page->slug, 'linkItem' => $child]) }}"
                                            target="_blank" rel="noopener noreferrer"
                                            data-child-search="{{ $chSearch }}"
                                            class="link-btn-card group flex {{ $folderTemplate === 'bento_subgrid' ? 'flex-col items-start gap-2 p-3' : 'items-center gap-3 p-3' }} rounded-xl {{ $chCv['cardCls'] }}"
                                            @if ($chCv['cardInline']) style="{{ $chCv['cardInline'] }}" @endif>
                                            <div class="{{ $folderTemplate === 'bento_subgrid' ? 'w-full flex items-center justify-between' : 'flex-shrink-0' }}">
                                                <span class="w-8 h-8 rounded-lg flex items-center justify-center shadow-2xs" style="{{ $chCv['iconInline'] }}">
                                                    @include('link_hub._icon', ['icon' => $child->icon ?: 'link', 'class' => 'w-4 h-4'])
                                                </span>
                                                @if ($folderTemplate === 'bento_subgrid' && $child->badge_text)
                                                    <span class="px-1.5 py-0.5 rounded-full text-[8.5px] font-extrabold uppercase shrink-0" style="{{ $chCv['badgeInline'] }}">{{ $child->badge_text }}</span>
                                                @endif
                                            </div>
                                            <div class="min-w-0 flex-1 w-full text-left">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="text-xs font-bold leading-snug {{ $folderTemplate === 'bento_subgrid' ? 'line-clamp-2' : 'truncate' }}">{{ $child->label }}</span>
                                                    @if ($folderTemplate !== 'bento_subgrid' && $child->badge_text)
                                                        <span class="px-1.5 py-0.5 rounded-full text-[8.5px] font-extrabold uppercase shrink-0" style="{{ $chCv['badgeInline'] }}">{{ $child->badge_text }}</span>
                                                    @endif
                                                </div>
                                                @if ($child->subtitle)
                                                    <p class="text-[10.5px] mt-0.5 truncate {{ $chCv['isFeatured'] ? 'text-white/85' : ($isDark ? 'text-white/70' : 'text-slate-500') }}">{{ $child->subtitle }}</p>
                                                @endif
                                            </div>
                                            @if ($folderTemplate !== 'bento_subgrid')
                                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 opacity-50 group-hover:opacity-100 transition-all flex-shrink-0"></i>
                                            @endif
                                        </a>
                                    @empty
                                        <p class="text-[11px] opacity-65 italic px-3 py-2">Belum ada sub-tautan di dalam grup ini.</p>
                                    @endforelse
                                </div>
                            </div>
                            @endif
                        @else
                            <a href="{{ route('link-hub.public.go', ['slug' => $page->slug, 'linkItem' => $item]) }}"
                                target="_blank" rel="noopener noreferrer"
                                data-block-type="link" data-search-text="{{ $searchText }}"
                                class="link-btn-card group flex {{ $isGrid2 ? 'flex-col items-start gap-2.5 p-3.5' : 'items-center gap-3.5 p-3.5' }} {{ $btnRadiusClass }} {{ $cv['cardCls'] }} {{ $animClass }}"
                                @if ($cv['cardInline']) style="{{ $cv['cardInline'] }}" @endif>
                                <div class="{{ $isGrid2 ? 'w-full flex items-center justify-between' : 'flex-shrink-0' }}">
                                    <div class="w-10 h-10 {{ $buttonStyle === 'pill' ? 'rounded-full' : 'rounded-xl' }} flex items-center justify-center shadow-2xs"
                                        style="{{ $cv['iconInline'] }}">
                                        @include('link_hub._icon', ['icon' => $item->icon ?: 'link', 'class' => 'w-5 h-5'])
                                    </div>
                                    @if ($isGrid2 && $item->badge_text)
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wide shrink-0"
                                            style="{{ $cv['badgeInline'] }}">
                                            {{ $item->badge_text }}
                                        </span>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1 text-left w-full">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs sm:text-[13.5px] font-bold leading-snug {{ $isGrid2 ? 'line-clamp-2' : 'truncate' }}">{{ $item->label }}</span>
                                        @if (!$isGrid2 && $item->badge_text)
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wide shrink-0"
                                                style="{{ $cv['badgeInline'] }}">
                                                {{ $item->badge_text }}
                                            </span>
                                        @endif
                                    </div>
                                    @if ($item->subtitle)
                                        <p class="text-[11px] mt-0.5 {{ $isGrid2 ? 'line-clamp-2' : 'truncate' }} {{ $cv['isFeatured'] ? 'text-white/85' : ($isDark ? 'text-white/70' : 'text-slate-500') }}">
                                            {{ $item->subtitle }}
                                        </p>
                                    @endif
                                </div>

                                @if (!$isGrid2)
                                    <i data-lucide="chevron-right" class="w-4 h-4 opacity-50 group-hover:opacity-100 group-hover:translate-x-0.5 transition-all flex-shrink-0"></i>
                                @endif
                            </a>
                        @endif
                    @endif
                @empty
                    <div class="{{ $isGrid2 ? 'col-span-2' : '' }} rounded-2xl p-8 text-center {{ $baseCardClass }}">
                        <p class="text-xs opacity-75">Belum ada tautan yang ditampilkan saat ini.</p>
                    </div>
                @endforelse
            </section>

            <div id="publicSearchEmpty" class="hidden rounded-2xl p-6 text-center {{ $baseCardClass }}">
                <p class="text-xs font-semibold opacity-80">Tidak ada tautan yang cocok dengan kata kunci pencarian Anda.</p>
            </div>
            </div>
        @endif

        {{-- Dedicated Drill-Down Sub-Menu Views --}}
        @if (!$isLocked)
            @foreach ($topBodyItems as $item)
                @php
                    $ddStyle = $item->style_config;
                    $ddChildren = $childrenByParent->get($item->id, collect());
                    $ddColor = $ddStyle['custom_color'] ?: $accent;
                    $ddIsFolder = $item->type === 'link' && (!empty($ddStyle['is_folder']) || $ddChildren->isNotEmpty());
                @endphp
                @if ($ddIsFolder && ($ddStyle['folder_template'] ?? 'accordion_card') === 'drilldown_page')
                    <section id="publicDrilldownView_{{ $item->id }}" data-drilldown-view="{{ $item->id }}"
                        class="hidden lh-drilldown-enter rounded-3xl p-4 sm:p-5 border space-y-4 {{ $isDark ? 'bg-white/8 border-white/15 backdrop-blur-xl shadow-2xl' : 'bg-white/75 border-slate-200/90 backdrop-blur-xl shadow-lg' }}">
                        {{-- Top Navigation Bar --}}
                        <div class="flex items-center justify-between gap-2">
                            <button type="button" onclick="closePublicDrilldown()"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border text-xs font-extrabold transition-all cursor-pointer {{ $isDark ? 'bg-white/15 hover:bg-white/22 border-white/25 text-white' : 'bg-white hover:bg-slate-50 border-slate-200 text-slate-800 shadow-xs' }}">
                                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                                <span>Kembali</span>
                            </button>

                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wide {{ $isDark ? 'bg-white/14 border border-white/22 text-white/95' : 'bg-slate-100 border border-slate-200 text-slate-700' }}">
                                <i data-lucide="folder-open" class="w-3 h-3"></i>
                                <span>Sub-Menu &bull; {{ $ddChildren->count() }} tautan</span>
                            </span>
                        </div>

                        {{-- Distinct Gradient Folder Hero Banner --}}
                        <div class="relative overflow-hidden rounded-2xl p-4 sm:p-5 text-white shadow-md"
                            style="background: linear-gradient(135deg, {{ $ddColor }} 0%, {{ $hexToRgba($ddColor, 0.78) }} 100%); box-shadow: 0 12px 26px -10px {{ $hexToRgba($ddColor, 0.55) }};">
                            <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/15 blur-xl pointer-events-none"></div>
                            <div class="relative z-10 flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-white/20 border border-white/30 backdrop-blur-md flex items-center justify-center text-white shadow-sm flex-shrink-0">
                                    @include('link_hub._icon', ['icon' => $item->icon ?: 'folder-open', 'class' => 'w-6 h-6'])
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[9.5px] font-bold uppercase tracking-widest text-white/80 mb-0.5">Kategori Menu</p>
                                    <h2 class="lh-heading text-base font-extrabold tracking-tight text-white leading-snug">{{ $item->label }}</h2>
                                    @if ($item->subtitle)
                                        <p class="text-xs mt-1 text-white/85 leading-relaxed">{{ $item->subtitle }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Sub-Menu Quick Search if >= 7 children --}}
                        @if ($ddChildren->count() >= 7)
                            <div class="relative">
                                <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 {{ $isDark ? 'text-white/60' : 'text-slate-400' }}"></i>
                                <input type="text" oninput="filterDrilldownLinks({{ $item->id }}, this.value)"
                                    placeholder="Cari di dalam {{ $item->label }}..."
                                    class="w-full pl-10 pr-4 py-2.5 rounded-2xl text-xs font-medium focus:outline-none transition-all {{ $isDark ? 'bg-white/10 border border-white/15 text-white placeholder-white/55 focus:bg-white/15' : 'bg-white border border-slate-200 text-slate-900 placeholder-slate-400 shadow-xs focus:border-slate-300' }}">
                            </div>
                        @endif

                        {{-- Divider Label --}}
                        <div class="flex items-center gap-2 px-1 pt-0.5">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest {{ $isDark ? 'text-white/65' : 'text-slate-500' }}">Pilih Tautan</span>
                            <div class="h-px flex-1 {{ $isDark ? 'bg-white/15' : 'bg-slate-200' }}"></div>
                        </div>

                        {{-- Sub-Links List --}}
                        <div id="drilldownList_{{ $item->id }}" class="space-y-2.5">
                            @if ($item->url)
                                <a href="{{ route('link-hub.public.go', ['slug' => $page->slug, 'linkItem' => $item]) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    data-dd-search="{{ mb_strtolower($item->label) }}"
                                    class="link-btn-card flex items-center gap-3 p-3.5 {{ $btnRadiusClass }} {{ $baseCardClass }}">
                                    <span class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 text-white" style="background-color: {{ $ddColor }};">
                                        @include('link_hub._icon', ['icon' => 'external-link', 'class' => 'w-4 h-4'])
                                    </span>
                                    <span class="text-xs font-bold flex-1 truncate">Buka Halaman Utama {{ $item->label }}</span>
                                    <i data-lucide="chevron-right" class="w-4 h-4 opacity-50"></i>
                                </a>
                            @endif

                            @forelse ($ddChildren as $child)
                                @php
                                    $chStyle = $child->style_config;
                                    $chColor = $chStyle['custom_color'] ?: $ddColor;
                                    $chCv = $buildCardStyleVars($chStyle['variant'] ?? 'default', $chColor);
                                    $chAnim = match ($chStyle['highlight_anim'] ?? 'none') {
                                        'shimmer' => 'lh-anim-shimmer',
                                        'pulse' => 'lh-anim-pulse',
                                        default => '',
                                    };
                                    $chSearch = mb_strtolower(trim(($child->label ?? '') . ' ' . ($child->subtitle ?? '') . ' ' . ($child->badge_text ?? '')));
                                @endphp
                                <a href="{{ route('link-hub.public.go', ['slug' => $page->slug, 'linkItem' => $child]) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    data-dd-search="{{ $chSearch }}"
                                    class="link-btn-card group flex items-center gap-3.5 p-3.5 {{ $btnRadiusClass }} {{ $chCv['cardCls'] }} {{ $chAnim }}"
                                    @if ($chCv['cardInline']) style="{{ $chCv['cardInline'] }}" @endif>
                                    <div class="w-10 h-10 {{ $buttonStyle === 'pill' ? 'rounded-full' : 'rounded-xl' }} flex items-center justify-center shadow-2xs flex-shrink-0"
                                        style="{{ $chCv['iconInline'] }}">
                                        @include('link_hub._icon', ['icon' => $child->icon ?: 'link', 'class' => 'w-5 h-5'])
                                    </div>
                                    <div class="min-w-0 flex-1 text-left">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs sm:text-[13.5px] font-bold leading-snug truncate">{{ $child->label }}</span>
                                            @if ($child->badge_text)
                                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wide shrink-0"
                                                    style="{{ $chCv['badgeInline'] }}">
                                                    {{ $child->badge_text }}
                                                </span>
                                            @endif
                                        </div>
                                        @if ($child->subtitle)
                                            <p class="text-[11px] mt-0.5 truncate {{ $chCv['isFeatured'] ? 'text-white/85' : ($isDark ? 'text-white/70' : 'text-slate-500') }}">
                                                {{ $child->subtitle }}
                                            </p>
                                        @endif
                                    </div>
                                    <i data-lucide="chevron-right" class="w-4 h-4 opacity-50 group-hover:opacity-100 group-hover:translate-x-0.5 transition-all flex-shrink-0"></i>
                                </a>
                            @empty
                                <div class="rounded-2xl p-6 text-center {{ $baseCardClass }}">
                                    <p class="text-xs opacity-75">Belum ada sub-tautan di dalam menu ini.</p>
                                </div>
                            @endforelse
                        </div>
                    </section>
                @endif
            @endforeach
        @endif
    </main>

    <footer class="pt-10 pb-2 text-center relative z-10">
        <p class="text-[11px] font-semibold {{ $isDark ? 'text-white/60' : 'text-slate-500' }}">
            {{ $footerText }}
        </p>
    </footer>

    {{-- Share Toast --}}
    <div id="shareToast" class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 z-50 px-4 py-2 rounded-full bg-slate-900/95 text-white text-xs font-bold shadow-xl backdrop-blur-md border border-white/15">
        Tautan halaman disalin!
    </div>

    <script>
        function togglePublicFolder(folderId) {
            const body = document.getElementById(`publicFolderBody_${folderId}`);
            const chev = document.getElementById(`publicFolderChev_${folderId}`);
            if (!body) return;
            const willOpen = body.classList.contains('hidden');
            body.classList.toggle('hidden', !willOpen);
            if (chev) chev.style.transform = willOpen ? 'rotate(180deg)' : 'rotate(0deg)';
            const btn = body.previousElementSibling;
            if (btn) btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        }

        function showDrilldownDom(folderId) {
            const mainView = document.getElementById('publicMainView');
            const targetView = document.getElementById(`publicDrilldownView_${folderId}`);
            if (!mainView || !targetView) return false;

            document.querySelectorAll('[data-drilldown-view]').forEach(el => el.classList.add('hidden'));
            mainView.classList.add('hidden');
            targetView.classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return true;
        }

        function showMainDom() {
            document.querySelectorAll('[data-drilldown-view]').forEach(el => el.classList.add('hidden'));
            document.getElementById('publicMainView')?.classList.remove('hidden');
        }

        function openPublicDrilldown(folderId) {
            if (!showDrilldownDom(folderId)) return;
            const newHash = `#folder-${folderId}`;
            if (window.location.hash !== newHash) {
                history.pushState({ folderId }, '', newHash);
            }
        }

        function closePublicDrilldown() {
            if (window.location.hash.startsWith('#folder-')) {
                history.back();
            } else {
                showMainDom();
            }
        }

        function syncDrilldownFromHash() {
            const match = String(window.location.hash || '').match(/^#folder-(\d+)$/);
            if (match && showDrilldownDom(match[1])) {
                return;
            }
            showMainDom();
        }

        function filterDrilldownLinks(folderId, rawQuery) {
            const q = String(rawQuery || '').trim().toLowerCase();
            const list = document.getElementById(`drilldownList_${folderId}`);
            if (!list) return;
            list.querySelectorAll('[data-dd-search]').forEach(el => {
                const txt = el.dataset.ddSearch || '';
                el.classList.toggle('hidden', q !== '' && !txt.includes(q));
            });
        }

        async function sharePublicLinkHub() {
            const shareData = {
                title: @json($page->title . ' - FEB UNJ'),
                text: @json($metaDesc),
                url: @json($page->public_url),
            };

            if (navigator.share) {
                try {
                    await navigator.share(shareData);
                    return;
                } catch (err) {
                    if (err && err.name === 'AbortError') return;
                }
            }

            try {
                await navigator.clipboard.writeText(shareData.url);
                const toast = document.getElementById('shareToast');
                if (toast) {
                    toast.classList.remove('hidden');
                    setTimeout(() => toast.classList.add('hidden'), 1800);
                }
            } catch (e) {}
        }

        function filterPublicLinks(rawQuery) {
            const q = String(rawQuery || '').trim().toLowerCase();
            const clearBtn = document.getElementById('publicSearchClearBtn');
            const section = document.getElementById('publicLinksSection');
            const emptyBox = document.getElementById('publicSearchEmpty');

            clearBtn?.classList.toggle('hidden', q === '');
            if (!section) return;

            const children = Array.from(section.children);
            let visibleCount = 0;

            children.forEach(el => {
                const type = el.dataset.blockType;
                if (!type || type === 'header') return;

                const text = el.dataset.searchText || '';
                const matched = q === '' || text.includes(q);
                el.classList.toggle('hidden', !matched);
                if (matched) visibleCount++;

                if (type === 'folder' && matched && q !== '') {
                    const body = el.querySelector('[id^="publicFolderBody_"]');
                    const chev = el.querySelector('[id^="publicFolderChev_"]');
                    if (body) body.classList.remove('hidden');
                    if (chev) chev.style.transform = 'rotate(180deg)';
                }
            });

            children.forEach((el, idx) => {
                if (el.dataset.blockType !== 'header') return;
                if (q === '') {
                    el.classList.remove('hidden');
                    return;
                }

                let hasVisibleBelow = false;
                for (let j = idx + 1; j < children.length; j++) {
                    const nextEl = children[j];
                    if (nextEl.dataset.blockType === 'header') break;
                    if (!nextEl.classList.contains('hidden')) {
                        hasVisibleBelow = true;
                        break;
                    }
                }
                el.classList.toggle('hidden', !hasVisibleBelow);
            });

            emptyBox?.classList.toggle('hidden', !(q !== '' && visibleCount === 0));
        }

        function clearPublicLinkSearch() {
            const input = document.getElementById('publicLinkSearch');
            if (input) {
                input.value = '';
                filterPublicLinks('');
                input.focus();
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            syncDrilldownFromHash();
            window.addEventListener('hashchange', syncDrilldownFromHash);
            window.addEventListener('popstate', syncDrilldownFromHash);
            if (typeof lucide !== 'undefined') lucide.createIcons();
        });
    </script>
</body>
</html>

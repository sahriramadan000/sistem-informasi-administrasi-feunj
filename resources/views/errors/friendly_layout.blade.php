<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Terjadi Kendala' }} — FEB UNJ</title>
    <link rel="icon" type="image/png" href="{{ asset('logo-unj.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @php
        $rawLabel = (string) ($codeLabel ?? 'INFO');
        preg_match('/\b(\d{3})\b/', $rawLabel, $m);
        $httpCode = $m[1] ?? 'ERR';
        $statusText = trim(preg_replace('/^\d{3}\s*[•·\-–]?\s*/u', '', $rawLabel)) ?: 'INFORMASI';

        $tone = match ($httpCode) {
            '403', '500' => [
                'dot' => '#dc2626',
                'pillBg' => '#fef2f2',
                'pillBorder' => '#fecaca',
                'pillText' => '#b91c1c',
                'iconBg' => '#fef2f2',
                'iconBorder' => '#fee2e2',
                'iconColor' => '#dc2626',
            ],
            '419', '429' => [
                'dot' => '#d97706',
                'pillBg' => '#fffbeb',
                'pillBorder' => '#fde68a',
                'pillText' => '#b45309',
                'iconBg' => '#fffbeb',
                'iconBorder' => '#fef3c7',
                'iconColor' => '#d97706',
            ],
            '503' => [
                'dot' => '#0284c7',
                'pillBg' => '#f0f9ff',
                'pillBorder' => '#bae6fd',
                'pillText' => '#0369a1',
                'iconBg' => '#f0f9ff',
                'iconBorder' => '#e0f2fe',
                'iconColor' => '#0284c7',
            ],
            default => [
                'dot' => '#FF4D00',
                'pillBg' => '#fff7ed',
                'pillBorder' => '#fed7aa',
                'pillText' => '#c2410c',
                'iconBg' => '#fff7ed',
                'iconBorder' => '#ffedd5',
                'iconColor' => '#FF4D00',
            ],
        };

        $isStudent = $is_student_portal
            ?? (request()->routeIs('student.*')
                || (config('portal.student_domain') && strcasecmp(request()->getHost(), config('portal.student_domain')) === 0)
                || request()->is(trim((string) config('portal.student_prefix', 'portal-wisuda'), '/') . '*'));

        $homeUrl = $isStudent
            ? (auth('student')->check() ? route('student.dashboard') : route('student.login'))
            : (auth('web')->check() ? route('switcher') : route('login'));
        $homeLabel = $isStudent ? 'Kembali ke Portal Mahasiswa' : 'Kembali ke Beranda SIADMIN';
        $brandSubtitle = $isStudent ? 'Portal Lulusan FEB UNJ' : 'SIADMIN FEB UNJ';
        $safePath = '/' . ltrim((string) request()->path(), '/');
        if (mb_strlen($safePath) > 48) {
            $safePath = mb_substr($safePath, 0, 45) . '…';
        }
    @endphp
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }
        body {
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: #f6f7f9;
            background-image: radial-gradient(rgba(148, 163, 184, 0.28) 1px, transparent 1px);
            background-size: 22px 22px;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            -webkit-font-smoothing: antialiased;
        }
        .shell {
            width: 100%;
            max-width: 560px;
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 24px;
            box-shadow: 0 20px 50px -24px rgba(15, 23, 42, 0.14), 0 4px 14px -4px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 24px;
            border-bottom: 1px solid #f1f5f9;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }
        .brand img {
            width: 28px;
            height: 28px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .brand-text {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.01em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            background: {{ $tone['pillBg'] }};
            color: {{ $tone['pillText'] }};
            border: 1px solid {{ $tone['pillBorder'] }};
            white-space: nowrap;
            flex-shrink: 0;
        }
        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background: {{ $tone['dot'] }};
        }
        .body {
            padding: 32px 28px 28px;
        }
        .code-row {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
        }
        .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: {{ $tone['iconBg'] }};
            border: 1px solid {{ $tone['iconBorder'] }};
            color: {{ $tone['iconColor'] }};
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .code-num {
            font-size: 44px;
            line-height: 1;
            font-weight: 800;
            letter-spacing: -0.05em;
            color: #0f172a;
            font-variant-numeric: tabular-nums;
        }
        .code-meta {
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-top: 3px;
        }
        h1 {
            font-size: 20px;
            line-height: 1.3;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
            margin-bottom: 8px;
        }
        p.desc {
            font-size: 14px;
            line-height: 1.65;
            color: #475569;
            margin-bottom: 24px;
        }
        .ref-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 24px;
        }
        .ref-label {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 2px;
        }
        .ref-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            word-break: break-all;
        }
        .copy-btn {
            padding: 6px 12px;
            border-radius: 9px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.15s ease;
        }
        .copy-btn:hover { background: #f1f5f9; border-color: #cbd5e1; }
        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 18px;
            border-radius: 9999px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.16s ease;
            border: 1px solid transparent;
        }
        .btn-primary {
            background: #FF4D00;
            color: #ffffff;
            box-shadow: 0 4px 12px -3px rgba(255, 77, 0, 0.35);
        }
        .btn-primary:hover { background: #e04400; transform: translateY(-1px); }
        .btn-secondary {
            background: #ffffff;
            color: #334155;
            border-color: #e2e8f0;
        }
        .btn-secondary:hover { background: #f8fafc; border-color: #cbd5e1; color: #0f172a; }
        .foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 24px;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            font-size: 11px;
            color: #64748b;
        }
        .path-chip {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 11px;
            color: #94a3b8;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
        }
        @media (max-width: 520px) {
            .topbar { padding: 14px 18px; }
            .body { padding: 24px 18px 22px; }
            .code-num { font-size: 38px; }
            h1 { font-size: 18px; }
            .actions { flex-direction: column; align-items: stretch; }
            .btn { width: 100%; }
            .foot { flex-direction: column; align-items: flex-start; gap: 4px; padding: 12px 18px; }
            .path-chip { max-width: 100%; }
        }
    </style>
</head>
<body>
    <main class="shell" role="main">
        <header class="topbar">
            <div class="brand">
                <img src="{{ asset('logo-unj.png') }}" alt="Logo UNJ">
                <span class="brand-text">{{ $brandSubtitle }}</span>
            </div>
            <span class="status-pill">
                <span class="status-dot"></span>
                <span>{{ $statusText }}</span>
            </span>
        </header>

        <section class="body">
            <div class="code-row">
                <div class="icon-box" aria-hidden="true">
                    @if($httpCode === '403')
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    @elseif($httpCode === '419')
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    @elseif($httpCode === '429')
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 22h14"/><path d="M5 2h14"/><path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22"/><path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2"/></svg>
                    @elseif($httpCode === '500')
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"/><rect x="2" y="14" width="20" height="8" rx="2" ry="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>
                    @elseif($httpCode === '503')
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
                    @else
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                    @endif
                </div>
                <div>
                    <div class="code-num">{{ $httpCode }}</div>
                    <div class="code-meta">Kode Status HTTP</div>
                </div>
            </div>

            <h1>{{ $heading }}</h1>
            <p class="desc">{{ $message }}</p>

            @if(!empty($error_id))
                <div class="ref-card">
                    <div>
                        <div class="ref-label">Kode Referensi Laporan (sebutkan saat menghubungi admin)</div>
                        <div class="ref-code" id="errRefCode">{{ $error_id }}</div>
                    </div>
                    <button type="button" class="copy-btn" onclick="copyErrRef(this)">Salin Kode</button>
                </div>
            @endif

            <div class="actions">
                <a href="{{ $homeUrl }}" class="btn btn-primary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    <span>{{ $homeLabel }}</span>
                </a>
                @if(!empty($showReload))
                    <button type="button" onclick="window.location.reload()" class="btn btn-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                        <span>Muat Ulang</span>
                    </button>
                @else
                    <button type="button" onclick="window.history.length > 1 ? window.history.back() : (window.location.href = '{{ $homeUrl }}')" class="btn btn-secondary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                        <span>Halaman Sebelumnya</span>
                    </button>
                @endif
            </div>
        </section>

        <footer class="foot">
            <span>Fakultas Ekonomi dan Bisnis &bull; UNJ</span>
            <span class="path-chip" title="{{ $safePath }}">{{ $safePath }}</span>
        </footer>
    </main>

    <script>
        function copyErrRef(btn) {
            var el = document.getElementById('errRefCode');
            if (!el) return;
            var text = el.textContent.trim();
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function() {
                    btn.textContent = 'Tersalin ✓';
                    setTimeout(function() { btn.textContent = 'Salin Kode'; }, 1800);
                });
            }
        }
    </script>
</body>
</html>

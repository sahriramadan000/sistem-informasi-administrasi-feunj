@include('errors.friendly_layout', [
    'title' => 'Terlalu Banyak Permintaan',
    'codeLabel' => '429 • BATAS KEAMANAN',
    'badgeBg' => '#fef3c7',
    'badgeColor' => '#b45309',
    'heading' => 'Mohon Tunggu Sebentar',
    'message' => 'Sistem mendeteksi terlalu banyak permintaan dalam waktu singkat. Silakan tunggu sekitar ' . ($retry_after ?? 60) . ' detik lalu coba kembali.',
    'showReload' => true,
])

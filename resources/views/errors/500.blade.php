@include('errors.friendly_layout', [
    'title' => 'Gangguan Sementara',
    'codeLabel' => '500 • GANGGUAN SISTEM',
    'badgeBg' => '#fef2f2',
    'badgeColor' => '#dc2626',
    'heading' => 'Maaf, Terjadi Gangguan Sementara',
    'message' => 'Permintaan Anda belum dapat diproses saat ini. Tim teknis kami telah menerima catatan laporan secara otomatis. Silakan muat ulang atau coba beberapa saat lagi.',
    'error_id' => $error_id ?? session('last_error_id'),
    'showReload' => true,
])

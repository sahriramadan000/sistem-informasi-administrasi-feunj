<?php

/**
 * Konfigurasi Multi-Domain Portal SIADMIN & Portal Mahasiswa Wisuda.
 * Jika STUDENT_DOMAIN diisi (mis. wisuda.feb.unj.ac.id), portal mahasiswa berjalan di domain terpisah.
 * Jika kosong (development lokal), fallback ke prefix /portal-wisuda.
 */
return [
    'admin_domain' => env('ADMIN_DOMAIN') ?: null,
    'student_domain' => env('STUDENT_DOMAIN') ?: null,
    'student_prefix' => trim((string) env('STUDENT_PORTAL_PREFIX', 'portal-wisuda'), '/'),
];

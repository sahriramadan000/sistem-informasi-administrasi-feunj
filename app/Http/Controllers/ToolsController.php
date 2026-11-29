<?php

namespace App\Http\Controllers;

use App\Services\AuditLogService;
use Illuminate\Http\Request;
/**
 * Controller untuk Modul Tools Administrasi (Client-Side Utilitas Dokumen, QR/Barcode & Helper Kampus)
 */
class ToolsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Halaman utama Hub Tools Administrasi
     */
    public function index()
    {
        return view('tools.index');
    }

    /**
     * QR Code & Barcode 1D Studio (Custom Logo + Template Desain Siap Pakai)
     */
    public function qrBarcode(Request $request)
    {
        $initialUrl = (string) $request->query('url', '');
        $requestedTab = (string) $request->query('tab', 'qr');
        $initialTab = in_array($requestedTab, ['qr', 'barcode'], true) ? $requestedTab : 'qr';

        return view('tools.qr-barcode', compact('initialUrl', 'initialTab'));
    }

    /**
     * Konverter PDF <-> Gambar & Kompresi Ukuran Berkas
     */
    public function pdfImage(Request $request)
    {
        $requestedTab = (string) $request->query('tab', 'pdf-to-img');
        $initialTab = in_array($requestedTab, ['pdf-to-img', 'img-to-pdf', 'compress'], true)
            ? $requestedTab
            : 'pdf-to-img';

        return view('tools.pdf-image', compact('initialTab'));
    }

    /**
     * Kelola Halaman PDF (Gabung, Pisah/Putar/Hapus, & Watermark PDF/Gambar)
     */
    public function pdfManager(Request $request)
    {
        $requestedTab = (string) $request->query('tab', 'merge');
        $initialTab = in_array($requestedTab, ['merge', 'split', 'watermark'], true)
            ? $requestedTab
            : 'merge';

        return view('tools.pdf-manager', compact('initialTab'));
    }

    /**
     * Helper Administrasi Kampus (Terbilang, Nama/Gelar, Romawi/Durasi, WA & GDrive Link)
     */
    public function adminHelper()
    {
        return view('tools.admin-helper');
    }

    /**
     * Studio Foto & Background (Hapus Background AI, Ganti Background & Pas Foto)
     */
    public function photoStudio()
    {
        return view('tools.photo-studio');
    }

    /**
     * Catat aktivitas penggunaan Tools Administrasi ke Activity Logs terpusat.
     */
    public function logActivity(Request $request)
    {
        $validated = $request->validate([
            'tool' => 'required|string|in:photo_studio,qr_barcode,pdf_image,pdf_manager,admin_helper',
            'event' => 'required|string|max:60|regex:/^[a-z0-9_]+$/',
            'meta' => 'nullable|array',
        ]);

        $safeMeta = [];
        foreach (($validated['meta'] ?? []) as $k => $v) {
            if (is_string($k) && (is_scalar($v) || is_null($v))) {
                $safeMeta[substr($k, 0, 40)] = is_string($v) ? mb_substr($v, 0, 160) : $v;
            }
        }

        AuditLogService::log('create', 'Tools', null, array_merge([
            'tool' => $validated['tool'],
            'event' => $validated['event'],
        ], $safeMeta));

        return response()->json(['success' => true]);
    }
}

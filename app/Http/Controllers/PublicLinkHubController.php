<?php

namespace App\Http\Controllers;

use App\Models\LinkItem;
use App\Models\LinkPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Controller publik (tanpa login) untuk menampilkan halaman Link Hub & mencatat statistik kunjungan/klik.
 */
class PublicLinkHubController extends Controller
{
    /**
     * Tampilkan halaman Bio Link publik (/l/{slug}), atau layar kunci PIN bila diproteksi.
     */
    public function show(Request $request, string $slug)
    {
        $page = LinkPage::with('items')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $sessionUnlockKey = "link_hub_unlocked_{$page->id}";
        $isLocked = $page->hasPin() && !$request->session()->get($sessionUnlockKey, false);

        if ($isLocked) {
            return view('link_hub.public', [
                'page' => $page,
                'isLocked' => true,
                'visibleItems' => collect(),
            ]);
        }

        // Debounce hitungan view per sesi selama 30 menit agar refresh berulang tidak melebih-lebihkan angka
        $viewThrottleKey = "link_hub_viewed_at_{$page->id}";
        $lastViewedAt = (int) $request->session()->get($viewThrottleKey, 0);
        if ((time() - $lastViewedAt) >= 1800) {
            $page->recordView();
            $request->session()->put($viewThrottleKey, time());
        }

        $visibleItems = $page->items
            ->filter(fn(LinkItem $item) => $item->isCurrentlyVisible())
            ->values();

        return view('link_hub.public', [
            'page' => $page,
            'isLocked' => false,
            'visibleItems' => $visibleItems,
        ]);
    }

    /**
     * Verifikasi PIN 4–6 digit untuk membuka halaman Link Hub internal.
     */
    public function unlock(Request $request, string $slug)
    {
        $page = LinkPage::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $validated = $request->validate([
            'pin' => 'required|digits_between:4,6',
        ], [
            'pin.required' => 'Masukkan PIN akses terlebih dahulu.',
            'pin.digits_between' => 'PIN harus berupa 4 hingga 6 digit angka.',
        ]);

        if (!$page->hasPin() || Hash::check($validated['pin'], $page->pin_hash)) {
            $request->session()->put("link_hub_unlocked_{$page->id}", true);
            return redirect()->route('link-hub.public.show', $page->slug);
        }

        return back()->withErrors(['pin' => 'PIN yang Anda masukkan salah. Silakan coba lagi.']);
    }

    /**
     * Catat klik tombol tautan & arahkan pengunjung ke URL tujuan.
     */
    public function redirectItem(Request $request, string $slug, LinkItem $linkItem)
    {
        $page = LinkPage::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        if ($linkItem->link_page_id !== $page->id || !$linkItem->isCurrentlyVisible()) {
            abort(404);
        }

        if ($page->hasPin() && !$request->session()->get("link_hub_unlocked_{$page->id}", false)) {
            return redirect()->route('link-hub.public.show', $page->slug);
        }

        $url = trim((string) $linkItem->url);
        if (!preg_match('/^(https?:\/\/|mailto:|tel:)/i', $url)) {
            abort(404);
        }

        $linkItem->increment('click_count');
        $page->recordClick();

        return redirect()->away($url);
    }
}

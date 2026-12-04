<?php

namespace App\Http\Controllers;

use App\Models\LinkItem;
use App\Models\LinkPage;
use App\Services\AuditLogService;
use App\Services\ErrorTrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Controller pengelola Modul Link Hub (Multi-Halaman Bio Link FEB UNJ)
 */
class LinkHubController extends Controller
{
    public const RESERVED_SLUGS = [
        'admin', 'login', 'logout', 'register', 'dashboard', 'letters',
        'archives', 'letter-archives', 'tools', 'interns', 'link-hub',
        'legalizations', 'room-reservations', 'profile', 'api', 'master',
        'l', 's', 'up', 'storage', 'certificate-studio', 'studio',
    ];

    public const THEMES = [
        'unj_official' => [
            'name' => 'Resmi UNJ',
            'desc' => 'Hijau zamrud khas UNJ & emas hangat',
            'preview_bg' => 'from-emerald-950 via-emerald-800 to-teal-900',
            'accent' => '#059669',
            'is_dark' => true,
        ],
        'feb_modern' => [
            'name' => 'FEB Modern',
            'desc' => 'Oranye-amber cerah penuh energi',
            'preview_bg' => 'from-orange-50 via-amber-50 to-white',
            'accent' => '#FF4D00',
            'is_dark' => false,
        ],
        'academic_clean' => [
            'name' => 'Akademik Clean',
            'desc' => 'Biru slate rapi untuk layanan fakultas',
            'preview_bg' => 'from-slate-50 via-blue-50 to-indigo-50',
            'accent' => '#2563EB',
            'is_dark' => false,
        ],
        'dark_minimal' => [
            'name' => 'Dark Minimalist',
            'desc' => 'Hitam slate elegan beraksen neon',
            'preview_bg' => 'from-slate-950 via-slate-900 to-zinc-900',
            'accent' => '#F97316',
            'is_dark' => true,
        ],
        'ocean_breeze' => [
            'name' => 'Ocean Breeze',
            'desc' => 'Biru laut tenang & profesional',
            'preview_bg' => 'from-cyan-950 via-sky-900 to-blue-950',
            'accent' => '#0EA5E9',
            'is_dark' => true,
        ],
        'royal_violet' => [
            'name' => 'Royal Violet',
            'desc' => 'Ungu indigo modern untuk seminar & event',
            'preview_bg' => 'from-indigo-950 via-violet-900 to-purple-950',
            'accent' => '#8B5CF6',
            'is_dark' => true,
        ],
        'bento_cream' => [
            'name' => 'Bento Cream',
            'desc' => 'Hangat minimalis ala editorial modern',
            'preview_bg' => 'from-stone-100 via-amber-50/70 to-stone-50',
            'accent' => '#D97706',
            'is_dark' => false,
        ],
        'sunset_glow' => [
            'name' => 'Sunset Glow',
            'desc' => 'Gradasi rose-coral cerah & atraktif',
            'preview_bg' => 'from-rose-50 via-pink-50 to-orange-50',
            'accent' => '#E11D48',
            'is_dark' => false,
        ],
    ];

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()?->canAccessLinkHub()) {
                abort(403, 'Anda tidak memiliki izin akses ke Modul Link Hub.');
            }
            return $next($request);
        });
    }

    /**
     * Daftar seluruh halaman Link Hub beserta ringkasan statistik.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        $query = LinkPage::with('creator')
            ->withCount('items')
            ->withSum('items', 'click_count')
            ->orderByDesc('updated_at');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('bio', 'like', "%{$search}%");
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        } elseif ($status === 'pinned') {
            $query->whereNotNull('pin_hash');
        }

        $pages = $query->paginate(12)->withQueryString();

        $summary = [
            'total_pages' => LinkPage::count(),
            'active_pages' => LinkPage::where('is_active', true)->count(),
            'total_views' => (int) LinkPage::sum('view_count'),
            'total_clicks' => (int) LinkItem::sum('click_count'),
        ];

        $themes = self::THEMES;

        return view('link_hub.index', compact('pages', 'summary', 'search', 'status', 'themes'));
    }

    /**
     * Form pembuatan halaman Link Hub baru.
     */
    public function create()
    {
        $page = new LinkPage([
            'theme' => 'unj_official',
            'accent_color' => '#FF4D00',
            'show_verified_badge' => true,
            'is_active' => true,
        ]);
        $page->setRelation('items', collect());
        $themes = self::THEMES;

        return view('link_hub.builder', compact('page', 'themes'));
    }

    /**
     * Simpan halaman Link Hub baru lalu arahkan ke Live Builder.
     */
    public function store(Request $request)
    {
        $rawSlug = Str::slug((string) $request->input('slug', $request->input('title', '')));
        $request->merge(['slug' => $rawSlug]);

        $validated = $request->validate([
            'title' => 'required|string|max:160',
            'slug' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::notIn(self::RESERVED_SLUGS),
                'unique:link_pages,slug',
            ],
            'bio' => 'nullable|string|max:600',
            'theme' => ['required', Rule::in(array_keys(self::THEMES))],
            'accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'avatar' => 'nullable|file|image|mimes:png,jpg,jpeg,webp|max:2048',
            'cover' => 'nullable|file|image|mimes:png,jpg,jpeg,webp|max:3072',
            'pin_enabled' => 'nullable|boolean',
            'pin_code' => 'nullable|digits_between:4,6',
            'initial_items' => 'nullable|array|max:50',
            'initial_items.*.type' => 'required|in:link,header,notice,social',
            'initial_items.*.label' => 'required|string|max:160',
            'initial_items.*.subtitle' => 'nullable|string|max:255',
            'initial_items.*.url' => 'nullable|string|max:2000',
            'initial_items.*.icon' => 'nullable|string|max:40',
            'initial_items.*.badge_text' => 'nullable|string|max:25',
            'initial_items.*.variant' => ['nullable', Rule::in(['default', 'featured', 'soft', 'outline'])],
            'initial_items.*.custom_color' => 'nullable|string|max:20',
            'initial_items.*.highlight_anim' => ['nullable', Rule::in(['none', 'pulse', 'shimmer'])],
            'initial_items.*.header_template' => ['nullable', Rule::in(['divider_center', 'pill_badge', 'left_accent', 'gradient_banner', 'minimal_caps'])],
            'initial_items.*.notice_template' => ['nullable', Rule::in(['accent_left', 'soft_callout', 'gradient_banner', 'urgent_ribbon', 'glass_pill', 'minimal_quote'])],
            'initial_items.*.notice_tone' => ['nullable', Rule::in(['theme', 'info', 'warning', 'success', 'danger'])],
            'initial_items.*.is_folder' => 'nullable',
            'initial_items.*.folder_template' => ['nullable', Rule::in(['accordion_card', 'tree_indent', 'bento_subgrid', 'drilldown_page'])],
            'initial_items.*.default_open' => 'nullable',
            'initial_items.*.temp_id' => 'nullable|string|max:64',
            'initial_items.*.parent_temp_id' => 'nullable|string|max:64',
        ], [
            'slug.regex' => 'Slug URL hanya boleh berisi huruf kecil, angka, dan tanda hubung (-).',
            'slug.not_in' => 'Slug tersebut dipakai oleh sistem, silakan gunakan nama lain.',
            'slug.unique' => 'Slug URL sudah digunakan oleh halaman Link Hub lain.',
            'pin_code.digits_between' => 'PIN proteksi harus berupa 4 hingga 6 digit angka.',
            'initial_items.*.label.required' => 'Judul blok tautan tidak boleh kosong.',
        ]);

        if ($request->boolean('pin_enabled') && empty($validated['pin_code'])) {
            return back()
                ->withInput()
                ->withErrors(['pin_code' => 'Masukkan PIN 4–6 digit jika ingin mengaktifkan proteksi PIN.']);
        }

        $initialItems = array_values($validated['initial_items'] ?? []);
        foreach ($initialItems as $idx => $rawItem) {
            $type = $rawItem['type'];
            $isFolder = $type === 'link'
                && empty($rawItem['parent_temp_id'])
                && filter_var($rawItem['is_folder'] ?? false, FILTER_VALIDATE_BOOLEAN);
            $urlVal = trim((string) ($rawItem['url'] ?? ''));

            if ($type === 'social' && !$this->isSafeUrl($urlVal)) {
                return back()
                    ->withInput()
                    ->withErrors(["initial_items.{$idx}.url" => 'URL tautan wajib diawali http://, https://, mailto:, atau tel:.']);
            }
            if ($type === 'link') {
                if (!$isFolder && !$this->isSafeUrl($urlVal)) {
                    return back()
                        ->withInput()
                        ->withErrors(["initial_items.{$idx}.url" => 'URL tautan wajib diawali http://, https://, mailto:, atau tel:.']);
                }
                if ($isFolder && $urlVal !== '' && !$this->isSafeUrl($urlVal)) {
                    return back()
                        ->withInput()
                        ->withErrors(["initial_items.{$idx}.url" => 'URL folder opsional, tetapi bila diisi wajib diawali http://, https://, mailto:, atau tel:.']);
                }
            }
        }

        try {
            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $avatarPath = $this->storeAvatarFile($request->file('avatar'));
            }
            $coverPath = null;
            if ($request->hasFile('cover')) {
                $coverPath = $this->storeCoverFile($request->file('cover'));
            }

            $appearance = $this->extractAppearance($request);

            $page = DB::transaction(function () use ($request, $validated, $avatarPath, $coverPath, $appearance, $initialItems) {
                $page = LinkPage::create([
                    'title' => trim($validated['title']),
                    'slug' => $validated['slug'],
                    'bio' => trim((string) ($validated['bio'] ?? '')) ?: null,
                    'avatar_path' => $avatarPath,
                    'cover_path' => $coverPath,
                    'theme' => $validated['theme'],
                    'accent_color' => strtoupper($validated['accent_color']),
                    'appearance' => $appearance,
                    'show_verified_badge' => $request->has('show_verified_badge'),
                    'pin_hash' => $request->boolean('pin_enabled') ? Hash::make($validated['pin_code']) : null,
                    'is_active' => $request->has('is_active') || !$request->exists('is_active'),
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);

                $tempIdMap = [];
                $childQueue = [];

                foreach ($initialItems as $idx => $rawItem) {
                    $type = $rawItem['type'];
                    $parentTempId = trim((string) ($rawItem['parent_temp_id'] ?? ''));

                    if ($type === 'link' && $parentTempId !== '') {
                        $childQueue[] = ['idx' => $idx, 'raw' => $rawItem, 'parent_temp_id' => $parentTempId];
                        continue;
                    }

                    $isLink = in_array($type, ['link', 'social'], true);
                    $urlVal = trim((string) ($rawItem['url'] ?? ''));

                    $created = $page->items()->create([
                        'parent_id' => null,
                        'type' => $type,
                        'label' => trim((string) $rawItem['label']),
                        'subtitle' => trim((string) ($rawItem['subtitle'] ?? '')) ?: null,
                        'url' => ($isLink && $urlVal !== '') ? $urlVal : null,
                        'icon' => trim((string) ($rawItem['icon'] ?? '')) ?: 'link',
                        'badge_text' => trim((string) ($rawItem['badge_text'] ?? '')) ?: null,
                        'style_options' => $this->extractItemStyle($rawItem),
                        'sort_order' => $idx + 1,
                        'is_active' => true,
                    ]);

                    $tempId = trim((string) ($rawItem['temp_id'] ?? ''));
                    if ($tempId !== '') {
                        $tempIdMap[$tempId] = $created->id;
                    }
                }

                foreach ($childQueue as $entry) {
                    $rawItem = $entry['raw'];
                    $resolvedParentId = $tempIdMap[$entry['parent_temp_id']] ?? null;
                    $rawItem['is_folder'] = false;

                    $page->items()->create([
                        'parent_id' => $resolvedParentId,
                        'type' => 'link',
                        'label' => trim((string) $rawItem['label']),
                        'subtitle' => trim((string) ($rawItem['subtitle'] ?? '')) ?: null,
                        'url' => trim((string) ($rawItem['url'] ?? '')) ?: null,
                        'icon' => trim((string) ($rawItem['icon'] ?? '')) ?: 'link',
                        'badge_text' => trim((string) ($rawItem['badge_text'] ?? '')) ?: null,
                        'style_options' => $this->extractItemStyle($rawItem),
                        'sort_order' => $entry['idx'] + 1,
                        'is_active' => true,
                    ]);

                    if ($resolvedParentId) {
                        $parentModel = $page->items()->find($resolvedParentId);
                        if ($parentModel) {
                            $st = $parentModel->style_config;
                            $st['is_folder'] = true;
                            $parentModel->update(['style_options' => $st]);
                        }
                    }
                }

                return $page;
            });

            $itemCount = count($initialItems);

            AuditLogService::log('create', 'LinkPage', $page->id, [
                'slug' => $page->slug,
                'title' => $page->title,
                'has_pin' => $page->hasPin(),
                'initial_items_count' => $itemCount,
            ]);

            $successMessage = $itemCount > 0
                ? "Halaman \"{$page->title}\" beserta {$itemCount} blok tautan berhasil dibuat!"
                : "Halaman \"{$page->title}\" berhasil dibuat! Silakan tambah tautan di bawah.";

            return redirect()
                ->route('link-hub.edit', $page)
                ->with('success', $successMessage);
        } catch (\Throwable $e) {
            $errorId = ErrorTrackingService::logError($e, 'LinkHubController.store');
            return back()->withInput()->with('error', "Gagal membuat halaman Link Hub (Kode: {$errorId}).");
        }
    }

    /**
     * Halaman Live Builder & Pengelola Blok Tautan.
     */
    public function edit(LinkPage $linkPage)
    {
        $linkPage->load('items');
        $page = $linkPage;
        $themes = self::THEMES;

        return view('link_hub.builder', compact('page', 'themes'));
    }

    /**
     * Perbarui profil, tema, avatar, status, atau proteksi PIN halaman.
     */
    public function update(Request $request, LinkPage $linkPage)
    {
        $rawSlug = Str::slug((string) $request->input('slug', $linkPage->slug));
        $request->merge(['slug' => $rawSlug]);

        $validated = $request->validate([
            'title' => 'required|string|max:160',
            'slug' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::notIn(self::RESERVED_SLUGS),
                Rule::unique('link_pages', 'slug')->ignore($linkPage->id),
            ],
            'bio' => 'nullable|string|max:600',
            'theme' => ['required', Rule::in(array_keys(self::THEMES))],
            'accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'avatar' => 'nullable|file|image|mimes:png,jpg,jpeg,webp|max:2048',
            'remove_avatar' => 'nullable|boolean',
            'cover' => 'nullable|file|image|mimes:png,jpg,jpeg,webp|max:3072',
            'remove_cover' => 'nullable|boolean',
            'pin_action' => ['nullable', Rule::in(['keep', 'set', 'remove'])],
            'pin_code' => 'nullable|digits_between:4,6',
        ], [
            'slug.regex' => 'Slug URL hanya boleh berisi huruf kecil, angka, dan tanda hubung (-).',
            'slug.not_in' => 'Slug tersebut dipakai oleh sistem, silakan gunakan nama lain.',
            'slug.unique' => 'Slug URL sudah digunakan halaman lain.',
            'pin_code.digits_between' => 'PIN proteksi harus berupa 4 hingga 6 digit angka.',
        ]);

        $pinAction = $validated['pin_action'] ?? 'keep';
        if ($pinAction === 'set' && empty($validated['pin_code'])) {
            return back()
                ->withInput()
                ->withErrors(['pin_code' => 'Masukkan 4–6 digit PIN baru atau pilih Pertahankan PIN saat ini.']);
        }

        try {
            $avatarPath = $linkPage->avatar_path;
            if ($request->boolean('remove_avatar')) {
                $this->deletePublicFile($avatarPath);
                $avatarPath = null;
            } elseif ($request->hasFile('avatar')) {
                $this->deletePublicFile($avatarPath);
                $avatarPath = $this->storeAvatarFile($request->file('avatar'));
            }

            $coverPath = $linkPage->cover_path;
            if ($request->boolean('remove_cover')) {
                $this->deletePublicFile($coverPath);
                $coverPath = null;
            } elseif ($request->hasFile('cover')) {
                $this->deletePublicFile($coverPath);
                $coverPath = $this->storeCoverFile($request->file('cover'));
            }

            $pinHash = $linkPage->pin_hash;
            if ($pinAction === 'set') {
                $pinHash = Hash::make($validated['pin_code']);
            } elseif ($pinAction === 'remove') {
                $pinHash = null;
            }

            $linkPage->update([
                'title' => trim($validated['title']),
                'slug' => $validated['slug'],
                'bio' => trim((string) ($validated['bio'] ?? '')) ?: null,
                'avatar_path' => $avatarPath,
                'cover_path' => $coverPath,
                'theme' => $validated['theme'],
                'accent_color' => strtoupper($validated['accent_color']),
                'appearance' => $this->extractAppearance($request),
                'show_verified_badge' => $request->has('show_verified_badge'),
                'is_active' => $request->has('is_active'),
                'pin_hash' => $pinHash,
                'updated_by' => auth()->id(),
            ]);

            AuditLogService::log('update', 'LinkPage', $linkPage->id, [
                'slug' => $linkPage->slug,
                'title' => $linkPage->title,
                'pin_action' => $pinAction,
            ]);

            return redirect()
                ->route('link-hub.edit', $linkPage)
                ->with('active_tab', 'settings')
                ->with('success', 'Pengaturan halaman Link Hub berhasil diperbarui.');
        } catch (\Throwable $e) {
            $errorId = ErrorTrackingService::logError($e, 'LinkHubController.update', ['id' => $linkPage->id]);
            return back()->withInput()->with('error', "Gagal memperbarui halaman (Kode: {$errorId}).");
        }
    }

    /**
     * Duplikat halaman Link Hub beserta seluruh blok tautannya (tanpa menyalin PIN & statistik).
     */
    public function duplicate(LinkPage $linkPage)
    {
        try {
            $linkPage->load('items');

            $baseSlug = Str::limit($linkPage->slug, 88, '') . '-copy';
            $candidateSlug = $baseSlug;
            $counter = 2;

            while (
                in_array($candidateSlug, self::RESERVED_SLUGS, true) ||
                LinkPage::where('slug', $candidateSlug)->exists()
            ) {
                $candidateSlug = Str::limit($linkPage->slug, 84, '') . '-copy-' . $counter;
                $counter++;
            }

            $clonedAvatar = $this->clonePublicFile($linkPage->avatar_path, 'uploads/link-hub/avatars', 'avatar');
            $clonedCover = $this->clonePublicFile($linkPage->cover_path, 'uploads/link-hub/covers', 'cover');

            $copy = DB::transaction(function () use ($linkPage, $candidateSlug, $clonedAvatar, $clonedCover) {
                $copy = LinkPage::create([
                    'title' => Str::limit($linkPage->title, 148, '') . ' (Salinan)',
                    'slug' => $candidateSlug,
                    'bio' => $linkPage->bio,
                    'avatar_path' => $clonedAvatar,
                    'cover_path' => $clonedCover,
                    'theme' => $linkPage->theme,
                    'accent_color' => $linkPage->accent_color,
                    'appearance' => $linkPage->appearance,
                    'show_verified_badge' => $linkPage->show_verified_badge,
                    'pin_hash' => null,
                    'is_active' => true,
                    'view_count' => 0,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);

                $idMap = [];
                foreach ($linkPage->items->whereNull('parent_id') as $item) {
                    $cloned = $copy->items()->create([
                        'parent_id' => null,
                        'type' => $item->type,
                        'label' => $item->label,
                        'subtitle' => $item->subtitle,
                        'url' => $item->url,
                        'icon' => $item->icon,
                        'badge_text' => $item->badge_text,
                        'style_options' => $item->style_options,
                        'sort_order' => $item->sort_order,
                        'is_active' => $item->is_active,
                        'click_count' => 0,
                        'starts_at' => $item->starts_at,
                        'ends_at' => $item->ends_at,
                    ]);
                    $idMap[$item->id] = $cloned->id;
                }

                foreach ($linkPage->items->whereNotNull('parent_id') as $item) {
                    $copy->items()->create([
                        'parent_id' => $idMap[$item->parent_id] ?? null,
                        'type' => $item->type,
                        'label' => $item->label,
                        'subtitle' => $item->subtitle,
                        'url' => $item->url,
                        'icon' => $item->icon,
                        'badge_text' => $item->badge_text,
                        'style_options' => $item->style_options,
                        'sort_order' => $item->sort_order,
                        'is_active' => $item->is_active,
                        'click_count' => 0,
                        'starts_at' => $item->starts_at,
                        'ends_at' => $item->ends_at,
                    ]);
                }

                return $copy;
            });

            AuditLogService::log('create', 'LinkPage', $copy->id, [
                'duplicated_from' => $linkPage->id,
                'slug' => $copy->slug,
                'items_count' => $linkPage->items->count(),
            ]);

            return redirect()
                ->route('link-hub.edit', $copy)
                ->with('success', "Halaman \"{$linkPage->title}\" beserta {$linkPage->items->count()} blok tautannya berhasil diduplikat (PIN & statistik tidak disalin).");
        } catch (\Throwable $e) {
            $errorId = ErrorTrackingService::logError($e, 'LinkHubController.duplicate', ['id' => $linkPage->id]);
            return back()->with('error', "Gagal menduplikat halaman (Kode: {$errorId}).");
        }
    }

    /**
     * Hapus permanen halaman Link Hub.
     */
    public function destroy(LinkPage $linkPage)
    {
        try {
            $title = $linkPage->title;
            $slug = $linkPage->slug;
            $this->deletePublicFile($linkPage->avatar_path);
            $this->deletePublicFile($linkPage->cover_path);
            $linkPage->delete();

            AuditLogService::log('delete', 'LinkPage', $linkPage->id, [
                'title' => $title,
                'slug' => $slug,
            ]);

            return redirect()
                ->route('link-hub.index')
                ->with('success', "Halaman \"{$title}\" berhasil dihapus.");
        } catch (\Throwable $e) {
            $errorId = ErrorTrackingService::logError($e, 'LinkHubController.destroy', ['id' => $linkPage->id]);
            return back()->with('error', "Gagal menghapus halaman (Kode: {$errorId}).");
        }
    }

    /**
     * Tambah blok konten baru ke halaman Link Hub.
     */
    public function storeItem(Request $request, LinkPage $linkPage)
    {
        $validated = $this->validateItemPayload($request);
        $type = $validated['type'];
        $parentId = null;

        if ($type === 'link' && !empty($validated['parent_id'])) {
            $parent = $linkPage->items()
                ->where('id', (int) $validated['parent_id'])
                ->where('type', 'link')
                ->whereNull('parent_id')
                ->first();

            if (!$parent) {
                return back()
                    ->withInput()
                    ->withErrors(['parent_id' => 'Tautan induk yang dipilih tidak valid.']);
            }
            $parentId = $parent->id;
        }

        $isFolder = ($type === 'link' && $parentId === null)
            ? $request->boolean('style_is_folder')
            : false;

        $urlVal = trim((string) ($validated['url'] ?? ''));
        if ($type === 'social' && !$this->isSafeUrl($urlVal)) {
            return back()
                ->withInput()
                ->withErrors(['url' => 'URL wajib diisi dengan awalan http://, https://, mailto:, atau tel:.']);
        }
        if ($type === 'link') {
            if (!$isFolder && !$this->isSafeUrl($urlVal)) {
                return back()
                    ->withInput()
                    ->withErrors(['url' => 'URL wajib diisi dengan awalan http://, https://, mailto:, atau tel:.']);
            }
            if ($isFolder && $urlVal !== '' && !$this->isSafeUrl($urlVal)) {
                return back()
                    ->withInput()
                    ->withErrors(['url' => 'URL opsional untuk folder, tetapi bila diisi wajib diawali http://, https://, mailto:, atau tel:.']);
            }
        }

        $maxOrder = (int) ($linkPage->items()->max('sort_order') ?? 0);

        $item = $linkPage->items()->create([
            'parent_id' => $parentId,
            'type' => $type,
            'label' => trim($validated['label']),
            'subtitle' => trim((string) ($validated['subtitle'] ?? '')) ?: null,
            'url' => (in_array($type, ['link', 'social'], true) && $urlVal !== '') ? $urlVal : null,
            'icon' => $validated['icon'] ?: 'link',
            'badge_text' => trim((string) ($validated['badge_text'] ?? '')) ?: null,
            'style_options' => $this->extractItemStyle([
                'variant' => $validated['style_variant'] ?? null,
                'custom_color' => $validated['style_custom_color'] ?? null,
                'highlight_anim' => $validated['style_highlight_anim'] ?? null,
                'header_template' => $validated['style_header_template'] ?? null,
                'notice_template' => $validated['style_notice_template'] ?? null,
                'notice_tone' => $validated['style_notice_tone'] ?? null,
                'is_folder' => $isFolder,
                'folder_template' => $validated['style_folder_template'] ?? null,
                'default_open' => $request->boolean('style_default_open'),
            ]),
            'sort_order' => $maxOrder + 1,
            'is_active' => $request->has('item_is_active'),
            'starts_at' => $validated['starts_at'] ?: null,
            'ends_at' => $validated['ends_at'] ?: null,
        ]);

        if ($parentId) {
            $parentModel = $linkPage->items()->find($parentId);
            if ($parentModel) {
                $parentStyle = $parentModel->style_config;
                if (empty($parentStyle['is_folder'])) {
                    $parentStyle['is_folder'] = true;
                    $parentModel->update(['style_options' => $parentStyle]);
                }
            }
        }

        AuditLogService::log('update', 'LinkPage', $linkPage->id, [
            'action' => 'link_item_added',
            'item_id' => $item->id,
            'label' => $item->label,
            'parent_id' => $parentId,
        ]);

        return redirect()
            ->route('link-hub.edit', $linkPage)
            ->with('success', "Blok \"{$item->label}\" berhasil ditambahkan.");
    }

    /**
     * Perbarui blok konten pada halaman Link Hub.
     */
    public function updateItem(Request $request, LinkPage $linkPage, LinkItem $linkItem)
    {
        if ($linkItem->link_page_id !== $linkPage->id) {
            abort(404);
        }

        $validated = $this->validateItemPayload($request);
        $type = $validated['type'];
        $parentId = null;

        if ($type === 'link' && !empty($validated['parent_id'])) {
            $reqParentId = (int) $validated['parent_id'];
            if ($reqParentId === $linkItem->id || $linkItem->children()->exists()) {
                return back()
                    ->withInput()
                    ->withErrors(['parent_id' => 'Blok induk yang memiliki sub-tautan tidak dapat dijadikan sub-tautan dari blok lain.']);
            }

            $parent = $linkPage->items()
                ->where('id', $reqParentId)
                ->where('type', 'link')
                ->whereNull('parent_id')
                ->first();

            if (!$parent) {
                return back()
                    ->withInput()
                    ->withErrors(['parent_id' => 'Tautan induk yang dipilih tidak valid.']);
            }
            $parentId = $parent->id;
        }

        $isFolder = ($type === 'link' && $parentId === null)
            ? ($request->boolean('style_is_folder') || $linkItem->children()->exists())
            : false;

        $urlVal = trim((string) ($validated['url'] ?? ''));
        if ($type === 'social' && !$this->isSafeUrl($urlVal)) {
            return back()
                ->withInput()
                ->withErrors(['url' => 'URL wajib diisi dengan awalan http://, https://, mailto:, atau tel:.']);
        }
        if ($type === 'link') {
            if (!$isFolder && !$this->isSafeUrl($urlVal)) {
                return back()
                    ->withInput()
                    ->withErrors(['url' => 'URL wajib diisi dengan awalan http://, https://, mailto:, atau tel:.']);
            }
            if ($isFolder && $urlVal !== '' && !$this->isSafeUrl($urlVal)) {
                return back()
                    ->withInput()
                    ->withErrors(['url' => 'URL opsional untuk folder, tetapi bila diisi wajib diawali http://, https://, mailto:, atau tel:.']);
            }
        }

        $linkItem->update([
            'parent_id' => $parentId,
            'type' => $type,
            'label' => trim($validated['label']),
            'subtitle' => trim((string) ($validated['subtitle'] ?? '')) ?: null,
            'url' => (in_array($type, ['link', 'social'], true) && $urlVal !== '') ? $urlVal : null,
            'icon' => $validated['icon'] ?: 'link',
            'badge_text' => trim((string) ($validated['badge_text'] ?? '')) ?: null,
            'style_options' => $this->extractItemStyle([
                'variant' => $validated['style_variant'] ?? null,
                'custom_color' => $validated['style_custom_color'] ?? null,
                'highlight_anim' => $validated['style_highlight_anim'] ?? null,
                'header_template' => $validated['style_header_template'] ?? null,
                'notice_template' => $validated['style_notice_template'] ?? null,
                'notice_tone' => $validated['style_notice_tone'] ?? null,
                'is_folder' => $isFolder,
                'folder_template' => $validated['style_folder_template'] ?? null,
                'default_open' => $request->boolean('style_default_open'),
            ]),
            'is_active' => $request->has('item_is_active'),
            'starts_at' => $validated['starts_at'] ?: null,
            'ends_at' => $validated['ends_at'] ?: null,
        ]);

        if ($parentId) {
            $parentModel = $linkPage->items()->find($parentId);
            if ($parentModel) {
                $parentStyle = $parentModel->style_config;
                if (empty($parentStyle['is_folder'])) {
                    $parentStyle['is_folder'] = true;
                    $parentModel->update(['style_options' => $parentStyle]);
                }
            }
        }

        AuditLogService::log('update', 'LinkPage', $linkPage->id, [
            'action' => 'link_item_updated',
            'item_id' => $linkItem->id,
            'label' => $linkItem->label,
            'parent_id' => $parentId,
        ]);

        return redirect()
            ->route('link-hub.edit', $linkPage)
            ->with('success', "Blok \"{$linkItem->label}\" berhasil diperbarui.");
    }

    /**
     * Toggle status aktif/nonaktif 1 blok tautan secara instan via AJAX.
     */
    public function toggleItem(LinkPage $linkPage, LinkItem $linkItem)
    {
        if ($linkItem->link_page_id !== $linkPage->id) {
            abort(404);
        }

        $linkItem->update(['is_active' => !$linkItem->is_active]);

        AuditLogService::log('update', 'LinkPage', $linkPage->id, [
            'action' => 'link_item_toggled',
            'item_id' => $linkItem->id,
            'is_active' => (bool) $linkItem->is_active,
        ]);

        return response()->json([
            'success' => true,
            'id' => $linkItem->id,
            'is_active' => (bool) $linkItem->is_active,
        ]);
    }

    /**
     * Hapus 1 blok konten.
     */
    public function destroyItem(LinkPage $linkPage, LinkItem $linkItem)
    {
        if ($linkItem->link_page_id !== $linkPage->id) {
            abort(404);
        }

        $label = $linkItem->label;
        $linkItem->delete();

        return redirect()
            ->route('link-hub.edit', $linkPage)
            ->with('success', "Blok \"{$label}\" dihapus.");
    }

    /**
     * Simpan urutan baru blok konten via AJAX.
     */
    public function reorderItems(Request $request, LinkPage $linkPage)
    {
        $validated = $request->validate([
            'ordered_ids' => 'required|array|min:1',
            'ordered_ids.*' => 'integer',
        ]);

        DB::transaction(function () use ($linkPage, $validated) {
            foreach (array_values($validated['ordered_ids']) as $pos => $itemId) {
                $linkPage->items()
                    ->where('id', $itemId)
                    ->update(['sort_order' => $pos + 1]);
            }
        });

        return response()->json(['success' => true]);
    }

    /**
     * Halaman Analitik: Total Views, Total Klik per Link, & Grafik Kunjungan/Klik Harian.
     */
    public function analytics(Request $request, LinkPage $linkPage)
    {
        $days = (int) $request->query('days', 14);
        if (!in_array($days, [7, 14, 30], true)) {
            $days = 14;
        }

        $data = $this->buildAnalyticsData($linkPage, $days);

        return view('link_hub.analytics', array_merge([
            'page' => $linkPage,
            'days' => $days,
        ], $data));
    }

    /**
     * Export rekap analitik halaman Link Hub dalam format CSV (UTF-8 BOM untuk Excel).
     */
    public function exportAnalytics(Request $request, LinkPage $linkPage)
    {
        $days = (int) $request->query('days', 14);
        if (!in_array($days, [7, 14, 30], true)) {
            $days = 14;
        }

        $data = $this->buildAnalyticsData($linkPage, $days);
        $filename = 'analitik-link-hub-' . $linkPage->slug . '-' . $days . 'hari.csv';

        return response()->streamDownload(function () use ($linkPage, $days, $data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['LAPORAN ANALITIK LINK HUB FEB UNJ']);
            fputcsv($out, ['Judul Halaman', $linkPage->title]);
            fputcsv($out, ['Slug Publik', '/l/' . $linkPage->slug]);
            fputcsv($out, ['Periode Grafik', $days . ' Hari Terakhir']);
            fputcsv($out, ['Diekspor Pada', now()->format('d/m/Y H:i:s')]);
            fputcsv($out, []);

            fputcsv($out, ['RINGKASAN KPI']);
            fputcsv($out, ['Total Kunjungan (All-Time)', $data['totalViews']]);
            fputcsv($out, ['Total Klik Tautan (All-Time)', $data['totalClicks']]);
            fputcsv($out, ['Rasio Klik (CTR)', $data['ctr'] . '%']);
            fputcsv($out, ['Kunjungan (' . $days . ' Hari)', $data['periodViews']]);
            fputcsv($out, ['Klik (' . $days . ' Hari)', $data['periodClicks']]);
            fputcsv($out, []);

            fputcsv($out, ['STATISTIK HARIAN (' . $days . ' HARI TERAKHIR)']);
            fputcsv($out, ['Tanggal', 'Kunjungan (Views)', 'Klik Tautan (Clicks)']);
            foreach ($data['dailyRows'] as $row) {
                fputcsv($out, [$row['date'], $row['views'], $row['clicks']]);
            }
            fputcsv($out, []);

            fputcsv($out, ['PERFORMA KLIK PER TAUTAN']);
            fputcsv($out, ['Label Tautan', 'Tipe', 'URL Tujuan', 'Status', 'Total Klik', 'Persentase (%)']);
            $totalClicks = $data['totalClicks'];
            foreach ($data['clickableItems'] as $item) {
                $pct = $totalClicks > 0 ? round(($item->click_count / $totalClicks) * 100, 1) : 0;
                fputcsv($out, [
                    $item->label,
                    strtoupper($item->type),
                    $item->url,
                    $item->is_active ? 'Aktif' : 'Nonaktif',
                    (int) $item->click_count,
                    $pct . '%',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    protected function buildAnalyticsData(LinkPage $linkPage, int $days): array
    {
        $linkPage->load('items');
        $startDate = now()->subDays($days - 1)->startOfDay();

        $rawStats = $linkPage->dailyStats()
            ->where('stat_date', '>=', $startDate->toDateString())
            ->orderBy('stat_date')
            ->get()
            ->keyBy(fn($row) => $row->stat_date->toDateString());

        $labels = [];
        $dailyViews = [];
        $dailyClicks = [];
        $dailyRows = [];
        $periodViews = 0;
        $periodClicks = 0;
        $maxActivity = 0;
        $peakDay = null;

        for ($i = 0; $i < $days; $i++) {
            $dt = $startDate->copy()->addDays($i);
            $key = $dt->toDateString();
            $stat = $rawStats->get($key);

            $v = (int) ($stat?->views ?? 0);
            $c = (int) ($stat?->clicks ?? 0);
            $activity = $v + $c;

            if ($activity > 0 && $activity >= $maxActivity) {
                $maxActivity = $activity;
                $peakDay = [
                    'label' => $dt->translatedFormat('d M Y'),
                    'views' => $v,
                    'clicks' => $c,
                ];
            }

            $labels[] = $dt->translatedFormat('d M');
            $dailyViews[] = $v;
            $dailyClicks[] = $c;
            $dailyRows[] = ['date' => $dt->format('Y-m-d'), 'views' => $v, 'clicks' => $c];
            $periodViews += $v;
            $periodClicks += $c;
        }

        $prevStart = $startDate->copy()->subDays($days)->toDateString();
        $prevEnd = $startDate->copy()->subDay()->toDateString();
        $prevAgg = $linkPage->dailyStats()
            ->whereBetween('stat_date', [$prevStart, $prevEnd])
            ->selectRaw('COALESCE(SUM(views), 0) as total_views, COALESCE(SUM(clicks), 0) as total_clicks')
            ->first();

        $prevPeriodViews = (int) ($prevAgg->total_views ?? 0);
        $prevPeriodClicks = (int) ($prevAgg->total_clicks ?? 0);
        $calcDelta = fn(int $curr, int $prev): ?float => $prev > 0
            ? round((($curr - $prev) / $prev) * 100, 1)
            : ($curr > 0 ? 100.0 : null);

        $viewsDeltaPct = $calcDelta($periodViews, $prevPeriodViews);
        $clicksDeltaPct = $calcDelta($periodClicks, $prevPeriodClicks);

        $totalViews = (int) $linkPage->view_count;
        $totalClicks = (int) $linkPage->items->sum('click_count');
        $ctr = $totalViews > 0 ? round(($totalClicks / $totalViews) * 100, 1) : 0.0;
        $periodCtr = $periodViews > 0 ? round(($periodClicks / $periodViews) * 100, 1) : 0.0;
        $avgDailyViews = round($periodViews / max(1, $days), 1);
        $avgDailyClicks = round($periodClicks / max(1, $days), 1);

        $clickableItems = $linkPage->items
            ->whereIn('type', ['link', 'social'])
            ->sortByDesc('click_count')
            ->values();

        $firstClickable = $clickableItems->first();
        $topItem = ($firstClickable && (int) $firstClickable->click_count > 0) ? $firstClickable : null;
        $linkClicks = (int) $clickableItems->where('type', 'link')->sum('click_count');
        $socialClicks = (int) $clickableItems->where('type', 'social')->sum('click_count');
        $zeroClickCount = (int) $clickableItems->where('is_active', true)->where('click_count', 0)->count();

        return compact(
            'labels',
            'dailyViews',
            'dailyClicks',
            'dailyRows',
            'periodViews',
            'periodClicks',
            'prevPeriodViews',
            'prevPeriodClicks',
            'viewsDeltaPct',
            'clicksDeltaPct',
            'totalViews',
            'totalClicks',
            'ctr',
            'periodCtr',
            'avgDailyViews',
            'avgDailyClicks',
            'peakDay',
            'topItem',
            'linkClicks',
            'socialClicks',
            'zeroClickCount',
            'clickableItems'
        );
    }

    protected function validateItemPayload(Request $request): array
    {
        return $request->validate([
            'parent_id' => 'nullable|integer',
            'type' => ['required', Rule::in(['link', 'header', 'notice', 'social'])],
            'label' => 'required|string|max:180',
            'subtitle' => 'nullable|string|max:220',
            'url' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:40',
            'badge_text' => 'nullable|string|max:30',
            'style_variant' => ['nullable', Rule::in(['default', 'featured', 'soft', 'outline'])],
            'style_custom_color' => 'nullable|string|max:20',
            'style_highlight_anim' => ['nullable', Rule::in(['none', 'pulse', 'shimmer'])],
            'style_header_template' => ['nullable', Rule::in(['divider_center', 'pill_badge', 'left_accent', 'gradient_banner', 'minimal_caps'])],
            'style_notice_template' => ['nullable', Rule::in(['accent_left', 'soft_callout', 'gradient_banner', 'urgent_ribbon', 'glass_pill', 'minimal_quote'])],
            'style_notice_tone' => ['nullable', Rule::in(['theme', 'info', 'warning', 'success', 'danger'])],
            'style_is_folder' => 'nullable|boolean',
            'style_folder_template' => ['nullable', Rule::in(['accordion_card', 'tree_indent', 'bento_subgrid', 'drilldown_page'])],
            'style_default_open' => 'nullable|boolean',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
        ], [
            'ends_at.after_or_equal' => 'Tanggal selesai tayang harus sama atau setelah tanggal mulai.',
        ]);
    }

    protected function extractAppearance(Request $request): array
    {
        $raw = (array) $request->input('appearance', []);
        $defaults = LinkPage::DEFAULT_APPEARANCE;

        $bgMode = in_array($raw['bg_mode'] ?? '', ['theme', 'custom_gradient', 'custom_solid'], true)
            ? $raw['bg_mode']
            : $defaults['bg_mode'];

        $bgColor1 = preg_match('/^#[0-9A-Fa-f]{6}$/', (string) ($raw['bg_color_1'] ?? ''))
            ? strtoupper($raw['bg_color_1'])
            : $defaults['bg_color_1'];

        $bgColor2 = preg_match('/^#[0-9A-Fa-f]{6}$/', (string) ($raw['bg_color_2'] ?? ''))
            ? strtoupper($raw['bg_color_2'])
            : $defaults['bg_color_2'];

        $bgPattern = in_array($raw['bg_pattern'] ?? '', ['none', 'dots', 'grid', 'mesh'], true)
            ? $raw['bg_pattern']
            : $defaults['bg_pattern'];

        $buttonStyle = in_array($raw['button_style'] ?? '', ['soft_card', 'pill', 'glass', 'outline', 'brutal'], true)
            ? $raw['button_style']
            : $defaults['button_style'];

        $avatarShape = in_array($raw['avatar_shape'] ?? '', ['circle', 'squircle', 'rounded'], true)
            ? $raw['avatar_shape']
            : $defaults['avatar_shape'];

        $fontFamily = in_array($raw['font_family'] ?? '', ['plus_jakarta', 'inter', 'poppins', 'playfair'], true)
            ? $raw['font_family']
            : $defaults['font_family'];

        $layoutMode = in_array($raw['layout_mode'] ?? '', ['list', 'grid_2'], true)
            ? $raw['layout_mode']
            : $defaults['layout_mode'];

        $socialStyle = in_array($raw['social_style'] ?? '', ['icon_circle', 'icon_squircle', 'brand_filled', 'pill_labeled', 'dock_floating'], true)
            ? $raw['social_style']
            : $defaults['social_style'];

        $footerText = trim((string) ($raw['footer_text'] ?? ''));
        if ($footerText === '') {
            $footerText = $defaults['footer_text'];
        }

        return [
            'bg_mode' => $bgMode,
            'bg_color_1' => $bgColor1,
            'bg_color_2' => $bgColor2,
            'bg_pattern' => $bgPattern,
            'button_style' => $buttonStyle,
            'avatar_shape' => $avatarShape,
            'font_family' => $fontFamily,
            'layout_mode' => $layoutMode,
            'social_style' => $socialStyle,
            'footer_text' => Str::limit($footerText, 120, ''),
            'show_share_button' => filter_var($raw['show_share_button'] ?? false, FILTER_VALIDATE_BOOLEAN),
        ];
    }

    protected function extractItemStyle(array $source): array
    {
        $defaults = LinkItem::DEFAULT_STYLE;

        $variant = in_array($source['variant'] ?? '', ['default', 'featured', 'soft', 'outline'], true)
            ? $source['variant']
            : $defaults['variant'];

        $customColor = preg_match('/^#[0-9A-Fa-f]{6}$/', (string) ($source['custom_color'] ?? ''))
            ? strtoupper((string) $source['custom_color'])
            : null;

        $highlightAnim = in_array($source['highlight_anim'] ?? '', ['none', 'pulse', 'shimmer'], true)
            ? $source['highlight_anim']
            : $defaults['highlight_anim'];

        $headerTemplate = in_array($source['header_template'] ?? '', ['divider_center', 'pill_badge', 'left_accent', 'gradient_banner', 'minimal_caps'], true)
            ? $source['header_template']
            : $defaults['header_template'];

        $noticeTemplate = in_array($source['notice_template'] ?? '', ['accent_left', 'soft_callout', 'gradient_banner', 'urgent_ribbon', 'glass_pill', 'minimal_quote'], true)
            ? $source['notice_template']
            : $defaults['notice_template'];

        $noticeTone = in_array($source['notice_tone'] ?? '', ['theme', 'info', 'warning', 'success', 'danger'], true)
            ? $source['notice_tone']
            : $defaults['notice_tone'];

        $isFolder = filter_var($source['is_folder'] ?? false, FILTER_VALIDATE_BOOLEAN);

        $folderTemplate = in_array($source['folder_template'] ?? '', ['accordion_card', 'tree_indent', 'bento_subgrid', 'drilldown_page'], true)
            ? $source['folder_template']
            : $defaults['folder_template'];

        $defaultOpen = $isFolder && filter_var($source['default_open'] ?? false, FILTER_VALIDATE_BOOLEAN);

        return [
            'variant' => $variant,
            'custom_color' => $customColor,
            'highlight_anim' => $highlightAnim,
            'header_template' => $headerTemplate,
            'notice_template' => $noticeTemplate,
            'notice_tone' => $noticeTone,
            'is_folder' => $isFolder,
            'folder_template' => $folderTemplate,
            'default_open' => $defaultOpen,
        ];
    }

    protected function isSafeUrl(string $url): bool
    {
        $url = trim($url);
        if ($url === '') {
            return false;
        }

        return (bool) preg_match('/^(https?:\/\/|mailto:|tel:)/i', $url);
    }

    protected function storeAvatarFile($file): string
    {
        $dir = public_path('uploads/link-hub/avatars');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = 'avatar_' . time() . '_' . Str::random(8) . '.' . $ext;
        $file->move($dir, $filename);

        return 'uploads/link-hub/avatars/' . $filename;
    }

    protected function storeCoverFile($file): string
    {
        $dir = public_path('uploads/link-hub/covers');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'cover_' . time() . '_' . Str::random(8) . '.' . $ext;
        $file->move($dir, $filename);

        return 'uploads/link-hub/covers/' . $filename;
    }

    protected function clonePublicFile(?string $relativePath, string $subDir, string $prefix): ?string
    {
        if (empty($relativePath)) {
            return null;
        }

        $srcAbs = public_path($relativePath);
        if (!File::exists($srcAbs)) {
            return null;
        }

        $destDir = public_path($subDir);
        if (!File::isDirectory($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }

        $ext = strtolower(pathinfo($srcAbs, PATHINFO_EXTENSION) ?: 'png');
        $filename = $prefix . '_' . time() . '_' . Str::random(8) . '.' . $ext;
        File::copy($srcAbs, $destDir . DIRECTORY_SEPARATOR . $filename);

        return $subDir . '/' . $filename;
    }

    protected function deletePublicFile(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        $abs = public_path($relativePath);
        if (File::exists($abs)) {
            File::delete($abs);
        }
    }
}

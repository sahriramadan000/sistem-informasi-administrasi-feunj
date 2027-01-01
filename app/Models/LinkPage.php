<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Support\PersistentMedia;

/**
 * Model LinkPage untuk halaman microsite / bio link FEB UNJ
 */
class LinkPage extends Model
{
    use HasFactory;

    public const DEFAULT_APPEARANCE = [
        'bg_mode' => 'theme',
        'bg_color_1' => '#FFF7ED',
        'bg_color_2' => '#FFEDD5',
        'bg_pattern' => 'mesh',
        'button_style' => 'soft_card',
        'avatar_shape' => 'circle',
        'font_family' => 'plus_jakarta',
        'layout_mode' => 'list',
        'footer_text' => 'Fakultas Ekonomi dan Bisnis • Universitas Negeri Jakarta',
        'show_share_button' => true,
        'social_style' => 'icon_squircle',
    ];

    protected $fillable = [
        'slug',
        'title',
        'bio',
        'avatar_path',
        'cover_path',
        'theme',
        'accent_color',
        'appearance',
        'show_verified_badge',
        'pin_hash',
        'is_active',
        'view_count',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'appearance' => 'array',
        'show_verified_badge' => 'boolean',
        'is_active' => 'boolean',
        'view_count' => 'integer',
    ];

    protected $hidden = [
        'pin_hash',
    ];

    public function items()
    {
        return $this->hasMany(LinkItem::class, 'link_page_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function dailyStats()
    {
        return $this->hasMany(LinkPageDailyStat::class, 'link_page_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function hasPin(): bool
    {
        return !empty($this->pin_hash);
    }

    public function getAvatarUrlAttribute(): string
    {
        if (!empty($this->avatar_path)) {
            return PersistentMedia::publicUrl($this->avatar_path) ?? asset('logo-unj.png');
        }

        return asset('logo-unj.png');
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (!empty($this->cover_path)) {
            return PersistentMedia::publicUrl($this->cover_path);
        }

        return null;
    }

    public function getAppearanceConfigAttribute(): array
    {
        return array_merge(self::DEFAULT_APPEARANCE, is_array($this->appearance) ? $this->appearance : []);
    }

    public function getPublicUrlAttribute(): string
    {
        return route('link-hub.public.show', $this->slug);
    }

    /**
     * Tambah 1 view ke total halaman & statistik harian hari ini.
     */
    public function recordView(): void
    {
        $this->increment('view_count');

        $today = now()->toDateString();
        $stat = LinkPageDailyStat::firstOrCreate(
            ['link_page_id' => $this->id, 'stat_date' => $today],
            ['views' => 0, 'clicks' => 0]
        );
        $stat->increment('views');
    }

    /**
     * Tambah 1 klik ke statistik harian halaman hari ini.
     */
    public function recordClick(): void
    {
        $today = now()->toDateString();
        $stat = LinkPageDailyStat::firstOrCreate(
            ['link_page_id' => $this->id, 'stat_date' => $today],
            ['views' => 0, 'clicks' => 0]
        );
        $stat->increment('clicks');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model LinkItem untuk blok tautan, header kategori, pengumuman, dan sosmed pada Link Hub
 */
class LinkItem extends Model
{
    use HasFactory;

    public const DEFAULT_STYLE = [
        'variant' => 'default',
        'custom_color' => null,
        'highlight_anim' => 'none',
        'header_template' => 'divider_center',
        'notice_template' => 'accent_left',
        'notice_tone' => 'theme',
        'is_folder' => false,
        'folder_template' => 'accordion_card',
        'default_open' => false,
    ];

    protected $fillable = [
        'link_page_id',
        'parent_id',
        'type',
        'label',
        'subtitle',
        'url',
        'icon',
        'badge_text',
        'style_options',
        'sort_order',
        'is_active',
        'starts_at',
        'ends_at',
        'click_count',
    ];

    protected $casts = [
        'parent_id' => 'integer',
        'style_options' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'click_count' => 'integer',
    ];

    public function page()
    {
        return $this->belongsTo(LinkPage::class, 'link_page_id');
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function getStyleConfigAttribute(): array
    {
        return array_merge(self::DEFAULT_STYLE, is_array($this->style_options) ? $this->style_options : []);
    }

    /**
     * Cek apakah item sedang aktif dan berada dalam jadwal tayang (jika diatur).
     */
    public function isCurrentlyVisible(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();
        if ($this->starts_at && $now->lt($this->starts_at)) {
            return false;
        }
        if ($this->ends_at && $now->gt($this->ends_at)) {
            return false;
        }

        return true;
    }
}

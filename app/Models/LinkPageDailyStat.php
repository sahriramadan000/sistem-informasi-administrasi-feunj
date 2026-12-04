<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model agregat kunjungan & klik harian per LinkPage (ringan untuk database)
 */
class LinkPageDailyStat extends Model
{
    protected $fillable = [
        'link_page_id',
        'stat_date',
        'views',
        'clicks',
    ];

    protected $casts = [
        'stat_date' => 'date',
        'views' => 'integer',
        'clicks' => 'integer',
    ];

    public function page()
    {
        return $this->belongsTo(LinkPage::class, 'link_page_id');
    }
}

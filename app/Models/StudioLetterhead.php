<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Model StudioLetterhead untuk master gambar Kop Surat pada Studio Surat (SIPERMAWA)
 * serta kop resmi Tanda Terima Pengambilan Ijazah (maksimal 1 aktif).
 */
class StudioLetterhead extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'file_path',
        'is_active',
        'use_for_ijazah_receipt',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'use_for_ijazah_receipt' => 'boolean',
    ];

    /**
     * Scope untuk kop surat yang aktif di Studio.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk kop surat aktif yang dipilih untuk Tanda Terima Ijazah.
     */
    public function scopeReceiptDefault($query)
    {
        return $query->where('is_active', true)->where('use_for_ijazah_receipt', true);
    }

    /**
     * Ambil satu kop surat aktif untuk Tanda Terima Ijazah (memastikan file masih ada di disk).
     */
    public static function getActiveReceiptLetterhead(): ?self
    {
        $letterhead = static::receiptDefault()->orderByDesc('updated_at')->first();
        if (!$letterhead || !$letterhead->file_path) {
            return null;
        }

        if (!File::exists(public_path($letterhead->file_path))) {
            return null;
        }

        return $letterhead;
    }

    /**
     * Deteksi mode layout cetak tanda terima berdasarkan rasio gambar:
     * - full_page: gambar vertikal/A4 penuh (tinggi/lebar >= 0.65)
     * - header: strip header kop surat memanjang
     */
    public function getReceiptLayoutMode(): string
    {
        $absPath = $this->file_path ? public_path($this->file_path) : null;
        if (!$absPath || !File::exists($absPath)) {
            return 'header';
        }

        $size = @getimagesize($absPath);
        if (!$size || empty($size[0]) || empty($size[1])) {
            return 'header';
        }

        $ratio = $size[1] / max(1, $size[0]);

        return $ratio >= 0.65 ? 'full_page' : 'header';
    }

    /**
     * Aktifkan kop ini sebagai satu-satunya Kop Tanda Terima Ijazah secara atomik.
     */
    public function activateForReceipt(): void
    {
        DB::transaction(function () {
            static::where('id', '!=', $this->id)
                ->where('use_for_ijazah_receipt', true)
                ->update(['use_for_ijazah_receipt' => false]);

            $this->update([
                'is_active' => true,
                'use_for_ijazah_receipt' => true,
            ]);
        });
    }

    /**
     * URL publik berkas kop surat.
     */
    public function getFileUrlAttribute(): string
    {
        return asset($this->file_path);
    }
}

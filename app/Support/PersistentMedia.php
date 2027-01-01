<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Helper penyimpanan media unggahan persisten di luar folder `public/`
 * agar file tidak ikut terhapus atau tertimpa saat deploy / git pull.
 * Tetap backward-compatible dengan path legacy `uploads/...` di `public/uploads/`.
 */
class PersistentMedia
{
    public const ROOT_PREFIX = 'persistent/';

    public const ALLOWED_FOLDERS = [
        'studio/letterheads',
        'certificates/stamps',
        'certificates/signatures',
        'link-hub/avatars',
        'link-hub/covers',
    ];

    public const ALLOWED_EXTENSIONS = [
        'png', 'jpg', 'jpeg', 'webp', 'gif',
    ];

    /**
     * Simpan UploadedFile ke `storage/app/persistent/{folder}/{filename}`.
     */
    public static function storeUploadedFile(UploadedFile $file, string $folder, string $filename): string
    {
        $folder = self::normalizeFolder($folder);
        $safeFilename = basename($filename);
        $dir = storage_path('app/' . self::ROOT_PREFIX . $folder);

        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $file->move($dir, $safeFilename);

        return self::ROOT_PREFIX . $folder . '/' . $safeFilename;
    }

    /**
     * Resolve path absolut file pada `storage/app/persistent/` atau fallback legacy `public/uploads/`.
     */
    public static function resolveAbsolutePath(?string $storedPath): ?string
    {
        if (empty($storedPath)) {
            return null;
        }

        $normalized = ltrim(str_replace('\\', '/', trim($storedPath)), '/');
        if ($normalized === '' || str_contains($normalized, "\0") || str_contains($normalized, '..')) {
            return null;
        }

        if (str_starts_with($normalized, self::ROOT_PREFIX)) {
            $relative = substr($normalized, strlen(self::ROOT_PREFIX));
            if (!self::isAllowedRelativePath($relative)) {
                return null;
            }

            $baseDir = realpath(storage_path('app/persistent'));
            $candidate = storage_path('app/' . self::ROOT_PREFIX . $relative);
            $real = realpath($candidate);

            if ($real !== false && $baseDir !== false) {
                $baseNormalized = rtrim(str_replace('\\', '/', $baseDir), '/') . '/';
                $realNormalized = str_replace('\\', '/', $real);
                if (str_starts_with($realNormalized, $baseNormalized) && is_file($real)) {
                    return $real;
                }

                return null;
            }

            return is_file($candidate) ? $candidate : null;
        }

        if (str_starts_with($normalized, 'uploads/')) {
            $relativeFromUploads = substr($normalized, strlen('uploads/'));

            if (self::isAllowedRelativePath($relativeFromUploads)) {
                $migratedCandidate = storage_path('app/' . self::ROOT_PREFIX . $relativeFromUploads);
                if (is_file($migratedCandidate)) {
                    return $migratedCandidate;
                }
            }

            $publicBase = realpath(public_path('uploads'));
            $legacyCandidate = public_path($normalized);
            $realLegacy = realpath($legacyCandidate);

            if ($realLegacy !== false && $publicBase !== false) {
                $baseNormalized = rtrim(str_replace('\\', '/', $publicBase), '/') . '/';
                $realNormalized = str_replace('\\', '/', $realLegacy);
                if (str_starts_with($realNormalized, $baseNormalized) && is_file($realLegacy)) {
                    return $realLegacy;
                }

                return null;
            }

            return is_file($legacyCandidate) ? $legacyCandidate : null;
        }

        return null;
    }

    /**
     * Cek apakah file fisik benar-benar ada.
     */
    public static function exists(?string $storedPath): bool
    {
        $abs = self::resolveAbsolutePath($storedPath);

        return $abs !== null && File::exists($abs);
    }

    /**
     * Hapus file fisik secara aman.
     */
    public static function delete(?string $storedPath): void
    {
        $abs = self::resolveAbsolutePath($storedPath);
        if ($abs !== null && File::exists($abs)) {
            File::delete($abs);
        }
    }

    /**
     * Gandakan file (baru atau legacy) ke folder persisten tujuan.
     */
    public static function cloneFile(?string $storedPath, string $destFolder, string $prefix): ?string
    {
        $srcAbs = self::resolveAbsolutePath($storedPath);
        if ($srcAbs === null || !File::exists($srcAbs)) {
            return null;
        }

        $folder = self::normalizeFolder($destFolder);
        $destDir = storage_path('app/' . self::ROOT_PREFIX . $folder);
        if (!File::isDirectory($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }

        $ext = strtolower(pathinfo($srcAbs, PATHINFO_EXTENSION) ?: 'png');
        if (!in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            $ext = 'png';
        }

        $filename = $prefix . '_' . time() . '_' . Str::random(8) . '.' . $ext;
        File::copy($srcAbs, $destDir . DIRECTORY_SEPARATOR . $filename);

        return self::ROOT_PREFIX . $folder . '/' . $filename;
    }

    /**
     * Hasilkan URL publik gambar (via route Laravel untuk file persisten, atau asset() untuk legacy).
     */
    public static function publicUrl(?string $storedPath): ?string
    {
        if (empty($storedPath)) {
            return null;
        }

        $normalized = ltrim(str_replace('\\', '/', trim($storedPath)), '/');

        if (str_starts_with($normalized, self::ROOT_PREFIX)) {
            $relative = substr($normalized, strlen(self::ROOT_PREFIX));

            return route('media.persistent', ['path' => $relative]);
        }

        if (str_starts_with($normalized, 'uploads/')) {
            $relativeFromUploads = substr($normalized, strlen('uploads/'));
            if (self::isAllowedRelativePath($relativeFromUploads)) {
                $migratedCandidate = storage_path('app/' . self::ROOT_PREFIX . $relativeFromUploads);
                if (is_file($migratedCandidate)) {
                    return route('media.persistent', ['path' => $relativeFromUploads]);
                }
            }
        }

        return asset($normalized);
    }

    /**
     * Validasi path relatif terhadap daftar folder & ekstensi gambar yang diizinkan.
     */
    public static function isAllowedRelativePath(string $relative): bool
    {
        $clean = ltrim(str_replace('\\', '/', $relative), '/');
        if ($clean === '' || str_contains($clean, "\0") || str_contains($clean, '..')) {
            return false;
        }

        $ext = strtolower(pathinfo($clean, PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
            return false;
        }

        foreach (self::ALLOWED_FOLDERS as $folder) {
            if (str_starts_with($clean, $folder . '/')) {
                return true;
            }
        }

        return false;
    }

    protected static function normalizeFolder(string $folder): string
    {
        $clean = trim(str_replace('\\', '/', $folder), '/');
        if (!in_array($clean, self::ALLOWED_FOLDERS, true)) {
            throw new \InvalidArgumentException("Folder media persisten tidak diizinkan: {$clean}");
        }

        return $clean;
    }
}

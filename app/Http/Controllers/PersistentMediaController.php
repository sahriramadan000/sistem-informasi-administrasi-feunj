<?php

namespace App\Http\Controllers;

use App\Support\PersistentMedia;

/**
 * Menyajikan file gambar unggahan persisten dari `storage/app/persistent/`
 * dengan validasi folder whitelist dan pencegahan path traversal.
 */
class PersistentMediaController extends Controller
{
    public function show(string $path)
    {
        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if (!PersistentMedia::isAllowedRelativePath($normalized)) {
            abort(404);
        }

        $absPath = PersistentMedia::resolveAbsolutePath(PersistentMedia::ROOT_PREFIX . $normalized);
        if (!$absPath) {
            abort(404);
        }

        return response()->file($absPath, [
            'Cache-Control' => 'public, max-age=604800',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}

<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class StorageHelper
{
    /**
     * Store a file and ensure it's accessible from public_html.
     * Handles both local dev and cPanel LiteSpeed production.
     */
    public static function storePublic($file, string $folder = 'uploads'): string
    {
        // Store to storage/app/public
        $path = $file->store($folder, 'public');

        // On cPanel with LiteSpeed, copy directly to public_html/storage
        $publicHtmlStorage = dirname(public_path()) . '/public_html/storage';
        if (is_dir($publicHtmlStorage)) {
            $dest = $publicHtmlStorage . '/' . $path;
            if (!is_dir(dirname($dest))) {
                mkdir(dirname($dest), 0775, true);
            }
            copy(Storage::disk('public')->path($path), $dest);
        }

        return '/storage/' . $path;
    }
}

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

        // Try multiple possible public_html/storage locations
        $possiblePaths = [
            '/home/' . get_current_user() . '/public_html/storage',  // cPanel standard
            dirname(dirname(public_path())) . '/public_html/storage', // one level up from project
            public_path('storage'),                                    // local symlink
        ];

        foreach ($possiblePaths as $publicStorage) {
            if (is_dir($publicStorage) && $publicStorage !== public_path('storage')) {
                $dest = $publicStorage . '/' . $path;
                if (!is_dir(dirname($dest))) {
                    mkdir(dirname($dest), 0775, true);
                }
                copy(Storage::disk('public')->path($path), $dest);
                break;
            }
        }

        return '/storage/' . $path;
    }
}

<?php

use App\Helpers\LocaleHelper;

if (!function_exists('ls')) {
    /**
     * Get localised value from the $settings array.
     * Automatically picks _am or _ti suffix based on the active locale.
     * Falls back to English if the localised value is empty.
     *
     * Usage in Blade:  {{ ls($settings, 'hero_badge') }}
     */
    function ls(array $settings, string $key, string $fallback = ''): string
    {
        return LocaleHelper::setting($settings, $key, $fallback);
    }
}

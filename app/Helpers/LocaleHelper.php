<?php

namespace App\Helpers;

class LocaleHelper
{
    /**
     * Get localised value from settings array.
     * Falls back to English if the localised key is empty.
     *
     * Usage in Blade:  locale($settings, 'hero_badge')
     */
    public static function setting(array $settings, string $key, string $fallback = ''): string
    {
        $locale = app()->getLocale();

        if ($locale !== 'en') {
            $localisedValue = $settings["{$key}_{$locale}"] ?? '';
            if (!empty(trim($localisedValue))) {
                return $localisedValue;
            }
        }

        return $settings[$key] ?? $fallback;
    }
}

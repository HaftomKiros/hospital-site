<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;

class CacheHelper
{
    /**
     * Clear all public-facing content caches.
     * Call this after any admin saves content.
     */
    public static function clearContent(): void
    {
        $keys = [
            'site_settings',
            'home_services',
            'home_doctors',
            'home_testimonials',
            'home_facilities',
            'all_doctors',
            'all_doctors_dept',
            'all_services',
            'all_services_simple',
            'all_facilities',
            'all_departments',
            'active_departments',
            'active_vacancies',
        ];

        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }
}

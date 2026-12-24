<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Share site settings with all views — cached for 2 hours
        View::composer('*', function ($view) {
            if (!$view->offsetExists('settings')) {
                try {
                    $settings = Cache::remember('site_settings', 7200, function () {
                        return SiteSetting::getAllAsArray();
                    });
                    $view->with('settings', $settings);
                } catch (\Exception $e) {
                    $view->with('settings', []);
                }
            }
        });
    }
}

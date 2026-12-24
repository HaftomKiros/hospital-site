<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Share site settings with all views (public + admin)
        View::composer('*', function ($view) {
            if (!$view->offsetExists('settings')) {
                try {
                    $view->with('settings', SiteSetting::getAllAsArray());
                } catch (\Exception $e) {
                    $view->with('settings', []);
                }
            }
        });
    }
}

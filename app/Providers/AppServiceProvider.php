<?php

namespace App\Providers;

use App\Helpers\SettingsHelper;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(\App\Services\HCaptchaService::class);
        $this->app->singleton(\App\Services\MediaService::class);
    }

    public function boot(): void
    {
        // Compartir configuraciones del sitio en todas las vistas
        View::composer('*', function ($view) {
            try {
                $settings = SiteSetting::all()->pluck('value', 'key');
                $view->with('siteSettings', $settings);
            } catch (\Exception $e) {
                $view->with('siteSettings', collect());
            }
        });

        // Policy para admin-only
        \Illuminate\Support\Facades\Gate::define('admin-only', function ($user) {
            return $user->hasRole('admin');
        });
    }
}

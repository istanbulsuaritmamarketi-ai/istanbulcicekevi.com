<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Schema::defaultStringLength(191);

        if (config('app.name') === 'Laravel' || empty(config('app.name'))) {
            config(['app.name' => 'İstanbul Çiçek Evi']);
        }

        // Share settings dynamically when rendering views (cached, safe for CLI & live updates)
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            if (! array_key_exists('siteSettings', $view->getData()) && \Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $settings = \App\Models\Setting::allCached();
                if (! empty($settings['company_name'])) {
                    config(['app.name' => $settings['company_name']]);
                }
                $view->with('siteSettings', $settings);
            }
        });

        if (app()->environment('production')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        \Illuminate\Support\Facades\Gate::define('manage-users', function ($user) {
            return in_array($user->role, ['superadmin', 'admin']);
        });
    }
}

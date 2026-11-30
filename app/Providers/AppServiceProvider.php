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

        // Share settings dynamically when rendering views (cached, safe for CLI & live updates)
        \Illuminate\Support\Facades\View::composer('*', function ($view) {
            if (! array_key_exists('siteSettings', $view->getData()) && \Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $view->with('siteSettings', \App\Models\Setting::allCached());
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

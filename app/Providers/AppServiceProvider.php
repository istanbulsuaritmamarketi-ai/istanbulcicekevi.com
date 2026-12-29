<?php

namespace App\Providers;

use App\Support\Katalog;
use Illuminate\Support\Facades\Blade;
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
        // Yayınlama sonrası çalıştırılan optimize:clear, hazır sayfaları da silsin.
        $this->optimizes(clear: 'sayfa-onbellegi:temizle', key: 'sayfa-onbellegi');

        // Online satış anahtarı: @satisacik ... @else ... @endsatisacik (bkz. config/katalog.php)
        Blade::if('satisacik', fn (): bool => Katalog::satisAcik());

        \Illuminate\Support\Facades\Schema::defaultStringLength(191);

        if (config('app.name') === 'Laravel' || empty(config('app.name'))) {
            config(['app.name' => 'İstanbul Çiçek Evi']);
        }

        // Admin/katalog değişikliklerinde misafir sayfa ve vitrin önbelleğini temizle
        foreach ([
            \App\Models\Product::class,
            \App\Models\ProductImage::class,
            \App\Models\Banner::class,
            \App\Models\Category::class,
            \App\Models\Faq::class,
            \App\Models\Review::class,
            \App\Models\Setting::class,
            \App\Models\Region::class,
            \App\Models\Page::class,
        ] as $cacheModel) {
            $cacheModel::saved(fn () => \App\Http\Middleware\GuestPageCache::flushAll());
            $cacheModel::deleted(fn () => \App\Http\Middleware\GuestPageCache::flushAll());
        }

        // Share settings once per request (cached, safe for CLI & live updates)
        $lastRequestObjId = null;
        \Illuminate\Support\Facades\View::composer('*', function ($view) use (&$lastRequestObjId) {
            $reqObjId = app()->bound('request') ? spl_object_id(request()) : null;
            if ($reqObjId !== null && $lastRequestObjId === $reqObjId) {
                return;
            }
            $lastRequestObjId = $reqObjId;

            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $settings = \App\Models\Setting::allCached();
                if (! empty($settings['company_name'])) {
                    config(['app.name' => $settings['company_name']]);
                }
                \Illuminate\Support\Facades\View::share('siteSettings', $settings);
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

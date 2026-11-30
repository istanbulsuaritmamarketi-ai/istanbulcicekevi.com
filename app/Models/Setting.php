<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;
    protected $guarded = [];

    private const CACHE_KEY = 'site_settings_cache';

    protected static function booted(): void
    {
        static::saved(fn () => static::clearCache());
        static::deleted(fn () => static::clearCache());
    }

    /**
     * Tüm ayarları önbellekli olarak key => value dizisi halinde getirir.
     *
     * @return array<string, mixed>
     */
    public static function allCached(): array
    {
        return Cache::remember(self::CACHE_KEY, 3600, function () {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }

    /**
     * Belirli bir ayar değerini getirir.
     */
    public static function getValue(string $key, mixed $default = null): mixed
    {
        $settings = static::allCached();
        if (array_key_exists($key, $settings) && $settings[$key] !== null && $settings[$key] !== '') {
            return $settings[$key];
        }
        return $default;
    }

    /**
     * Ayar değerini oluşturur veya günceller, önbelleği temizler.
     */
    public static function setValue(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        static::clearCache();
    }

    /**
     * Ayar önbelleğini temizler.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}

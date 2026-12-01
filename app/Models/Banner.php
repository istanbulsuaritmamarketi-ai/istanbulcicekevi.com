<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'hide_text_overlay' => 'boolean',
        'order' => 'integer',
    ];

    public const PLACEMENTS = [
        'hero_main' => [
            'label' => '1. Sol Ana Hero Banner (Bento Büyük)',
            'short' => 'Sol Ana Hero',
            'size_hint' => 'Önerilen: ~780×456 px (16:9 / 1.7:1)',
            'color' => 'rose',
        ],
        'hero_top_right' => [
            'label' => '2. Sağ Üst Bento Banner',
            'short' => 'Sağ Üst Bento',
            'size_hint' => 'Önerilen: ~460×222 px (2:1 Yatay)',
            'color' => 'amber',
        ],
        'hero_bottom_right' => [
            'label' => '3. Sağ Alt Bento Banner',
            'short' => 'Sağ Alt Bento',
            'size_hint' => 'Önerilen: ~460×222 px (2:1 Yatay)',
            'color' => 'purple',
        ],
        'triple_promo' => [
            'label' => '4. Üçlü Kategori Promo Şeridi (Hero Altı)',
            'short' => '3\'lü Kategori Banner',
            'size_hint' => 'Önerilen: ~410×160 px (2.5:1 Yatay)',
            'color' => 'teal',
        ],
        'quick_circle' => [
            'label' => '5. Yuvarlak Hızlı Kategori Kısayolları',
            'short' => 'Yuvarlak Kısayollar',
            'size_hint' => 'Önerilen: 400×400 px (Kare Ürün / İkon)',
            'color' => 'pink',
        ],
        'wide_banner' => [
            'label' => '6. Alt Geniş Kampanya / Stüdyo Bannerı',
            'short' => 'Alt Geniş Banner',
            'size_hint' => 'Önerilen: ~1280×320 px (4:1 Panoramik)',
            'color' => 'emerald',
        ],
    ];

    public function getImageUrlAttribute(): string
    {
        if (!$this->image_path) {
            return asset('images/logo.png');
        }
        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }
        $trimmed = ltrim($this->image_path, '/');
        if (str_starts_with($trimmed, 'storage/') || str_starts_with($trimmed, 'images/')) {
            return asset($trimmed);
        }
        if (file_exists(public_path('images/' . $trimmed))) {
            return asset('images/' . $trimmed);
        }
        return asset('storage/' . $trimmed);
    }

    public function getPlacementLabelAttribute(): string
    {
        return self::PLACEMENTS[$this->placement]['short'] ?? $this->placement ?? 'Genel';
    }
}

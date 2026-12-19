<?php

namespace Database\Seeders;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class RemoveNonLogoProductsSeeder extends Seeder
{
    /**
     * İstenmeyen 20.png - 25.png logosuz seeder ürünlerini kaldırır;
     * eski taslak 26.png - 32.png kayıtlarını temizleyip güncel "ekstra oğuz amca"
     * fiyatlarıyla (KDV dahil) yeniden kurar.
     *
     * Kullanıcının panelden kendi eklediği ürünlere, 1.png - 19.png logolu ürünlere,
     * yazılara, yasal metinlere ve ayarlara ASLA dokunmaz.
     */
    public function run(): void
    {
        $removedSlugs = [
            '15-kirmizi-gul-beyaz-gold-origami-buket',
            'cam-vazoda-11li-gunes-aycicegi-ve-kuru-portakal',
            'beyaz-gold-origami-9lu-aycicegi-buketi',
            'beyaz-ambalajda-krizantem-ve-papatya-buketi',
            'siyah-gold-origami-11li-aycicegi-buketi',
            'dogal-kraft-9lu-aycicegi-ve-lavanta-buketi',
        ];

        $refreshStudioSlugs = [
            'renkli-krizantem-ve-3lu-gul-buketi-beyaz-ambalaj',
            'gerbera-3lu-gul-ve-krizantem-buketi-haki-kraft',
            '15-kirmizi-bordo-gul-yogun-cipso-siyah-ambalaj',
            '101-kirmizi-ithal-gul-dev-vip-buket',
            'kis-yilbasi-konsepti-gul-kozalak-tarcin-buketi',
            'beyaz-gerbera-palmiye-ayakli-acilis-celengi',
            'kirmizi-beyaz-gerbera-ayakli-acilis-celengi',
        ];

        $removedPaths = array_map(fn ($i) => "products/{$i}.png", range(20, 25));
        $refreshPaths = array_map(fn ($i) => "products/{$i}.png", range(26, 32));

        $targets = Product::where(function ($q) use ($removedSlugs, $refreshStudioSlugs, $removedPaths, $refreshPaths) {
            $q->whereIn('slug', array_merge($removedSlugs, $refreshStudioSlugs))
                ->orWhereIn('image_path', array_merge($removedPaths, $refreshPaths));
        })->get();

        $deletedIds = [];
        foreach ($targets as $product) {
            $isRefreshTarget = in_array($product->slug, $refreshStudioSlugs, true)
                || in_array($product->image_path, $refreshPaths, true);

            if (OrderItem::where('product_id', $product->id)->exists()) {
                if (! $isRefreshTarget) {
                    $deletedIds[] = $product->id;
                    $product->update(['is_active' => false, 'in_stock' => false]);
                }
                continue;
            }

            $deletedIds[] = $product->id;
            $product->images()->delete();
            $product->reviews()->delete();
            $product->brands()->detach();
            $product->delete();
        }

        // 19 logolu ürün + güncel fiyatlı 7 "ekstra oğuz amca" ürününü ekle
        $this->call(FloristSeeder::class);

        // Kaldırılan 20..25 ürünlerine bakan vitrin ayarları varsa geçerli ürünle onar
        if (! empty($deletedIds)) {
            $fallback = Product::where('slug', 'siyah-kadife-kalp-kutuda-39-kirmizi-gul')->first();
            foreach (['top_deal_1', 'top_deal_2', 'top_deal_3', 'top_deal_4', 'flash_deal_product_id'] as $key) {
                $val = Setting::getValue($key);
                if ($fallback && $val && in_array((int) $val, $deletedIds, true)) {
                    Setting::setValue($key, (string) $fallback->id);
                }
            }

            $featuredJson = Setting::getValue('home_featured_product_ids');
            if ($featuredJson) {
                $ids = json_decode($featuredJson, true);
                if (is_array($ids)) {
                    $filtered = array_values(array_diff(array_map('intval', $ids), $deletedIds));
                    if (count($filtered) !== count($ids)) {
                        Setting::setValue('home_featured_product_ids', json_encode($filtered));
                    }
                }
            }
        }

        Setting::clearCache();
    }
}

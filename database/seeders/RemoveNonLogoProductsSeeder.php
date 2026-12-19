<?php

namespace Database\Seeders;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class RemoveNonLogoProductsSeeder extends Seeder
{
    /**
     * Yalnızca üzerinde istanbulcicekevi.com logosu bulunmayan seeder ürünlerini (20.png - 32.png)
     * kaldırır; kullanıcının panelden kendi eklediği ürünlere, 1.png - 19.png logolu ürünlere,
     * yazılara, yasal metinlere ve ayarlara DOKUNMAZ.
     */
    public function run(): void
    {
        $nonLogoSlugs = [
            '15-kirmizi-gul-beyaz-gold-origami-buket',
            'cam-vazoda-11li-gunes-aycicegi-ve-kuru-portakal',
            'beyaz-gold-origami-9lu-aycicegi-buketi',
            'beyaz-ambalajda-krizantem-ve-papatya-buketi',
            'siyah-gold-origami-11li-aycicegi-buketi',
            'dogal-kraft-9lu-aycicegi-ve-lavanta-buketi',
            'renkli-krizantem-ve-3lu-gul-buketi-beyaz-ambalaj',
            'gerbera-3lu-gul-ve-krizantem-buketi-haki-kraft',
            '15-kirmizi-bordo-gul-yogun-cipso-siyah-ambalaj',
            '101-kirmizi-ithal-gul-dev-vip-buket',
            'kis-yilbasi-konsepti-gul-kozalak-tarcin-buketi',
            'beyaz-gerbera-palmiye-ayakli-acilis-celengi',
            'kirmizi-beyaz-gerbera-ayakli-acilis-celengi',
        ];

        $nonLogoImagePaths = array_map(fn ($i) => "products/{$i}.png", range(20, 32));

        $targets = Product::where(function ($q) use ($nonLogoSlugs, $nonLogoImagePaths) {
            $q->whereIn('slug', $nonLogoSlugs)
                ->orWhereIn('image_path', $nonLogoImagePaths);
        })->get();

        $removedIds = [];
        foreach ($targets as $product) {
            $removedIds[] = $product->id;
            $product->images()->delete();

            if (OrderItem::where('product_id', $product->id)->exists()) {
                $product->update(['is_active' => false, 'in_stock' => false]);
            } else {
                $product->reviews()->delete();
                $product->brands()->detach();
                $product->delete();
            }
        }

        // Önce 19 logolu ürünün veritabanında eksiksiz olduğundan emin ol (ezmeden)
        $this->call(FloristSeeder::class);

        // Kaldırılan ürünlere işaret eden vitrin referansları varsa yalnızca o referansı onar
        if (! empty($removedIds)) {
            $fallback = Product::where('slug', 'siyah-kadife-kalp-kutuda-39-kirmizi-gul')->first();
            foreach (['top_deal_1', 'top_deal_2', 'top_deal_3', 'top_deal_4', 'flash_deal_product_id'] as $key) {
                $val = Setting::getValue($key);
                if ($fallback && $val && in_array((int) $val, $removedIds, true)) {
                    Setting::setValue($key, (string) $fallback->id);
                }
            }

            $featuredJson = Setting::getValue('home_featured_product_ids');
            if ($featuredJson) {
                $ids = json_decode($featuredJson, true);
                if (is_array($ids)) {
                    $filtered = array_values(array_diff(array_map('intval', $ids), $removedIds));
                    if (count($filtered) !== count($ids)) {
                        Setting::setValue('home_featured_product_ids', json_encode($filtered));
                    }
                }
            }
        }

        Setting::clearCache();
    }
}

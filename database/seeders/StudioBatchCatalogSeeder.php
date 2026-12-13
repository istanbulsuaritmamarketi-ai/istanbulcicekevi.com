<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StudioBatchCatalogSeeder extends Seeder
{
    /**
     * Mevcut hiçbir ürünü, yazıyı veya ayarı ezmeden yalnızca yeni eklenen
     * stüdyo formatlı e-ticaret ürünlerini (26.png - 32.png) güvenle ekler.
     */
    public function run(): void
    {
        $categoryDefaults = [
            'gul-buketleri' => [
                'name' => 'Gül Buketleri',
                'description' => 'Tek gül 200 TL birim esaslı, taze kırmızı ithal güllerle hazırlanmış lüks buket koleksiyonu.',
                'image_path' => 'products/6.png',
                'sort_order' => 1,
            ],
            'mevsim-cicekleri-ve-lilyum' => [
                'name' => 'Mevsim Çiçekleri & Lilyum',
                'description' => 'Casablanca lilyumlar, güneş ayçiçeği buketleri, mis kokulu nergisler ve kır çiçekleri.',
                'image_path' => 'products/14.png',
                'sort_order' => 4,
            ],
            'acilis-dugun-ve-celenk' => [
                'name' => 'Açılış, Düğün & Çelenk',
                'description' => 'İş yeri açılışı, davet ve protokol törenleri için gösterişli ayaklı kristal vazo ve çelenk tasarımları.',
                'image_path' => 'products/1.png',
                'sort_order' => 5,
            ],
        ];

        $catModels = [];
        foreach ($categoryDefaults as $slug => $defaults) {
            $existingCat = Category::where('slug', $slug)
                ->orWhere('name', $defaults['name'])
                ->first();

            $catModels[$slug] = $existingCat ?: Category::create(
                array_merge($defaults, [
                    'slug' => $slug,
                    'is_active' => true,
                ])
            );
        }

        $products = [
            [
                'category_slug' => 'mevsim-cicekleri-ve-lilyum',
                'name' => "Renkli Krizantem ve 3'lü Özel Gül Buketi — Beyaz Tasarım Ambalaj",
                'slug' => 'renkli-krizantem-ve-3lu-gul-buketi-beyaz-ambalaj',
                'short_description' => 'Sarı, lila, beyaz ve bronz ponpon krizantemler ile 3 adet seçme gülün (beyaz, pembe ve bordo) mat beyaz tasarım ambalajla zarif uyumu.',
                'description' => '<p>Canlı mevsim krizantemlerinin neşesini beyaz, pudra pembe ve koyu kırmızı 3 özel gülle buluşturan <strong>Renkli Krizantem ve 3\'lü Gül Buketi</strong>, mat beyaz buket kağıdı ve beyaz saten kurdelesiyle her ortama taze bir enerji katar.</p><h3>Buket Özellikleri</h3><ul><li>3 adet taze seçme gül (beyaz, pembe ve koyu kırmızı)</li><li>Sarı, lila, beyaz ve bronz mevsim krizantemleri</li><li>Mat beyaz florist ambalajı ve beyaz saten fiyonk bağlama</li><li>Aynı gün teslimat ve ücretsiz kişisel not kartı dahil</li></ul>',
                'price' => 1690.00,
                'campaign_price' => 1450.00,
                'image_path' => 'products/26.png',
                'custom_badge' => 'Yeni Tasarım',
                'warranty_period' => '10+ Gün Tazelik',
                'technical_features' => "• Gül İçeriği: 1 Beyaz, 1 Pudra Pembe & 1 Bordo Kırmızı Gül (3 Adet)\n• Eşlik Eden Çiçekler: Sarı, Lila, Beyaz & Bronz Krizantemler\n• Ambalaj: Mat Beyaz Tasarım Kağıdı & Beyaz Saten Fiyonk\n• Boyut: Yaklaşık 45 - 50 cm Yükseklik\n• Teslimat: İstanbul 39 İlçeye Aynı Gün Teslimat",
            ],
            [
                'category_slug' => 'mevsim-cicekleri-ve-lilyum',
                'name' => "Kırmızı & Beyaz Gerbera, 3'lü Gül ve Krizantem Buketi — Haki Kraft",
                'slug' => 'gerbera-3lu-gul-ve-krizantem-buketi-haki-kraft',
                'short_description' => '2 kırmızı ve 2 büyük beyaz gerbera, 3 adet seçme gül, mor top krizantemler ve ruskus dallarıyla haki yeşil-kraft tasarım sarımında.',
                'description' => '<p>Modern haki yeşil ve doğal kraft ikili ambalajıyla öne çıkan <strong>Gerbera, 3\'lü Gül &amp; Krizantem Buketi</strong>, iri beyaz ve kırmızı gerberaları pembe-beyaz-bordo güller ve mor ponponlarla zenginleştirir.</p><h3>Buket Özellikleri</h3><ul><li>2 adet büyük beyaz ve 2 adet canlı kırmızı gerbera</li><li>3 adet seçme gül (beyaz, pembe, bordo kırmızı)</li><li>Lila, sarı ve mor mevsim krizantemleri + bol ruskus yeşilliği</li><li>Çift renk haki yeşil &amp; kraft ambalaj ve uyumlu fiyonk kurdele</li></ul>',
                'price' => 1890.00,
                'campaign_price' => 1590.00,
                'image_path' => 'products/27.png',
                'custom_badge' => 'Renkli Koleksiyon',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: 2 Kırmızı Gerbera, 2 Beyaz Gerbera, 3 Gül & Mor/Sarı Krizantem\n• Ambalaj: İkili Haki Yeşil & Doğal Kraft Kağıt + Saten Kurdele\n• Boyut: Yaklaşık 48 - 55 cm Yükseklik\n• Teslimat: İstanbul İçi Aynı Gün VIP Teslimat",
            ],
            [
                'category_slug' => 'gul-buketleri',
                'name' => '15 Kırmızı Bordo Gül & Yoğun Cipso Buketi — Siyah Saten Ambalaj',
                'slug' => '15-kirmizi-bordo-gul-yogun-cipso-siyah-ambalaj',
                'short_description' => '15 adet kadife dokulu bordo kırmızı gül (tek gül 200 TL bazlı), bulut formunda yoğun beyaz cipsofilya ve parlak siyah tasarım ambalajda.',
                'description' => '<p>Derin bordo-kırmızı gül tonlarının beyaz cipsofilya bulutu ve parlak siyah saten ambalajla yarattığı güçlü kontrast sayesinde <strong>15 Kırmızı Bordo Gül &amp; Yoğun Cipso Buketi</strong>, romantik sürprizler için etkileyici bir seçimdir.</p><h3>Buket Özellikleri</h3><ul><li>15 adet taze kadife bordo-kırmızı gül (tek gül 200 TL birim bazlı)</li><li>Hacimli beyaz cipsofilya (bebek nefesi) halesi ve canlı ruskus yeşillikleri</li><li>Parlak siyah saten buket kağıdı &amp; siyah kurdele fiyonk</li></ul>',
                'price' => 3490.00,
                'campaign_price' => 2990.00,
                'image_path' => 'products/28.png',
                'custom_badge' => 'VIP Bordo Gül',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Gül Sayısı: 15 Adet Bordo Kırmızı Gül (Tek Gül 200 TL Bazlı)\n• Yan Çiçekler: Yoğun Beyaz Cipsofilya & Parlak Yeşillikler\n• Ambalaj: Parlak Siyah Saten Buket Kağıdı & Siyah Fiyonk\n• Boyut: Yaklaşık 50 - 55 cm Yükseklik\n• Teslimat: Aynı Gün Seçilen Saat Diliminde VIP Kurye",
            ],
            [
                'category_slug' => 'gul-buketleri',
                'name' => '101 Kırmızı İthal Gül Dev VIP Buket — Gold Çizgili Siyah Ambalaj',
                'slug' => '101-kirmizi-ithal-gul-dev-vip-buket',
                'short_description' => '101 adet birinci sınıf kırmızı ithal Ekvador gülü (tek gül 200 TL bazlı), altın-krem cipsofilya halesi ve gold çizgili mat siyah dev buket.',
                'description' => '<p>Evlilik teklifi, yıldönümü ve en özel anların taçlandırıcısı <strong>101 Kırmızı İthal Gül Dev VIP Buketi</strong>, kusursuz yuvarlak kubbe formuyla 101 adet seçme kırmızı gülü altın çizgili mat siyah ambalaj içinde sunar.</p><h3>Buket Özellikleri</h3><ul><li>101 adet birinci sınıf büyük kafalı kırmızı ithal gül (tek gül 200 TL bazlı)</li><li>Çevresinde ince krem-altın cipsofilya çerçeve</li><li>Altın kenar şeritli çok katmanlı mat siyah VIP ambalaj ve siyah saten fiyonk</li><li>İstanbul içi VIP araçla ücretsiz özel teslimat</li></ul>',
                'price' => 22990.00,
                'campaign_price' => 20200.00,
                'image_path' => 'products/29.png',
                'custom_badge' => '101 Gül VIP Seri',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Gül Sayısı: 101 Adet Taze Kırmızı İthal Gül (Tek Gül 200 TL Birim Esaslı)\n• Yan Çiçekler: Zarif Krem-Altın Cipsofilya Çerçeve\n• Ambalaj: Gold Şeritli Çok Katmanlı Mat Siyah Kağıt & Saten Fiyonk\n• Boyut: 70 - 80 cm Çap / 75 cm Yükseklik\n• Teslimat: Özel VIP Araçla Ücretsiz Teslimat",
            ],
            [
                'category_slug' => 'mevsim-cicekleri-ve-lilyum',
                'name' => 'Kış & Yılbaşı Konsepti 5 Kırmızı Gül, Kozalak & Tarçın Buketi',
                'slug' => 'kis-yilbasi-konsepti-gul-kozalak-tarcin-buketi',
                'short_description' => '5 adet bordo kırmızı gül (tek gül 200 TL bazlı), kırmızı hypericum meyveleri, gümüş kozalak, kabuk tarçın ve yılbaşı temalı yeşil kurdeleli özel buket.',
                'description' => '<p>Kış ve yeni yıl ruhunu zarif detaylarla yansıtan <strong>Kış &amp; Yılbaşı Konsepti Buket</strong>; koyu kırmızı gülleri tarçın çubukları, simli kozalaklar, kırmızı hypericum dalları ve özel yılbaşı fiyonkuyla bir araya getirir.</p><h3>Buket Özellikleri</h3><ul><li>5 adet koyu kırmızı kadife gül</li><li>Kırmızı hypericum meyveleri, gümüş boyalı doğal çam kozalakları ve kabuk tarçın çubukları</li><li>Altın Greek-key desen kenarlı mat siyah kağıt ve orman yeşili yeni yıl kurdelesi</li></ul>',
                'price' => 2190.00,
                'campaign_price' => 1790.00,
                'image_path' => 'products/30.png',
                'custom_badge' => 'Yılbaşı Özel',
                'warranty_period' => '10+ Gün Tazelik',
                'technical_features' => "• Çiçek & Detay: 5 Adet Bordo Kırmızı Gül, Hypericum, Gümüş Kozalak & Kabuk Tarçın\n• Yeşillik: Fıstık Yeşili Mini Krizantem, Cipso & Ruskus\n• Ambalaj: Gold Desen Kenarlı Mat Siyah Kağıt & Orman Yeşili Konsept Fiyonk\n• Boyut: Yaklaşık 45 - 50 cm Yükseklik",
            ],
            [
                'category_slug' => 'acilis-dugun-ve-celenk',
                'name' => 'Beyaz Gerbera & Palmiye Ayaklı Açılış ve Düğün Çelengi',
                'slug' => 'beyaz-gerbera-palmiye-ayakli-acilis-celengi',
                'short_description' => 'Beyaz dantel pano üzerinde çift kümeli yoğun beyaz gerbera çiçekleri, palmiye yaprakları, tül sarılı ayak ve kurumsal şerit yazısıyla tören çelengi.',
                'description' => '<p>Mağaza açılışı, klinik, ofis, nikah ve davetler için asil beyaz tonlarda hazırlanan <strong>Beyaz Gerbera &amp; Palmiye Ayaklı Çelenk</strong>, gösterişli duruşu ve üzerine ücretsiz yazılan firma/kişi kuşağıyla fark yaratır.</p><h3>Çelenk Özellikleri</h3><ul><li>İki küme halinde yoğun taze beyaz gerbera dizilimi</li><li>Üst ve alt kısımda yelpaze formlu doğal palmiye yaprakları</li><li>Beyaz pano, tül kaplı yüksek ayaklı stand ve özel isim kuşağı dahil</li></ul>',
                'price' => 4490.00,
                'campaign_price' => 3890.00,
                'image_path' => 'products/31.png',
                'custom_badge' => 'Açılış & Düğün',
                'warranty_period' => '5-7 Gün Tören',
                'technical_features' => "• Çiçek İçeriği: Çift Küme Taze Beyaz Gerbera & Palmiye Yaprakları\n• Stand & Pano: Dekoratif Beyaz Pano & Tül Kaplamalı Tören Ayağı\n• Kuşak Yazısı: Firma veya Gönderen İsminize Özel Ücretsiz Baskılı Şerit\n• Boyut: Yaklaşık 180 - 200 cm Tam Yükseklik",
            ],
            [
                'category_slug' => 'acilis-dugun-ve-celenk',
                'name' => 'Kırmızı & Beyaz Gerbera Çift Katlı Ayaklı Açılış Çelengi',
                'slug' => 'kirmizi-beyaz-gerbera-ayakli-acilis-celengi',
                'short_description' => 'Canlı kırmızı ve beyaz gerberalar, parlak geniş yeşil tropik yapraklar ve kırmızı fiyonklu tül sarılı ayaklı kurumsal açılış çelengi.',
                'description' => '<p>Dikkat çekici kırmızı rengi ve beyaz çiçek vurgusuyla kurumsal açılışların ve tebrik törenlerinin yıldızı olan <strong>Kırmızı &amp; Beyaz Gerbera Ayaklı Açılış Çelengi</strong>, zamanında kurulum garantisiyle adresine teslim edilir.</p><h3>Çelenk Özellikleri</h3><ul><li>Canlı koyu kırmızı gerberalar ve üstte kontrast beyaz gerbera şeridi</li><li>Geniş parlak yeşil tropik yaprak etekliği ve beyaz pano</li><li>Kırmızı saten fiyonklu tül ayak sarımı ve ücretsiz kurumsal isim şeridi</li></ul>',
                'price' => 4890.00,
                'campaign_price' => 4290.00,
                'image_path' => 'products/32.png',
                'custom_badge' => 'Kurumsal Açılış',
                'warranty_period' => '5-7 Gün Tören',
                'technical_features' => "• Çiçek İçeriği: Yoğun Kırmızı Gerberalar, Beyaz Gerbera Detayı & Tropik Yapraklar\n• Stand & Pano: Beyaz Pano, Kırmızı Fiyonklu Tül Sarılı Yüksek Ayak\n• Kuşak Yazısı: Firma veya Gönderen İsminize Özel Ücretsiz Şerit\n• Boyut: Yaklaşık 180 - 200 cm Tam Yükseklik",
            ],
        ];

        foreach ($products as $pData) {
            $cat = $catModels[$pData['category_slug']] ?? null;
            unset($pData['category_slug']);

            $effectivePrice = $pData['campaign_price'] ?? $pData['price'];
            Product::firstOrCreate(
                ['slug' => $pData['slug']],
                array_merge($pData, [
                    'category_id' => $cat ? $cat->id : 1,
                    'in_stock' => true,
                    'is_active' => true,
                    'has_free_installation' => false,
                    'has_cash_on_delivery' => true,
                    'cost_price' => round($effectivePrice * 0.45, 2),
                    'seo_title' => "{$pData['name']} — İstanbul Çiçek Evi",
                    'seo_description' => Str::limit($pData['short_description'], 150),
                ])
            );
        }
    }
}

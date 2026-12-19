<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StudioBatchCatalogSeeder extends Seeder
{
    /**
     * "ekstra oğuz amca" klasöründeki 7 e-ticaret stüdyo ürününü (26.png - 32.png)
     * dosya adlarındaki KDV dahil fiyat bilgilerine göre ekler.
     * Mevcut hiçbir yazıyı veya kullanıcı ürününü ezmez (firstOrCreate).
     */
    public function run(): void
    {
        $categoryDefaults = [
            'gul-buketleri' => [
                'name' => 'Gül Buketleri',
                'description' => 'Tek gül 200 TL birim esaslı taze gül buketleri ve özel yapay gül VIP tasarımları.',
                'image_path' => 'products/6.png',
                'sort_order' => 1,
            ],
            'mevsim-cicekleri-ve-lilyum' => [
                'name' => 'Mevsim Çiçekleri & Lilyum',
                'description' => 'Casablanca lilyumlar, kasımpatılar, gerbera buketleri ve mevsim aranjmanları.',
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
                'name' => 'Kasımpatı & Seçme Gül Buketi — Mat Beyaz Tasarım Ambalaj',
                'slug' => 'renkli-krizantem-ve-3lu-gul-buketi-beyaz-ambalaj',
                'short_description' => 'Sarı, lila, beyaz ve bronz kasımpatılar ile 3 adet seçme gülün mat beyaz tasarım ambalajla uyumu. KDV dahil 2.650 TL.',
                'description' => '<p>Canlı mevsim kasımpatılarının neşesini beyaz, pudra pembe ve bordo kırmızı 3 seçme gülle buluşturan <strong>Kasımpatı &amp; Seçme Gül Buketi</strong>, mat beyaz buket kağıdı ve beyaz saten fiyonkuyla hazırlanır.</p><h3>Buket Özellikleri</h3><ul><li>Sarı, lila, beyaz ve bronz dolgun mevsim kasımpatıları</li><li>3 adet seçme taze gül (beyaz, pembe, bordo)</li><li>Mat beyaz tasarım kağıdı &amp; beyaz saten kurdele</li><li>Fiyata %20 KDV dahildir</li></ul>',
                'price' => 2650.00,
                'campaign_price' => null,
                'image_path' => 'products/26.png',
                'custom_badge' => 'KDV Dahil',
                'warranty_period' => '10+ Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: Renkli Mevsim Kasımpatıları & 3 Adet Seçme Gül\n• Ambalaj: Mat Beyaz Tasarım Kağıdı & Beyaz Saten Fiyonk\n• Fiyatlandırma: KDV Dahil Net Satış Fiyatı\n• Boyut: Yaklaşık 45 - 50 cm Yükseklik\n• Teslimat: İstanbul 39 İlçeye Aynı Gün Teslimat",
            ],
            [
                'category_slug' => 'mevsim-cicekleri-ve-lilyum',
                'name' => 'Gerbera, Kasımpatı & Seçme Gül Buketi — Haki Kraft Ambalaj',
                'slug' => 'gerbera-3lu-gul-ve-krizantem-buketi-haki-kraft',
                'short_description' => 'Kırmızı ve beyaz gerberalar, 3 adet seçme gül, mor-sarı-lila kasımpatılar ve haki yeşil-kraft ikili sarım. KDV dahil 1.750 TL.',
                'description' => '<p>Modern haki yeşil ve doğal kraft ikili ambalajıyla öne çıkan <strong>Gerbera, Kasımpatı &amp; Seçme Gül Buketi</strong>, iri beyaz ve kırmızı gerberaları seçme güller ve mor ponpon kasımpatılarla tamamlar.</p><h3>Buket Özellikleri</h3><ul><li>2 adet beyaz ve 2 adet canlı kırmızı gerbera</li><li>3 adet seçme gül (beyaz, pembe, bordo) ve mor/lila/sarı kasımpatılar</li><li>Çift renk haki yeşil &amp; doğal kraft ambalaj + uyumlu kurdele</li><li>Fiyata %20 KDV dahildir</li></ul>',
                'price' => 1750.00,
                'campaign_price' => null,
                'image_path' => 'products/27.png',
                'custom_badge' => 'KDV Dahil',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: 2 Kırmızı & 2 Beyaz Gerbera, 3 Gül & Renkli Kasımpatı\n• Ambalaj: Haki Yeşil & Doğal Kraft İkili Ambalaj\n• Fiyatlandırma: KDV Dahil Net Satış Fiyatı\n• Boyut: Yaklaşık 48 - 55 cm Yükseklik",
            ],
            [
                'category_slug' => 'gul-buketleri',
                'name' => '15 Kırmızı Bordo Gül & Yoğun Cipso Buketi — Siyah Saten Ambalaj',
                'slug' => '15-kirmizi-bordo-gul-yogun-cipso-siyah-ambalaj',
                'short_description' => '15 adet kadife dokulu bordo kırmızı gül, yoğun beyaz cipsofilya ve parlak siyah tasarım ambalajda. KDV dahil 2.650 TL.',
                'description' => '<p>Kadife dokulu koyu bordo kırmızı güllerin beyaz cipsofilya bulutu ve parlak siyah ambalajla oluşturduğu güçlü kontrast sayesinde <strong>15 Kırmızı Bordo Gül &amp; Yoğun Cipso Buketi</strong>, her özel güne şıklık katar.</p><h3>Buket Özellikleri</h3><ul><li>15 adet taze kadife bordo-kırmızı gül</li><li>Yoğun beyaz cipsofilya (bebek nefesi) ve parlak ruskus yeşillikleri</li><li>Parlak siyah buket kağıdı &amp; siyah saten kurdele</li><li>Fiyata %20 KDV dahildir</li></ul>',
                'price' => 2650.00,
                'campaign_price' => null,
                'image_path' => 'products/28.png',
                'custom_badge' => 'KDV Dahil',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Gül Sayısı: 15 Adet Kadife Bordo Kırmızı Gül\n• Yan Çiçekler: Yoğun Beyaz Cipsofilya & Ruskus Yeşilliği\n• Ambalaj: Parlak Siyah Saten Buket Kağıdı & Siyah Fiyonk\n• Fiyatlandırma: KDV Dahil Net Satış Fiyatı\n• Boyut: Yaklaşık 50 - 55 cm Yükseklik",
            ],
            [
                'category_slug' => 'gul-buketleri',
                'name' => '101 Yapay Kırmızı Gül Dev VIP Buket — Gold Çizgili Siyah Ambalaj',
                'slug' => '101-kirmizi-ithal-gul-dev-vip-buket',
                'short_description' => 'Solmayan birinci kalite 101 adet kadife dokulu kırmızı yapay gül, altın cipsofilya ve gold çizgili siyah VIP buket. KDV dahil 13.200 TL.',
                'description' => '<p>Yıllarca ilk günkü formunu koruyan özel üretim <strong>101 Yapay Kırmızı Gül Dev VIP Buketi</strong>, kalıcı bir hatıra bırakmak isteyenler için kusursuz kubbe formu ve gold çizgili siyah ambalajıyla hazırlanır.</p><h3>Buket Özellikleri</h3><ul><li>101 adet solmayan birinci sınıf kadife dokulu kırmızı yapay gül</li><li>Altın-krem cipsofilya çerçeve ve gold şeritli mat siyah VIP ambalaj</li><li>Solmayan, bakım ve su gerektirmeyen ömürlük dev VIP tasarım</li><li>11.000 TL + %20 KDV = 13.200 TL (KDV dahil)</li></ul>',
                'price' => 13200.00,
                'campaign_price' => null,
                'image_path' => 'products/29.png',
                'custom_badge' => 'Solmayan Yapay Seri',
                'warranty_period' => 'Ömürlük / Solmayan',
                'technical_features' => "• Ürün Tipi: 101 Adet Birinci Kalite Yapay Kırmızı Kadife Gül\n• Yan Detaylar: Altın-Krem Cipsofilya Halesi\n• Ambalaj: Gold Şeritli Çok Katmanlı Mat Siyah Kağıt & Saten Fiyonk\n• Fiyatlandırma: 11.000 TL + %20 KDV = 13.200 TL (KDV Dahil)\n• Boyut: 70 - 80 cm Çap / 75 cm Yükseklik",
            ],
            [
                'category_slug' => 'mevsim-cicekleri-ve-lilyum',
                'name' => 'Kış Masalı 5 Bordo Gül, Gümüş Kozalak & Tarçın Buketi',
                'slug' => 'kis-yilbasi-konsepti-gul-kozalak-tarcin-buketi',
                'short_description' => '5 adet bordo kırmızı gül, kırmızı hypericum meyveleri, gümüş kozalaklar, tarçın çubukları ve yılbaşı konsept yeşil fiyonklu buket. KDV dahil 2.100 TL.',
                'description' => '<p>Kış ve yılbaşı atmosferini şık detaylarla buluşturan <strong>Kış Masalı Buketi</strong>; kadife kırmızı gülleri gümüş boyalı doğal çam kozalakları, kabuk tarçın çubukları ve kırmızı hypericum dallarıyla harmanlar.</p><h3>Buket Özellikleri</h3><ul><li>5 adet koyu bordo kırmızı gül</li><li>Gümüş kozalak, kabuk tarçın çubukları, hypericum meyveleri ve fıstık yeşili krizantem</li><li>Gold desen kenarlı mat siyah ambalaj ve kış konsepti yeşil saten fiyonk</li><li>Fiyata %20 KDV dahildir</li></ul>',
                'price' => 2100.00,
                'campaign_price' => null,
                'image_path' => 'products/30.png',
                'custom_badge' => 'Kış Koleksiyonu',
                'warranty_period' => '10+ Gün Tazelik',
                'technical_features' => "• İçerik: 5 Bordo Gül, Hypericum, Gümüş Kozalak & Kabuk Tarçın\n• Yeşillik: Mini Yeşil Krizantem, Cipso & Ruskus\n• Ambalaj: Gold Desen Kenarlı Mat Siyah Kağıt & Orman Yeşili Fiyonk\n• Fiyatlandırma: KDV Dahil Net Satış Fiyatı",
            ],
            [
                'category_slug' => 'acilis-dugun-ve-celenk',
                'name' => 'Beyaz Gerbera & Palmiye Ayaklı Açılış ve Tören Çelengi',
                'slug' => 'beyaz-gerbera-palmiye-ayakli-acilis-celengi',
                'short_description' => 'Beyaz dantel pano üzerinde çift kümeli yoğun beyaz gerberalar, palmiye yaprakları ve tül sarılı ayaklı tören çelengi. KDV dahil 3.500 TL.',
                'description' => '<p>Mağaza açılışı, klinik, ofis, nikah ve kurumsal kutlamalar için sade ve asil beyaz tonlarda hazırlanan <strong>Beyaz Gerbera &amp; Palmiye Ayaklı Çelenk</strong>, siparişinizde belirtilen özel şerit yazısıyla zamanında adresine kurulur.</p><h3>Çelenk Özellikleri</h3><ul><li>İki küme halinde yoğun taze beyaz gerbera dizilimi</li><li>Üst ve alt kısımda yelpaze formlu doğal palmiye yaprakları</li><li>Beyaz pano, tül sarılı yüksek ayak ve ücretsiz özel baskılı kurumsal kuşak</li><li>Fiyata %20 KDV dahildir</li></ul>',
                'price' => 3500.00,
                'campaign_price' => null,
                'image_path' => 'products/31.png',
                'custom_badge' => 'KDV Dahil',
                'warranty_period' => '5-7 Gün Tören',
                'technical_features' => "• Çiçek İçeriği: Çift Küme Taze Beyaz Gerbera & Palmiye Yaprakları\n• Stand & Pano: Dekoratif Beyaz Pano & Tül Kaplı Tören Ayağı\n• Şerit Yazısı: Sipariş Notunuza Göre Ücretsiz Hazırlanır\n• Fiyatlandırma: KDV Dahil Net Satış Fiyatı\n• Boyut: Yaklaşık 180 - 200 cm Tam Yükseklik",
            ],
            [
                'category_slug' => 'acilis-dugun-ve-celenk',
                'name' => 'Kırmızı & Beyaz Gerbera Çift Katlı Ayaklı Açılış Çelengi',
                'slug' => 'kirmizi-beyaz-gerbera-ayakli-acilis-celengi',
                'short_description' => 'Canlı kırmızı ve beyaz gerberalar, parlak geniş tropik yapraklar ve kırmızı fiyonklu tül sarılı ayaklı açılış çelengi. KDV dahil 4.200 TL.',
                'description' => '<p>Gösterişli kırmızı gerberaları ve üstteki beyaz çiçek vurgusuyla açılış ve tebrik törenlerinin odak noktası olan <strong>Kırmızı &amp; Beyaz Gerbera Ayaklı Açılış Çelengi</strong>, ücretsiz özel isim şeridiyle teslim edilir.</p><h3>Çelenk Özellikleri</h3><ul><li>Yoğun koyu kırmızı gerberalar ve kontrast beyaz gerbera detayı</li><li>Geniş parlak tropik yaprak etekliği, beyaz pano ve kırmızı fiyonklu tül ayak</li><li>Siparişinizde belirteceğiniz firma veya gönderen ismine özel şerit yazısı dahil</li><li>3.500 TL + %20 KDV = 4.200 TL (KDV dahil)</li></ul>',
                'price' => 4200.00,
                'campaign_price' => null,
                'image_path' => 'products/32.png',
                'custom_badge' => 'KDV Dahil',
                'warranty_period' => '5-7 Gün Tören',
                'technical_features' => "• Çiçek İçeriği: Kırmızı Gerberalar, Beyaz Gerbera Detayı & Tropik Yapraklar\n• Stand & Pano: Beyaz Pano, Kırmızı Fiyonklu Tül Sarılı Ayak\n• Şerit Yazısı: Sipariş Notunuza Göre Ücretsiz Hazırlanır\n• Fiyatlandırma: 3.500 TL + %20 KDV = 4.200 TL (KDV Dahil)\n• Boyut: Yaklaşık 180 - 200 cm Tam Yükseklik",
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

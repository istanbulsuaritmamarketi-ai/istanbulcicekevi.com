<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class HomepageShowcaseSeeder extends Seeder
{
    /**
     * Mevcut kullanıcı yazılarını, ürünlerini, yasal metinlerini veya ayarlarını ASLA ezmeden
     * yalnızca eksik olan ana sayfa vitrin ayarlarını, kurumsal sayfaları ve bento bannerları ekler.
     */
    public function run(): void
    {
        // 1. Ana sayfa düzeni & üst duyuru barı varsayılanları (yalnızca eksik anahtarlar eklenir)
        $defaults = [
            'flash_deal_badge' => '⚡ Taze İndirim!',
            'top_bar_active' => '1',
            'top_bar_text' => '🌸 İstanbul İçi 90 Dakikada VIP Teslimat! Tek Gül 200 TL Bazlı Buketleri Keşfet',
            'top_bar_link' => '/urunler',
            'top_bar_link_text' => 'Hemen İncele',
            'top_bar_bg_color' => '#BDFCE4',
            'home_show_hero' => '1',
            'home_show_triple' => '1',
            'home_show_circles' => '1',
            'home_show_featured' => '1',
            'home_show_carousels' => '1',
            'home_show_wide_banner' => '0',
            'home_show_seo_guide' => '1',
            'home_show_faqs' => '1',
            'home_featured_title' => 'Öne Çıkan Çiçekler',
            'home_featured_subtitle' => 'Günlük mezattan özenle seçilen en taze tasarım buket, orkide ve aranjmanlar',
            'home_featured_limit' => '15',
        ];

        foreach ($defaults as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        // 2. Kategori karusel sırası henüz tanımlı değilse mevcut aktif kategorilerden oluştur
        $activeCategories = Category::where('is_active', true)->orderBy('sort_order')->take(4)->get();
        if ($activeCategories->isNotEmpty()) {
            $carousels = $activeCategories->values()->map(fn ($cat, $idx) => [
                'category_id' => $cat->id,
                'title' => $cat->name,
                'enabled' => true,
                'order' => $idx + 1,
                'limit' => 10,
            ])->all();

            Setting::firstOrCreate(
                ['key' => 'home_carousels_json'],
                ['value' => json_encode($carousels, JSON_UNESCAPED_UNICODE)]
            );
        }

        // 3. Kurumsal sayfalar yalnızca yoksa eklenir (kullanıcının yazdığı metinler korunur)
        $corporatePages = [
            [
                'slug' => 'hakkimizda',
                'title' => 'Hakkımızda',
                'content' => "İstanbul Çiçek Evi, İstanbul'un 39 ilçesine her sabah günlük mezattan özenle seçilen taze çiçeklerle tasarlanmış buket, orkide, kutu ve vazo aranjmanları ulaştırmak amacıyla kurulmuş profesyonel çiçekçilik atölyesidir.\n\nUsta çiçek tasarımcılarımız tarafından el işçiliğiyle hazırlanan her tasarım, soğuk zincir ve darbe korumalı VIP kurye araçlarımızla alıcısına ilk günkü tazeliğinde teslim edilir.\n\n• 39 İlçede Aynı Gün Zaman Dilimli Teslimat\n• %100 Taze Mezat Çiçekleri ve Vazoda Uzun Ömür Güvencesi\n• Ücretsiz Kişiselleştirilmiş Not Kartı & Gizli Gönderim Seçeneği\n• 256-Bit SSL Güvenceli PayTR Online Ödeme ve Kapıda Ödeme İmkanı",
            ],
            [
                'slug' => 'kurumsal-cicekcilik',
                'title' => 'Kurumsal Çiçekçilik',
                'content' => "İstanbul Çiçek Evi Kurumsal Hizmetler Ekibi olarak şirket açılışları, lansmanlar, bayi toplantıları, çalışan kutlamaları ve özel protokol davetleri için toplu veya abonelikli çiçek çözümleri sunuyoruz.\n\n• Kurumsal Faturalı Çalışma & Toplu Sipariş İndirimleri\n• Mağaza Açılışlarına Özel Firma İsim Şeritli Ayaklı Aranjmanlar\n• Yönetim Ofisleri ve Resepsiyonlar İçin Haftalık Orkide & Canlı Bitki Bakımı\n• İstanbul Geneli Tek Merkezden Koordineli VIP Teslimat",
            ],
        ];

        foreach ($corporatePages as $cPage) {
            Page::firstOrCreate(
                ['slug' => $cPage['slug']],
                [
                    'title' => $cPage['title'],
                    'content' => $cPage['content'],
                    'is_active' => true,
                ]
            );
        }

        // 4. Bento Hero, 3'lü Promo ve Yuvarlak Kısayol Bannerları yalnızca tablo boşsa eklenir
        if (Banner::count() === 0) {
            $defaultBanners = [
                [
                    'placement' => 'hero_main',
                    'title' => 'Aşkın En İddialı Hali: 45 Kırmızı Gül',
                    'subtitle' => 'Tek gül 200 TL birim esaslı özel tasarım buketler. İstanbul 39 ilçeye aynı gün VIP teslimat ve ücretsiz kart notu.',
                    'badge_text' => 'GÜNÜN VİTRİNİ • AYNI GÜN TESLİMAT',
                    'button_text' => 'Buketleri İncele',
                    'image_path' => 'banners/hero-main.jpg',
                    'link_url' => '/kategori/gul-buketleri',
                    'order' => 1,
                    'is_active' => true,
                ],
                [
                    'placement' => 'hero_top_right',
                    'title' => 'Güneş Enerjisi: Ayçiçekleri',
                    'subtitle' => 'Kuru portakal ve özel origami tasarım ambalajlarla',
                    'badge_text' => 'MEVSİM FIRSATI',
                    'image_path' => 'banners/hero-top-right.jpg',
                    'link_url' => '/kategori/mevsim-cicekleri-ve-lilyum',
                    'order' => 1,
                    'is_active' => true,
                ],
                [
                    'placement' => 'hero_bottom_right',
                    'title' => 'Şık ve Zarif Orkideler',
                    'subtitle' => 'Çift dallı ithal Phalaenopsis koleksiyonu',
                    'badge_text' => '2-3 AY CANLI',
                    'image_path' => 'banners/hero-bottom-right.jpg',
                    'link_url' => '/kategori/orkide-ve-saksi-cicekleri',
                    'order' => 1,
                    'is_active' => true,
                ],
                [
                    'placement' => 'triple_promo',
                    'title' => 'Orkideler',
                    'subtitle' => 'Beyaz, Mavi & Mor Seri',
                    'image_path' => 'banners/promo-orchids.jpg',
                    'link_url' => '/kategori/orkide-ve-saksi-cicekleri',
                    'order' => 1,
                    'is_active' => true,
                ],
                [
                    'placement' => 'triple_promo',
                    'title' => 'Kutuda Tasarımlar',
                    'subtitle' => 'Kadife Kalp & Akrilik Kutular',
                    'image_path' => 'banners/promo-boxes.jpg',
                    'link_url' => '/kategori/vazoda-ve-kutuda-tasarimlar',
                    'order' => 2,
                    'is_active' => true,
                ],
                [
                    'placement' => 'triple_promo',
                    'title' => 'Gül Buketleri',
                    'subtitle' => '15, 31 & 45 Adet Güller',
                    'image_path' => 'banners/promo-bouquets.jpg',
                    'link_url' => '/kategori/gul-buketleri',
                    'order' => 3,
                    'is_active' => true,
                ],
                [
                    'placement' => 'quick_circle',
                    'title' => 'Gül Buketleri',
                    'bg_color' => '#FFE4E6',
                    'image_path' => 'products/6.png',
                    'link_url' => '/kategori/gul-buketleri',
                    'order' => 1,
                    'is_active' => true,
                ],
                [
                    'placement' => 'quick_circle',
                    'title' => 'Orkideler',
                    'bg_color' => '#E0F2FE',
                    'image_path' => 'products/5.png',
                    'link_url' => '/kategori/orkide-ve-saksi-cicekleri',
                    'order' => 2,
                    'is_active' => true,
                ],
                [
                    'placement' => 'quick_circle',
                    'title' => 'Kalp Kutular',
                    'bg_color' => '#FCE7F3',
                    'image_path' => 'products/4.png',
                    'link_url' => '/kategori/vazoda-ve-kutuda-tasarimlar',
                    'order' => 3,
                    'is_active' => true,
                ],
                [
                    'placement' => 'quick_circle',
                    'title' => 'Renkli Buketler',
                    'bg_color' => '#FEF9C3',
                    'image_path' => 'products/19.png',
                    'link_url' => '/kategori/mevsim-cicekleri-ve-lilyum',
                    'order' => 4,
                    'is_active' => true,
                ],
                [
                    'placement' => 'quick_circle',
                    'title' => 'Vazoda Çiçek',
                    'bg_color' => '#DCFCE7',
                    'image_path' => 'products/14.png',
                    'link_url' => '/kategori/mevsim-cicekleri-ve-lilyum',
                    'order' => 5,
                    'is_active' => true,
                ],
                [
                    'placement' => 'quick_circle',
                    'title' => 'Saksı Bitkileri',
                    'bg_color' => '#E0F2FE',
                    'image_path' => 'products/2.png',
                    'link_url' => '/kategori/orkide-ve-saksi-cicekleri',
                    'order' => 6,
                    'is_active' => true,
                ],
                [
                    'placement' => 'quick_circle',
                    'title' => 'Açılış & Tören',
                    'bg_color' => '#FFEDD5',
                    'image_path' => 'products/1.png',
                    'link_url' => '/kategori/acilis-dugun-ve-celenk',
                    'order' => 7,
                    'is_active' => true,
                ],
                [
                    'placement' => 'quick_circle',
                    'title' => 'Papatya & Nergis',
                    'bg_color' => '#FEF3C7',
                    'image_path' => 'products/15.png',
                    'link_url' => '/kategori/mevsim-cicekleri-ve-lilyum',
                    'order' => 8,
                    'is_active' => true,
                ],
                [
                    'placement' => 'quick_circle',
                    'title' => 'Kalıcı Güller',
                    'bg_color' => '#F3E8FF',
                    'image_path' => 'products/11.png',
                    'link_url' => '/urun/seffaf-kutuda-kalp-formlu-kirmizi-guller',
                    'order' => 9,
                    'is_active' => true,
                ],
                [
                    'placement' => 'quick_circle',
                    'title' => 'Tüm Çiçekler',
                    'bg_color' => '#DCFCE7',
                    'image_path' => 'products/17.png',
                    'link_url' => '/urunler',
                    'order' => 10,
                    'is_active' => true,
                ],
                [
                    'placement' => 'wide_banner',
                    'title' => 'İstanbul İçi Aynı Gün VIP Teslimat',
                    'subtitle' => 'Özel tasarım gül buketleri, orkide ve aranjmanlarla sevdiklerinizi mutlu edin.',
                    'badge_text' => 'GÜNÜN KAMPANYASI',
                    'button_text' => 'Tüm Çiçekleri Keşfet',
                    'image_path' => 'banners/promo-wide.jpg',
                    'link_url' => '/urunler',
                    'order' => 1,
                    'is_active' => false,
                ],
            ];

            foreach ($defaultBanners as $bData) {
                Banner::create($bData);
            }
        }

        Setting::clearCache();
    }
}

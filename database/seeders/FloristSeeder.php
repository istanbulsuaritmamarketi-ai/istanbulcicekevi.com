<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Region;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FloristSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Yönetici Hesabı
        User::firstOrCreate(
            ['email' => 'admin@istanbulcicekevi.com'],
            [
                'name' => 'İstanbul Çiçek Evi Yönetici',
                'password' => Hash::make('cicek123456'),
                'is_admin' => true,
                'role' => 'superadmin',
                'phone' => '05550001122',
            ]
        );

        // 2. İstanbul 39 İlçe Tanımlaması
        $districts = [
            'Adalar', 'Arnavutköy', 'Ataşehir', 'Avcılar', 'Bağcılar', 'Bahçelievler', 'Bakırköy', 'Başakşehir',
            'Bayrampaşa', 'Beşiktaş', 'Beykoz', 'Beylikdüzü', 'Beyoğlu', 'Büyükçekmece', 'Çatalca', 'Çekmeköy',
            'Esenler', 'Esenyurt', 'Eyüpsultan', 'Fatih', 'Gaziosmanpaşa', 'Güngören', 'Kadıköy', 'Kağıthane',
            'Kartal', 'Küçükçekmece', 'Maltepe', 'Pendik', 'Sancaktepe', 'Sarıyer', 'Silivri', 'Sultanbeyli',
            'Sultangazi', 'Şile', 'Şişli', 'Tuzla', 'Ümraniye', 'Üsküdar', 'Zeytinburnu'
        ];

        foreach ($districts as $dName) {
            Region::firstOrCreate(
                ['name' => $dName],
                ['is_active' => true]
            );
        }

        // 3. Genel Site & Çiçekçi Ayarları (Mevcut PayTR / Çark ayarlarını ezmeden)
        $defaultSettings = [
            'site_title' => 'İstanbul Çiçek Evi — Aynı Gün Taze Çiçek Siparişi',
            'site_slogan' => 'Sevginizi En Taze Çiçeklerle Ulaştırıyoruz',
            'company_name' => 'İstanbul Çiçek Evi',
            'phone' => '0212 555 12 34',
            'whatsapp_number' => '0501 379 82 36',
            'contact_email' => 'info@istanbulcicekevi.com',
            'address' => 'Bağdat Caddesi No: 142 Kadıköy / İstanbul',
            'working_hours' => 'Hergün 08:30 - 22:00',
            'ai_provider' => 'gemini',
            'ai_model' => 'gemini-3.6-flash',
            'ai_system_prompt' => "Sen İstanbul Çiçek Evi'nin uzman, zarif, romantik ve son derece güler yüzlü çiçek danışmanı ve kart notu yazarısın. Müşterilere özel günleri için en anlamlı çiçekleri öner ve kalbe dokunan duygusal kart notları yaz.",
            'paytr_active' => '0',
            'wheel_active' => '0',
            'quiz_active' => '1',
            'flash_deal_active' => '1',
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

        foreach ($defaultSettings as $k => $v) {
            Setting::firstOrCreate(['key' => $k], ['value' => $v]);
        }

        Setting::updateOrCreate(
            ['key' => 'flash_deal_title'],
            ['value' => 'Günün Çiçek Fırsatı: 45 Kırmızı Ekvador Gülü VIP Buketinde Özel Fiyat!']
        );
        Setting::updateOrCreate(
            ['key' => 'flash_deal_subtitle'],
            ['value' => 'Saat 18:00\'e kadar verilen siparişlerde aynı gün ücretsiz VIP teslimat ve özel not kartı dahil.']
        );

        // 4. Çiçek Kategorileri (Yalnızca Stüdyo E-Ticaret Görselleri)
        $categories = [
            [
                'name' => 'Gül Buketleri',
                'slug' => 'gul-buketleri',
                'description' => 'Tek gül 200 TL birim esaslı, taze kırmızı ithal güllerle hazırlanmış lüks buket koleksiyonu.',
                'image_path' => 'products/6.png',
                'sort_order' => 1,
            ],
            [
                'name' => 'Orkide & Saksı Çiçekleri',
                'slug' => 'orkide-ve-saksi-cicekleri',
                'description' => 'Çift dallı Phalaenopsis orkideler, pembe lilyum, antoryum ve uzun ömürlü salon bitkileri.',
                'image_path' => 'products/5.png',
                'sort_order' => 2,
            ],
            [
                'name' => 'Vazoda & Kutuda Tasarımlar',
                'slug' => 'vazoda-ve-kutuda-tasarimlar',
                'description' => 'Kadife kalp kutular, şeffaf akrilik vitrin kutuları, silindir kutular ve cam vazolu aranjmanlar.',
                'image_path' => 'products/4.png',
                'sort_order' => 3,
            ],
            [
                'name' => 'Mevsim Çiçekleri & Lilyum',
                'slug' => 'mevsim-cicekleri-ve-lilyum',
                'description' => 'Casablanca lilyumlar, güneş ayçiçeği buketleri, mis kokulu nergisler ve kır çiçekleri.',
                'image_path' => 'products/14.png',
                'sort_order' => 4,
            ],
            [
                'name' => 'Açılış, Düğün & Çelenk',
                'slug' => 'acilis-dugun-ve-celenk',
                'description' => 'İş yeri açılışı, davet ve protokol törenleri için gösterişli ayaklı kristal vazo tasarımları.',
                'image_path' => 'products/1.png',
                'sort_order' => 5,
            ],
        ];

        $catModels = [];
        foreach ($categories as $catData) {
            $catModels[$catData['slug']] = Category::updateOrCreate(
                ['slug' => $catData['slug']],
                [
                    'name' => $catData['name'],
                    'description' => $catData['description'],
                    'image_path' => $catData['image_path'],
                    'is_active' => true,
                    'sort_order' => $catData['sort_order'],
                ]
            );
        }

        // Eski peluş/çikolata kategorisini temizle (ürün taşındıysa sil, değilse pasifle)
        if ($legacyCat = Category::where('slug', 'cikolata-ve-pelus-ayicik')->first()) {
            $legacyCat->update(['is_active' => false]);
        }

        // 5. E-Ticaret Stüdyo Ürünleri (1 Gül = 200 TL birim bazlı ortalama fiyatlandırma)
        $products = [
            // === KATEGORİ 1: GÜL BUKETLERİ ===
            [
                'category_slug' => 'gul-buketleri',
                'name' => '45 Kırmızı Ekvador Gülü VIP Buket — Siyah Tasarım Ambalaj',
                'slug' => '45-kirmizi-ekvador-gulu-vip-buket',
                'short_description' => '45 adet seçme kırmızı Ekvador gülü (tek gül 200 TL bazlı), cipsofilya ve palmiye yapraklarıyla siyah VIP buket tasarımında.',
                'description' => '<p>Göz alıcı dolgun formuyla öne çıkan <strong>45 Kırmızı Ekvador Gülü VIP Buketi</strong>, günlük mezattan seçilen birinci sınıf iri kafalı güllerle usta floristlerimiz tarafından elde hazırlanır.</p><h3>Buket Özellikleri</h3><ul><li>45 adet taze kırmızı ithal Ekvador gülü</li><li>Doğal beyaz cipsofilya (bebek nefesi) ve egzotik palmiye yaprakları</li><li>Gold kenar detaylı mat siyah ithal buket kağıdı &amp; siyah saten fiyonk</li><li>Ücretsiz özel kart notu ve besin tozu dahil aynı gün VIP teslimat</li></ul>',
                'price' => 10490.00,
                'campaign_price' => 9000.00,
                'image_path' => 'products/6.png',
                'custom_badge' => 'VIP Çok Satan',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Gül Sayısı: 45 Adet İthal Kırmızı Ekvador Gülü\n• Fiyatlandırma Bazı: Tek Gül 200 TL Ortalamalı VIP Buket\n• Yan Çiçekler: Beyaz Cipsofilya & Palmiye Yaprağı\n• Ambalaj: Gold Detaylı Siyah Mat Kağıt & Saten Kurdele\n• Boyut: 60 - 70 cm Yükseklik / 55 cm Çap\n• Teslimat: İstanbul İçi Aynı Gün VIP Çiçek Kuryesi",
            ],
            [
                'category_slug' => 'gul-buketleri',
                'name' => '31 Kırmızı Kadife Gül Buketi — Mat Siyah Ambalaj',
                'slug' => '31-kirmizi-kadife-gul-buketi',
                'short_description' => '31 adet koyu kırmızı kadife dokulu gül, beyaz cipsofilya ve palmiye yapraklarıyla siyah minimalist buket sarımında.',
                'description' => '<p>Derin kadife kırmızı rengi ve sık taç yapraklarıyla dikkat çeken <strong>31 Kırmızı Kadife Gül Buketi</strong>, özel yıl dönümü ve kutlama anları için dengeli ve etkileyici bir sunum sunar.</p><h3>Buket Özellikleri</h3><ul><li>31 adet koyu kırmızı kadife gül (tek gül 200 TL birim bazlı)</li><li>Alt kısmında yoğun beyaz cipsofilya (cipso) çelengi ve palmiye yaprakları</li><li>Mat siyah su geçirmez florist kağıdı ve geniş siyah kurdele bağlama</li></ul>',
                'price' => 7290.00,
                'campaign_price' => 6200.00,
                'image_path' => 'products/17.png',
                'custom_badge' => 'Özel Tasarım',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Gül Sayısı: 31 Adet Koyu Kırmızı Kadife Gül\n• Yan Çiçekler: Beyaz Cipsofilya & Palmiye Yaprağı\n• Ambalaj: Mat Siyah Buket Kağıdı & Saten Fiyonk\n• Boyut: Yaklaşık 50 - 55 cm Yükseklik\n• Teslimat: Aynı Gün Seçilen Saat Diliminde Teslimat",
            ],
            [
                'category_slug' => 'gul-buketleri',
                'name' => '15 Kırmızı Gül Buketi — Beyaz Gold Origami Ambalaj',
                'slug' => '15-kirmizi-gul-beyaz-gold-origami-buket',
                'short_description' => '15 adet taze kırmızı gül, yeşil yeşillikler ve beyaz cipsofilya ile altın şeritli beyaz origami buket kağıdında.',
                'description' => '<p>Klasik kırmızı gül zarafetini modern origami katlama kağıtla buluşturan <strong>15 Kırmızı Gül Buketi</strong>, her özel günde ferah ve seçkin bir duruş sergiler.</p><h3>Buket Özellikleri</h3><ul><li>15 adet taze kırmızı gül (tek gül 200 TL bazlı)</li><li>Cipsofilya ve taze mevsim yeşillikleri ile dolgun buket formu</li><li>Altın kenar çizgili beyaz origami kağıt ve kırmızı saten fiyonk</li></ul>',
                'price' => 3590.00,
                'campaign_price' => 2990.00,
                'image_path' => 'products/20.png',
                'custom_badge' => 'Klasik Favori',
                'warranty_period' => '7 Gün Tazelik',
                'technical_features' => "• Gül Sayısı: 15 Adet Taze Kırmızı Gül\n• Yan Çiçekler: Cipsofilya & Taze Doğal Yeşillik\n• Ambalaj: Altın Şeritli Beyaz Origami Kağıt & Kırmızı Saten Kurdele\n• Boyut: Yaklaşık 45 - 50 cm Yükseklik\n• Teslimat: İstanbul Geneli Aynı Gün Hızlı Kurye",
            ],

            // === KATEGORİ 2: VAZODA & KUTUDA TASARIMLAR ===
            [
                'category_slug' => 'vazoda-ve-kutuda-tasarimlar',
                'name' => 'Siyah Kadife Kalp Kutuda 39 Kırmızı Gül',
                'slug' => 'siyah-kadife-kalp-kutuda-39-kirmizi-gul',
                'short_description' => 'Özel üretim siyah kadife kalp kutu içerisinde vaha süngerine işlenmiş 39 adet taze kırmızı gül.',
                'description' => '<p>Siyah kadifenin asaleti ile 39 adet taze kırmızı gülün tutkusunu bir araya getiren <strong>Siyah Kadife Kalp Kutuda Güller</strong>, vazo gerektirmeden doğrudan sergilenebilen prestijli bir kutu tasarımınızdır.</p><h3>Tasarım Özellikleri</h3><ul><li>39 adet taze kısa saplı kırmızı Ekvador gülü</li><li>El yapımı siyah kadife dokulu büyük kalp kutu</li><li>Nem tutucu floral vaha süngeri sayesinde uzun süreli tazelik</li></ul>',
                'price' => 9490.00,
                'campaign_price' => 8290.00,
                'image_path' => 'products/4.png',
                'custom_badge' => 'Lüks Kutu Serisi',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Gül Sayısı: 39 Adet Taze Kırmızı İthal Gül\n• Kutu Tipi: Siyah Kadife Kaplamalı Büyük Kalp Kutu (~32x30 cm)\n• Düzenleme: Vaha Süngeri Üzerine Kubbe Dizilim\n• Bakım: 2 Günde Bir Süngere Yarım Çay Bardağı Su İlavesi",
            ],
            [
                'category_slug' => 'vazoda-ve-kutuda-tasarimlar',
                'name' => 'Şeffaf Tasarım Kutuda Kalp Formlu Kırmızı Güller',
                'slug' => 'seffaf-kutuda-kalp-formlu-kirmizi-guller',
                'short_description' => 'Şeffaf kristal akrilik kutu ve baskılı kurdele içerisinde yüzlerce dekoratif mini kırmızı gül ile hazırlanmış 3D kalp tasarım.',
                'description' => '<p>Yıllarca formunu koruyan özel dekoratif kırmızı güllerden el işçiliği ile oluşturulan <strong>Kalp Formlu 3D Kırmızı Gül Tasarımı</strong>, şeffaf vitrin kutusu ve şık kurdelesiyle kalıcı bir anı bırakır.</p><h3>Öne Çıkan Özellikler</h3><ul><li>Solmayan kadife dokulu mini dekoratif güllerden 3 boyutlu kalp</li><li>Şeffaf sert akrilik koruma kutusu ve logolu siyah saten kurdele</li><li>Bakım ve sulama gerektirmeyen uzun ömürlü dekoratif sergi ürünü</li></ul>',
                'price' => 3590.00,
                'campaign_price' => 2990.00,
                'image_path' => 'products/11.png',
                'custom_badge' => 'Kalıcı Tasarım',
                'warranty_period' => 'Solmayan Dekoratif',
                'technical_features' => "• İçerik: Mini Dekoratif Solmayan Kırmızı Güller (3D Kalp Form)\n• Kutu: Şeffaf Kristal Akrilik Vitrin Kutu & Baskılı Siyah Kurdele\n• Boyut: Yaklaşık 25 x 25 x 28 cm\n• Kullanım: Sulama Gerektirmez, Yıllarca Dekoratif Sergilenir",
            ],
            [
                'category_slug' => 'vazoda-ve-kutuda-tasarimlar',
                'name' => 'Şeffaf Tasarım Kutuda Kalp Formlu Pembe Güller',
                'slug' => 'seffaf-kutuda-kalp-formlu-pembe-guller',
                'short_description' => 'Şeffaf akrilik vitrin kutu içerisinde pastel pembe dekoratif güllerle oluşturulmuş zarif 3D kalp tasarım.',
                'description' => '<p>Yumuşak pastel pembe tonlardaki solmayan dekoratif güllerle işlenmiş <strong>Kalp Formlu Pembe Gül Tasarımı</strong>, bulunduğu ortama zarif ve romantik bir dokunuş katar.</p>',
                'price' => 3490.00,
                'campaign_price' => 2890.00,
                'image_path' => 'products/18.png',
                'custom_badge' => 'Pastel Seri',
                'warranty_period' => 'Solmayan Dekoratif',
                'technical_features' => "• İçerik: Pastel Pembe Solmayan Dekoratif Güllerle 3D Kalp\n• Kutu: Şeffaf Akrilik Sergileme Kutusu & Baskılı Kurdele\n• Boyut: Yaklaşık 25 x 25 x 28 cm\n• Bakım: Doğrudan Güneş Işığından Uzak İç Mekan Dekorasyonu",
            ],
            [
                'category_slug' => 'vazoda-ve-kutuda-tasarimlar',
                'name' => 'Krem Seramik Vazoda 7 Kırmızı Gül & Beyaz Papatya Aranjmanı',
                'slug' => 'krem-seramik-vazoda-7-kirmizi-gul-ve-papatya',
                'short_description' => 'Krem rengi seramik vazoda 7 adet kırmızı gül, dolgun beyaz papatya ve yeşil lilyum tomurcuklarıyla hazırlanmış masa aranjmanı.',
                'description' => '<p>Sıcak ve samimi bir tasarım sunan <strong>Krem Seramik Vazoda Kırmızı Gül &amp; Papatya Aranjmanı</strong>, 7 adet kırmızı gülü beyaz biçme papatyalar ve açılmayı bekleyen taze lilyum tomurcuklarıyla buluşturur.</p>',
                'price' => 2590.00,
                'campaign_price' => 2190.00,
                'image_path' => 'products/10.png',
                'custom_badge' => 'Vazolu Aranjman',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: 7 Adet Kırmızı Gül, Yoğun Beyaz Papatya & Lilyum Tomurcukları\n• Vazo: Krem Mat Seramik Vazo & Kırmızı Saten Kurdele\n• Boyut: Yaklaşık 40 - 45 cm Yükseklik\n• Aksesuar: Seni Seviyorum Kalp Çubuğu & Özel Kart",
            ],
            [
                'category_slug' => 'vazoda-ve-kutuda-tasarimlar',
                'name' => 'Siyah Silindir Kutuda Beyaz Papatya & Doğal Başak Tasarımı',
                'slug' => 'siyah-silindir-kutuda-beyaz-papatya-ve-basak',
                'short_description' => 'Uzun siyah silindir kutu içerisinde onlarca taze beyaz papatya ve doğal kuru buğday başaklarıyla oluşturulmuş aranjman.',
                'description' => '<p>Kırların saflığını şık bir sunumla birleştiren <strong>Siyah Silindir Kutuda Papatya &amp; Başak Tasarımı</strong>, ev ve iş yeri kutlamalarında ferahlatıcı ve doğal bir atmosfer yaratır.</p>',
                'price' => 2150.00,
                'campaign_price' => 1790.00,
                'image_path' => 'products/12.png',
                'custom_badge' => 'Doğal & Zarif',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: Dolgun Beyaz Kır Papatyaları & Doğal Buğday Başakları\n• Kutu: Uzun Siyah Kadife Dokulu Silindir Kutu & İnce Kırmızı Kurdele\n• Boyut: Yaklaşık 45 - 50 cm Yükseklik\n• Bakım: Süngere 2 Günde Bir Yarım Bardak Su İlavesi",
            ],
            [
                'category_slug' => 'vazoda-ve-kutuda-tasarimlar',
                'name' => 'Cam Fanusta Beyaz Papatya & 3 Kırmızı Gül Tasarımı',
                'slug' => 'cam-fanusta-beyaz-papatya-ve-kirmizi-gul',
                'short_description' => 'Kırmızı dekoratif su detaylı yuvarlak cam fanus içinde bol beyaz papatya ve 3 kırmızı gül dokunuşlu masa aranjmanı.',
                'description' => '<p>Kompakt ve sevimli formuyla çalışma masalarını süsleyen <strong>Cam Fanusta Papatya &amp; Kırmızı Gül</strong>, taze beyaz papatyaların tepe noktasındaki kırmızı güller ve özel mesaj kartıyla özenle hazırlanır.</p>',
                'price' => 1790.00,
                'campaign_price' => 1490.00,
                'image_path' => 'products/7.png',
                'custom_badge' => 'Ekonomik Seçim',
                'warranty_period' => '7 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: 3 Adet Kırmızı Gül Vurgulu Dolgun Beyaz Biçme Papatya\n• Vazo: Yuvarlak Cam Fanus & Kırmızı Su Efekti\n• Boyut: Yaklaşık 28 - 32 cm Çap\n• Kullanım: Hazır Vazolu Teslimat",
            ],
            [
                'category_slug' => 'vazoda-ve-kutuda-tasarimlar',
                'name' => 'Pembe Ayıcık Saksıda Beyaz Papatya & Tek Kırmızı Gül',
                'slug' => 'pembe-ayicik-saksida-papatya-ve-tek-gul',
                'short_description' => 'Pembe peluş görünümlü dekoratif ayıcık saksı içerisinde beyaz papatyalar ve merkezde 1 adet kırmızı gül aranjmanı.',
                'description' => '<p>Sevimli tasarımıyla yüzlerde tebessüm bırakan <strong>Pembe Ayıcık Saksıda Papatya &amp; Kırmızı Gül</strong>, tek kırmızı gül vurgusu ve bol kır papatyasıyla özel kutlamalar için neşeli bir seçenektir.</p>',
                'price' => 1890.00,
                'campaign_price' => 1590.00,
                'image_path' => 'products/8.png',
                'custom_badge' => 'Özel Saksı',
                'warranty_period' => '7 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: 1 Adet Merkez Kırmızı Gül, Yoğun Beyaz Papatya & Yeşillik\n• Saksı: Pembe Peluş Görünümlü Dekoratif Ayıcık Saksı & Saten Kurdele\n• Boyut: Yaklaşık 35 - 40 cm Yükseklik\n• Aksesuar: Seni Seviyorum Kalp Çubuğu Dahil",
            ],

            // === KATEGORİ 3: ORKİDE & SAKSI ÇİÇEKLERİ ===
            [
                'category_slug' => 'orkide-ve-saksi-cicekleri',
                'name' => 'Çift Dallı Beyaz Phalaenopsis Orkide — Pudra Tasarım Sarım',
                'slug' => 'cift-dalli-beyaz-phalaenopsis-orkide',
                'short_description' => 'Pudra pembe özel kağıt sargılı ve altın kurdeleli, 2 gövdeli bol çiçekli beyaz ithal Phalaenopsis orkide.',
                'description' => '<p>Zarifliği ve uzun ömürlülüğü ile her ortama prestij katan <strong>Çift Dallı Beyaz Orkide</strong>, pudra pembe tasarım ambalajı ve altın kurdele detaylarıyla tebrik ve yeni iş gönderimlerinin vazgeçilmezidir.</p>',
                'price' => 2890.00,
                'campaign_price' => 2490.00,
                'image_path' => 'products/5.png',
                'custom_badge' => 'En Çok Tercih Edilen',
                'warranty_period' => '2-3 Ay Çiçek Ömrü',
                'technical_features' => "• Bitki & Dal: Çift Dallı İthal Beyaz Phalaenopsis Orkide\n• Sunum: Pudra Pembe İthal Ambalaj & Gold Saten Kurdele\n• Yükseklik: 65 - 75 cm\n• Bakım: Aydınlık Dolaylı Işıkta Haftada 1 Kez Sulama",
            ],
            [
                'category_slug' => 'orkide-ve-saksi-cicekleri',
                'name' => 'Çift Dallı Safir Mavi Phalaenopsis Orkide — Bordo Sarım',
                'slug' => 'cift-dalli-safir-mavi-orkide',
                'short_description' => 'Özel bordo tasarım ambalaj ve gümüş kurdelelerle sunulan 2 gövdeli canlı safir mavi Phalaenopsis orkide.',
                'description' => '<p>Eşsiz elektrik mavisi tonlarıyla dikkatleri üzerine çeken <strong>Çift Dallı Safir Mavi Orkide</strong>, modern ofisler ve özel kutlamalar için sıradışı bir görünüm sunar.</p>',
                'price' => 3290.00,
                'campaign_price' => 2790.00,
                'image_path' => 'products/9.png',
                'custom_badge' => 'Nadir Koleksiyon',
                'warranty_period' => '2-3 Ay Çiçek Ömrü',
                'technical_features' => "• Bitki & Dal: Çift Gövdeli Safir Mavi Phalaenopsis Orkide\n• Sunum: Bordo Tasarım Kağıdı & Gümüş Saten Kurdele\n• Yükseklik: 65 - 75 cm\n• Özellik: Bol Çiçekli İthal Üretim Seri",
            ],
            [
                'category_slug' => 'orkide-ve-saksi-cicekleri',
                'name' => 'Çift Dallı Asil Mor Phalaenopsis Orkide — Bordo Sarım',
                'slug' => 'cift-dalli-asil-mor-orkide',
                'short_description' => 'Bordo özel sargı ve gümüş kurdele detaylarıyla sunulan 2 gövdeli koyu mor Phalaenopsis orkide.',
                'description' => '<p>Zengin mor ve fuşya tonlarıyla göz dolduran <strong>Çift Dallı Asil Mor Orkide</strong>, üzerinde açılmayı bekleyen tomurcuklarıyla aylarca canlılığını sürdürür.</p>',
                'price' => 2890.00,
                'campaign_price' => 2490.00,
                'image_path' => 'products/16.png',
                'custom_badge' => 'Asil Seri',
                'warranty_period' => '2-3 Ay Çiçek Ömrü',
                'technical_features' => "• Bitki & Dal: Çift Dallı Koyu Mor Phalaenopsis Orkide\n• Sunum: Bordo İthal Kağıt & Gümüş Kurdele\n• Yükseklik: 65 - 75 cm\n• Çiçek Ömrü: Uzun Süreli Tomurcuk Açılımı",
            ],
            [
                'category_slug' => 'orkide-ve-saksi-cicekleri',
                'name' => 'Saksıda Canlı Pembe Lilyum — Pudra İthal Sarım',
                'slug' => 'saksida-canli-pembe-lilyum-pudra-sarim',
                'short_description' => 'Pudra pembe kağıt ve beyaz saten kurdeleyle sarılı, bol tomurcuklu köklü saksıda pembe Asya lilyumu.',
                'description' => '<p>Kesme çiçeklere kıyasla çok daha uzun ömürlü olan <strong>Saksıda Pembe Lilyum</strong>, hem açmış çiçekleri hem de günler içinde tek tek açacak taze tomurcuklarıyla bulunduğu mekanı mis gibi kokutur.</p>',
                'price' => 1990.00,
                'campaign_price' => 1690.00,
                'image_path' => 'products/13.png',
                'custom_badge' => 'Mis Kokulu',
                'warranty_period' => 'Uzun Ömürlü Saksı',
                'technical_features' => "• Bitki Türü: Köklü Saksıda Pembe Asya Lilyumu (Zambak)\n• Sunum: Pudra Pembe İthal Sarım & Beyaz Saten Kurdele\n• Boyut: Yaklaşık 45 - 55 cm Yükseklik\n• Avantaj: Kökleriyle Canlılığını Haftalarca Korur",
            ],
            [
                'category_slug' => 'orkide-ve-saksi-cicekleri',
                'name' => 'Kırmızı Antoryum (Anthurium) — Bordo Tasarım Sarım',
                'slug' => 'kirmizi-antoryum-bordo-sarim-saksi',
                'short_description' => 'Parlak kalp formlu koyu yeşil yapraklar ve canlı kırmızı çiçekli, bordo ambalajlı iç mekan Antoryum bitkisi.',
                'description' => '<p>Flamingo çiçeği olarak da bilinen <strong>Kırmızı Antoryum</strong>, parlak kırmızı çiçekleri ve kalp şeklindeki yemyeşil yapraklarıyla yıl boyunca canlı kalan dayanıklı bir saksı bitkisidir.</p>',
                'price' => 1890.00,
                'campaign_price' => 1590.00,
                'image_path' => 'products/3.png',
                'custom_badge' => 'Dayanıklı Bitki',
                'warranty_period' => 'Çok Yıllık Bitki',
                'technical_features' => "• Bitki Türü: Çok Çiçekli Canlı Kırmızı Antoryum\n• Sunum: Bordo Özel Tasarım Saksı Kağıdı\n• Boyut: Yaklaşık 40 - 45 cm Yükseklik\n• Bakım: Yarı Aydınlık İç Mekanlarda Haftalık Düzenli Sulama",
            ],
            [
                'category_slug' => 'orkide-ve-saksi-cicekleri',
                'name' => 'Barış Çiçeği (Spathiphyllum) — Beyaz Dekoratif Sargılı',
                'slug' => 'baris-cicegi-spathiphyllum-salon-bitkisi',
                'short_description' => 'Gri dokulu saksı ve beyaz sarım içinde hava temizleyen özelliğiyle bilinen canlı Barış Çiçeği (Yelken Çiçeği).',
                'description' => '<p>İç mekan havasını temizleyen yapısıyla ev ve ofislerin en sevilen yeşil bitkilerinden <strong>Barış Çiçeği (Spathiphyllum)</strong>, zarif beyaz çiçekleriyle huzur dolu bir görünüm sunar.</p>',
                'price' => 1590.00,
                'campaign_price' => 1290.00,
                'image_path' => 'products/2.png',
                'custom_badge' => 'Ofis & Ev Favorisi',
                'warranty_period' => 'Çok Yıllık Bitki',
                'technical_features' => "• Bitki Türü: Canlı Beyaz Çiçekli Spathiphyllum (Barış Çiçeği)\n• Sunum: Gri Dokulu Saksı & Beyaz Sarım\n• Boyut: Yaklaşık 45 - 50 cm Yükseklik\n• Bakım: Gölge & Yarı Gölge Ortamlara Tam Uyum",
            ],

            // === KATEGORİ 4: MEVSİM ÇİÇEKLERİ, AYÇİÇEĞİ & LİLYUM ===
            [
                'category_slug' => 'mevsim-cicekleri-ve-lilyum',
                'name' => 'Cam Vazoda Pembe Lilyum, 9 Kırmızı Gül & Kır Papatyası',
                'slug' => 'cam-vazoda-pembe-lilyum-9-gul-ve-papatya',
                'short_description' => 'Şeffaf cam vazoda 3 büyük dal pembe Casablanca lilyum, 9 kırmızı gül, kır papatyası ve taze okaliptus yaprakları.',
                'description' => '<p>İri pembe Casablanca lilyumlarının büyüleyici kokusunu 9 adet taze kırmızı gül ve bembeyaz kır papatyalarıyla buluşturan bu tasarım, şeffaf cam vazosuyla yaşam alanlarına şıklık katar.</p>',
                'price' => 3490.00,
                'campaign_price' => 2990.00,
                'image_path' => 'products/14.png',
                'custom_badge' => 'Premium Vazo',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: 9 Adet Kırmızı Gül, 3 Dal Pembe Casablanca Lilyum & Beyaz Papatyalar\n• Vazo: Şeffaf Silindir Cam Vazo\n• Yeşillik: Doğal Okaliptus & Mevsim Yaprakları\n• Boyut: Yaklaşık 50 - 55 cm Yükseklik",
            ],
            [
                'category_slug' => 'mevsim-cicekleri-ve-lilyum',
                'name' => 'Cam Vazoda 11\'li Güneş Ayçiçeği & Kuru Portakal Aranjmanı',
                'slug' => 'cam-vazoda-11li-gunes-aycicegi-ve-kuru-portakal',
                'short_description' => 'Rafya ve altın kurdeleli cam vazoda 11 adet taze ayçiçeği, sarı solidago ve kurutulmuş portakal dilimleri.',
                'description' => '<p>Pozitif enerjisiyle bulunduğu her odayı aydınlatan <strong>Cam Vazoda 11\'li Ayçiçeği Aranjmanı</strong>, kurutulmuş portakal dilimleri ve sarı solidago dokunuşlarıyla vazolu kullanıma hazır teslim edilir.</p>',
                'price' => 2590.00,
                'campaign_price' => 2190.00,
                'image_path' => 'products/21.png',
                'custom_badge' => 'Vazolu Yeni Ürün',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: 11 Adet Taze Güneş Ayçiçeği & Sarı Solidago (Altın Başak)\n• Detaylar: Kurutulmuş Doğal Portakal Dilimleri & Doğal Rafya\n• Vazo: Şeffaf Cam Vazo & Şampanya Altın Kurdele\n• Boyut: Yaklaşık 45 - 50 cm Yükseklik",
            ],
            [
                'category_slug' => 'mevsim-cicekleri-ve-lilyum',
                'name' => 'Siyah Gold Origami Ambalajda 11\'li Ayçiçeği Buketi',
                'slug' => 'siyah-gold-origami-11li-aycicegi-buketi',
                'short_description' => 'Altın çerçeveli siyah yarı transparan origami ambalajda 11 adet canlı sarı ayçiçeği, kuru portakal ve altın kurdele.',
                'description' => '<p>Siyah ile sarının yüksek kontrastlı modern uyumunu yansıtan <strong>Siyah Gold Origami Ayçiçeği Buketi</strong>, klasik buketlerin dışına çıkmak isteyenler için dikkat çekici bir tasarımdır.</p>',
                'price' => 2390.00,
                'campaign_price' => 1990.00,
                'image_path' => 'products/24.png',
                'custom_badge' => 'Modern Tasarım',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: 11 Adet Büyük Başlı Ayçiçeği & Sarı Solidago\n• Detaylar: Kuru Portakal Dilimleri, Doğal Rafya & Altın Saten Kurdele\n• Ambalaj: Gold Çerçeveli Siyah Origami Tasarım Kağıdı\n• Boyut: Yaklaşık 50 cm Yükseklik",
            ],
            [
                'category_slug' => 'mevsim-cicekleri-ve-lilyum',
                'name' => 'Beyaz Gold Origami Ambalajda 9\'lu Ayçiçeği Buketi',
                'slug' => 'beyaz-gold-origami-9lu-aycicegi-buketi',
                'short_description' => 'Altın kenar çizgili beyaz origami kağıtta 9 adet taze ayçiçeği, kuru portakal dilimleri ve rafya fiyonk.',
                'description' => '<p>Aydınlık beyaz ambalaj ile güneş sarısı ayçiçeklerini buluşturan <strong>Beyaz Gold Origami Ayçiçeği Buketi</strong>, gün ışığı enerjisini zarif bir çerçeveyle sevdiklerinize taşır.</p>',
                'price' => 2250.00,
                'campaign_price' => 1890.00,
                'image_path' => 'products/22.png',
                'custom_badge' => 'Zarif Buket',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: 9 Adet Taze Ayçiçeği & Sarı Solidago\n• Detaylar: Kurutulmuş Portakal Dilimleri & Doğal Rafya Bağlama\n• Ambalaj: Altın Kenar Çizgili Beyaz Origami Kağıt\n• Boyut: Yaklaşık 45 - 50 cm Yükseklik",
            ],
            [
                'category_slug' => 'mevsim-cicekleri-ve-lilyum',
                'name' => 'Doğal Kraft Ambalajda 9\'lu Ayçiçeği & Lavanta Buketi',
                'slug' => 'dogal-kraft-9lu-aycicegi-ve-lavanta-buketi',
                'short_description' => 'Doğal kraft buket kağıdında 9 adet ayçiçeği, kurutulmuş portakal dilimleri ve lavanta detaylı altın kurdele.',
                'description' => '<p>Doğal kraft kağıt dokusu, kuru lavanta demeti ve kuru portakal dilimleriyle rustik bir şıklık sunan <strong>Doğal Kraft Ayçiçeği Buketi</strong>, doğallıktan hoşlananlar için tasarlandı.</p>',
                'price' => 2150.00,
                'campaign_price' => 1790.00,
                'image_path' => 'products/25.png',
                'custom_badge' => 'Doğal Konsept',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: 9 Adet Canlı Sarı Ayçiçeği & Altın Solidago\n• Ekstra Dokunuş: Kuru Portakal Dilimleri & Kuru Lavanta Demeti\n• Ambalaj: Doğal Kraft Kağıt & Şampanya Altın Kurdele\n• Boyut: Yaklaşık 45 - 50 cm Yükseklik",
            ],
            [
                'category_slug' => 'mevsim-cicekleri-ve-lilyum',
                'name' => 'Beyaz Fitilli Seramik Vazoda Bahar Nergisi Aranjmanı',
                'slug' => 'beyaz-fitilli-vazoda-bahar-nergisi-aranjmani',
                'short_description' => 'Fitilli beyaz seramik vazo içerisinde yoğun sarı-beyaz mis kokulu taze bahar nergisi tasarımı.',
                'description' => '<p>İncecik taç yaprakları ve kendine özgü eşsiz kokusuyla bilinen <strong>Bahar Nergisleri</strong>, şık beyaz fitilli seramik vazoda yaşam alanlarına bahar tazeliği getirir.</p>',
                'price' => 2090.00,
                'campaign_price' => 1790.00,
                'image_path' => 'products/15.png',
                'custom_badge' => 'Bahar Koleksiyonu',
                'warranty_period' => '5-7 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: Dolgun Demet Taze Sarı-Beyaz Bahar Nergisi\n• Vazo: Fitilli Beyaz Mat Seramik Vazo\n• Boyut: Yaklaşık 38 - 42 cm Yükseklik\n• Koku: Doğal Yoğun & Ferah Çiçek Kokusu",
            ],
            [
                'category_slug' => 'mevsim-cicekleri-ve-lilyum',
                'name' => 'Pudra Ambalajda Renkli Gerbera, 3 Kırmızı Gül & Papatya Buketi',
                'slug' => 'pudra-ambalajda-gerbera-3-gul-papatya-buketi',
                'short_description' => 'Pudra pembe ambalajda 3 kırmızı gül, fuşya-turuncu-sarı gerberalar, beyaz papatya ve Seni Seviyorum kalp çubuğu.',
                'description' => '<p>Canlı renklerin enerjisini romantik bir dokunuşla birleştiren <strong>Renkli Gerbera, Gül &amp; Papatya Buketi</strong>, pudra pembe kağıdı ve saten kurdelesiyle kutlama ve tebriklerin neşeli yüzüdür.</p>',
                'price' => 1990.00,
                'campaign_price' => 1690.00,
                'image_path' => 'products/19.png',
                'custom_badge' => 'Neşeli Buket',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: 3 Adet Kırmızı Gül, Renkli Gerberalar (Fuşya, Turuncu, Sarı) & Kır Papatyaları\n• Ambalaj: Pudra Pembe Buket Kağıdı & Pembe Saten Fiyonk\n• Boyut: Yaklaşık 45 - 50 cm Yükseklik\n• Aksesuar: Seni Seviyorum Kalp Detayı Dahil",
            ],
            [
                'category_slug' => 'mevsim-cicekleri-ve-lilyum',
                'name' => 'Beyaz Ambalajda Sarı & Lila Krizantem ve Kır Papatyası Buketi',
                'slug' => 'beyaz-ambalajda-krizantem-ve-papatya-buketi',
                'short_description' => 'Beyaz dokulu ambalajda sarı ponpon krizantem, lila kasımpatı, beyaz papatya ve cipsofilya kır buketi.',
                'description' => '<p>Uzun dayanıklılığıyla öne çıkan sarı ve lila krizantemlerin taze beyaz kır papatyalarıyla harmanlandığı bu sade ve şık buket, her mevsim güvenli ve ferah bir gönderim sunar.</p>',
                'price' => 1690.00,
                'campaign_price' => 1390.00,
                'image_path' => 'products/23.png',
                'custom_badge' => 'Günün Fırsatı',
                'warranty_period' => '10+ Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: Sarı Ponpon Krizantem, Lila Kasımpatı, Beyaz Papatya & Cipso\n• Ambalaj: Dokulu İthal Beyaz Buket Kağıdı & Beyaz Kurdele\n• Boyut: Yaklaşık 40 - 45 cm Yükseklik\n• Avantaj: Uzun Vazoda Kalma Ömrü (10+ Gün)",
            ],

            // === KATEGORİ 5: AÇILIŞ, DÜĞÜN & ÇELENK ===
            [
                'category_slug' => 'acilis-dugun-ve-celenk',
                'name' => 'Ayaklı Siyah Kristal Vazoda 41 Kırmızı Gül, Beyaz Lilyum & Orkide Tören Aranjmanı',
                'slug' => 'ayakli-kristal-vazoda-41-gul-lilyum-ve-orkide',
                'short_description' => 'Kristal tabanlı siyah tören vazosunda 41 adet kırmızı gül, beyaz Casablanca lilyumlar ve 1 dal beyaz orkide.',
                'description' => '<p>İş yeri açılışları, düğün salonları, galalar ve önemli protokol davetleri için tasarlanan <strong>Ayaklı Siyah Kristal Vazoda Tören Aranjmanı</strong>, yüksek yapısı ve zengin gül-lilyum-orkide kompozisyonuyla mekanın odak noktası olur.</p>',
                'price' => 11490.00,
                'campaign_price' => 9990.00,
                'image_path' => 'products/1.png',
                'custom_badge' => 'Protokol & Açılış',
                'warranty_period' => '7-10 Gün Tazelik',
                'technical_features' => "• Çiçek İçeriği: 41 Adet Kırmızı Gül, 2 Dal Beyaz Casablanca Lilyum, 1 Dal Beyaz Orkide & Cipso\n• Stand & Vazo: Kristal Tabanlı Siyah Lüks Tören Vazo\n• Boyut: 100 - 115 cm Gösterişli Tören Yüksekliği\n• Kurumsal Hizmet: İsteğe Bağlı Ücretsiz Kurumsal İsim / Firma Şeridi Eklenir",
            ],
        ];

        $keptProductIds = [];
        $productBySlug = [];

        foreach ($products as $pData) {
            $cat = $catModels[$pData['category_slug']] ?? null;
            unset($pData['category_slug']);

            $effectivePrice = $pData['campaign_price'] ?? $pData['price'];
            $product = Product::updateOrCreate(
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

            // Eski/karmaşık galeri fotoğraflarını temizle; yalnızca temiz e-ticaret stüdyo kapak görseli kalsın
            $product->images()->delete();

            $keptProductIds[] = $product->id;
            $productBySlug[$product->slug] = $product;
        }

        // Eski ve stüdyo formatında olmayan karmaşık ürünleri temizle
        foreach (Product::whereNotIn('id', $keptProductIds)->get() as $obsolete) {
            $obsolete->images()->delete();
            if (OrderItem::where('product_id', $obsolete->id)->exists()) {
                $obsolete->update([
                    'is_active' => false,
                    'in_stock' => false,
                    'image_path' => 'products/6.png',
                ]);
            } else {
                $obsolete->reviews()->delete();
                $obsolete->brands()->detach();
                $obsolete->delete();
            }
        }

        // Kalıntı bozuk galeri yollarını temizle (yalnızca products/{1..25}.png kalabilir)
        ProductImage::whereNotIn('image_path', array_map(fn ($i) => "products/{$i}.png", range(1, 25)))->delete();

        // Ana sayfa vitrin ve kategori yönlendirmelerini yeni aktif ID'lere bağla
        Setting::updateOrCreate(['key' => 'home_cat_1'], ['value' => (string) $catModels['gul-buketleri']->id]);
        Setting::updateOrCreate(['key' => 'home_cat_2'], ['value' => (string) $catModels['orkide-ve-saksi-cicekleri']->id]);
        Setting::updateOrCreate(['key' => 'top_deal_1'], ['value' => (string) $productBySlug['45-kirmizi-ekvador-gulu-vip-buket']->id]);
        Setting::updateOrCreate(['key' => 'top_deal_2'], ['value' => (string) $productBySlug['31-kirmizi-kadife-gul-buketi']->id]);
        Setting::updateOrCreate(['key' => 'top_deal_3'], ['value' => (string) $productBySlug['15-kirmizi-gul-beyaz-gold-origami-buket']->id]);
        Setting::updateOrCreate(['key' => 'top_deal_4'], ['value' => (string) $productBySlug['cift-dalli-beyaz-phalaenopsis-orkide']->id]);
        Setting::updateOrCreate(['key' => 'flash_deal_product_id'], ['value' => (string) $productBySlug['45-kirmizi-ekvador-gulu-vip-buket']->id]);

        // 6. Kurumsal Sayfalar & Hukuki Tekilleştirme
        Page::whereIn('slug', [
            'mesafeli-satis-sozlesmesi',
            'on-bilgilendirme-formu',
            'kvkk',
            'kvkk-aydinlatma-metni',
            'gizlilik-politikasi',
            'cerez-politikasi',
            'teslimat-ve-iade',
            'teslimat-kosullari',
            'iade-kosullari',
        ])->delete();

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
            Page::updateOrCreate(
                ['slug' => $cPage['slug']],
                [
                    'title' => $cPage['title'],
                    'content' => $cPage['content'],
                    'is_active' => true,
                ]
            );
        }

        // 7. Ana Sayfa Varsayılan Karusel Sırası (Henüz tanımlı değilse)
        $defaultCarousels = [
            ['category_id' => $catModels['gul-buketleri']->id, 'title' => 'Gül Buketleri', 'enabled' => true, 'order' => 1, 'limit' => 10],
            ['category_id' => $catModels['orkide-ve-saksi-cicekleri']->id, 'title' => 'Orkideler & Saksı Bitkileri', 'enabled' => true, 'order' => 2, 'limit' => 10],
            ['category_id' => $catModels['vazoda-ve-kutuda-tasarimlar']->id, 'title' => 'Vazoda & Kutuda Tasarımlar', 'enabled' => true, 'order' => 3, 'limit' => 10],
            ['category_id' => $catModels['mevsim-cicekleri-ve-lilyum']->id, 'title' => 'Mevsim Çiçekleri, Ayçiçeği & Lilyum', 'enabled' => true, 'order' => 4, 'limit' => 10],
        ];
        Setting::firstOrCreate(
            ['key' => 'home_carousels_json'],
            ['value' => json_encode($defaultCarousels, JSON_UNESCAPED_UNICODE)]
        );

        // 8. Ana Sayfa Bento Hero, 3'lü Promo, Yuvarlak Kısayollar ve Geniş Banner (Tablo boşsa)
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
                    'title' => 'Ayçiçeği',
                    'bg_color' => '#FEF9C3',
                    'image_path' => 'products/24.png',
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
                    'image_path' => 'products/20.png',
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

        // Eski Tasarım Stüdyosu yönlendirmelerini vitrinden kaldır (yalnızca Laragon içi test olarak kalsın)
        if (Banner::where('link_url', '/kendi-cicegini-tasarla')->exists()) {
            Setting::updateOrCreate(['key' => 'home_show_wide_banner'], ['value' => '0']);
            Banner::where('placement', 'quick_circle')
                ->where('link_url', '/kendi-cicegini-tasarla')
                ->update([
                    'title' => 'Tüm Çiçekler',
                    'link_url' => '/urunler',
                ]);
            Banner::where('placement', 'wide_banner')
                ->where('link_url', '/kendi-cicegini-tasarla')
                ->update([
                    'title' => 'İstanbul İçi Aynı Gün VIP Teslimat',
                    'subtitle' => 'Özel tasarım gül buketleri, orkide ve aranjmanlarla sevdiklerinizi mutlu edin.',
                    'badge_text' => 'GÜNÜN KAMPANYASI',
                    'button_text' => 'Tüm Çiçekleri Keşfet',
                    'link_url' => '/urunler',
                    'is_active' => false,
                ]);
        }
    }
}

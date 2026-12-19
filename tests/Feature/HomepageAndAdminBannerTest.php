<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\FloristSeeder;
use Database\Seeders\HomepageShowcaseSeeder;
use Database\Seeders\RemoveNonLogoProductsSeeder;
use Database\Seeders\StudioBatchCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomepageAndAdminBannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_bento_banners_circles_grid_and_carousels(): void
    {
        $this->seed(FloristSeeder::class);

        $response = $this->get(route('home'));

        $response->assertStatus(200)
            ->assertSee('Aşkın En İddialı Hali: 45 Kırmızı Gül')
            ->assertSee('Güneş Enerjisi: Ayçiçekleri')
            ->assertSee('Şık ve Zarif Orkideler')
            ->assertSee('Kutuda Tasarımlar')
            ->assertSee('Öne Çıkan Çiçekler')
            ->assertSee('Tümünü Gör')
            ->assertDontSee('Hayalindeki Buketi Kendin Tasarla')
            ->assertDontSee('/kendi-cicegini-tasarla');

        $this->assertEquals(16, Banner::where('is_active', true)->count());
    }

    public function test_custom_flower_studio_is_only_accessible_locally_on_laragon_or_by_admin(): void
    {
        $this->seed(FloristSeeder::class);

        // Yerel Laragon test domaininde açık
        $this->get('http://istanbul-cicek-evi.test/kendi-cicegini-tasarla')
            ->assertStatus(200);

        // Canlı domainde misafire kapalı (404)
        $this->get('https://istanbulcicekevi.com/kendi-cicegini-tasarla')
            ->assertStatus(404);
    }

    public function test_admin_can_manage_homepage_settings_and_banners(): void
    {
        $this->seed(FloristSeeder::class);
        Storage::fake('public');

        $admin = User::where('email', 'admin@istanbulcicekevi.com')->firstOrFail();
        $firstCat = Category::where('is_active', true)->firstOrFail();
        $firstProd = Product::where('is_active', true)->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.homepage.index'))
            ->assertStatus(200)
            ->assertSee('Ana Sayfa Vitrin')
            ->assertSee('Kategori Ürün Karuselleri');

        $this->actingAs($admin)
            ->get(route('admin.banners.index'))
            ->assertStatus(200)
            ->assertSee('Sol Ana Hero')
            ->assertSee('Yuvarlak Kısayollar');

        $this->actingAs($admin)
            ->post(route('admin.homepage.update'), [
                'top_bar_active' => '1',
                'top_bar_text' => 'TEST ÖZEL DUYURU BAR',
                'top_bar_link' => '/urunler',
                'top_bar_link_text' => 'Keşfet',
                'top_bar_bg_color' => '#FFE4E6',
                'home_show_hero' => '1',
                'home_show_triple' => '1',
                'home_show_circles' => '1',
                'home_show_featured' => '1',
                'home_show_carousels' => '1',
                'home_show_wide_banner' => '1',
                'home_show_seo_guide' => '1',
                'home_show_faqs' => '1',
                'flash_deal_active' => '1',
                'home_featured_title' => 'Özel Test Vitrini',
                'home_featured_limit' => 10,
                'featured_product_ids' => [$firstProd->id],
                'carousels' => [
                    $firstCat->id => [
                        'enabled' => '1',
                        'title' => 'Test Karusel Başlığı',
                        'order' => 1,
                        'limit' => 5,
                    ],
                ],
                'top_deal_1' => $firstProd->id,
            ])
            ->assertRedirect(route('admin.homepage.index'));

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('TEST ÖZEL DUYURU BAR')
            ->assertSee('Özel Test Vitrini')
            ->assertSee('Test Karusel Başlığı');

        // Banner oluştur, pasifleştir ve sil (CLI ortamında GD bağımlılığı olmadan gerçek PNG baytı ile)
        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $fakeImg = UploadedFile::fake()->createWithContent('hero-custom.png', $tinyPng);

        $this->actingAs($admin)
            ->post(route('admin.banners.store'), [
                'placement' => 'hero_top_right',
                'title' => 'Test Sağ Banner',
                'subtitle' => 'Alt metin',
                'badge_text' => '%20 FIRSAT',
                'button_text' => 'İncele',
                'link_url' => '/urunler',
                'order' => 2,
                'is_active' => '1',
                'image' => $fakeImg,
            ])
            ->assertRedirect();

        $banner = Banner::where('title', 'Test Sağ Banner')->firstOrFail();
        $this->assertEquals('hero_top_right', $banner->placement);
        $this->assertTrue($banner->is_active);

        $this->actingAs($admin)
            ->patch(route('admin.banners.toggle', $banner))
            ->assertRedirect();
        $this->assertFalse($banner->fresh()->is_active);

        $this->actingAs($admin)
            ->delete(route('admin.banners.destroy', $banner))
            ->assertRedirect();
        $this->assertDatabaseMissing('banners', ['id' => $banner->id]);
    }

    public function test_seeders_never_overwrite_user_saved_texts_pages_settings_or_products(): void
    {
        $this->seed(FloristSeeder::class);

        // Kullanıcı canlı panelde ayarlarını, yasal metinlerini, sayfalarını, ürünlerini ve bannerlarını özelleştirmiş olsun
        Setting::setValue('site_title', 'Özel Kullanıcı Site Başlığı');
        Setting::setValue('top_bar_text', 'Özel Kullanıcı Duyuru Metni');
        Setting::setValue('legal_kvkk_content', 'Özel Kaydedilmiş KVKK Metni');
        Setting::setValue('flash_deal_title', 'Özel Fırsat Başlığım');
        Setting::where('key', 'home_featured_title')->delete();
        Setting::clearCache();

        Page::where('slug', 'hakkimizda')->update([
            'title' => 'Özel Hakkımızda Başlığı',
            'content' => 'Kullanıcının yazdığı özel hakkımızda yazısı.',
        ]);
        Page::create([
            'slug' => 'ozel-kullanici-sayfasi',
            'title' => 'Özel Kullanıcı Sayfası',
            'content' => 'Bu yazı kesinlikle silinmemeli.',
            'is_active' => true,
        ]);

        Category::where('slug', 'gul-buketleri')->update([
            'name' => 'Özel Gül Kategorim',
            'description' => 'Özel kategori açıklamam',
        ]);

        Product::where('slug', '45-kirmizi-ekvador-gulu-vip-buket')->update([
            'name' => 'Özel 45 Gül Ürünüm',
            'description' => 'Kullanıcının yazdığı özel ürün açıklaması.',
            'price' => 12345.00,
        ]);
        Product::create([
            'category_id' => Category::where('slug', 'gul-buketleri')->firstOrFail()->id,
            'name' => 'Kullanıcının Eklediği Özel Buket',
            'slug' => 'kullanicinin-ekledigi-ozel-buket',
            'description' => 'Özel ürün açıklaması silinmemeli.',
            'price' => 2500.00,
            'in_stock' => true,
            'is_active' => true,
        ]);

        Banner::where('placement', 'hero_main')->update([
            'title' => 'Özel Banner Başlığım',
            'subtitle' => 'Özel Banner Alt Yazım',
        ]);

        // Güncelleme seeder'ları çalıştırıldığında hiçbir kullanıcı verisi ezilmemeli/silinmemeli
        $this->seed(HomepageShowcaseSeeder::class);
        $this->seed(FloristSeeder::class);

        $this->assertEquals('Özel Kullanıcı Site Başlığı', Setting::getValue('site_title'));
        $this->assertEquals('Özel Kullanıcı Duyuru Metni', Setting::getValue('top_bar_text'));
        $this->assertEquals('Özel Kaydedilmiş KVKK Metni', Setting::getValue('legal_kvkk_content'));
        $this->assertEquals('Özel Fırsat Başlığım', Setting::getValue('flash_deal_title'));
        // Eksik anahtar ise güvenle tamamlanmalı
        $this->assertEquals('Öne Çıkan Çiçekler', Setting::getValue('home_featured_title'));

        $this->assertDatabaseHas('pages', [
            'slug' => 'hakkimizda',
            'title' => 'Özel Hakkımızda Başlığı',
            'content' => 'Kullanıcının yazdığı özel hakkımızda yazısı.',
        ]);
        $this->assertDatabaseHas('pages', [
            'slug' => 'ozel-kullanici-sayfasi',
            'content' => 'Bu yazı kesinlikle silinmemeli.',
        ]);

        $this->assertDatabaseHas('categories', [
            'slug' => 'gul-buketleri',
            'name' => 'Özel Gül Kategorim',
            'description' => 'Özel kategori açıklamam',
        ]);

        $this->assertDatabaseHas('products', [
            'slug' => '45-kirmizi-ekvador-gulu-vip-buket',
            'name' => 'Özel 45 Gül Ürünüm',
            'description' => 'Kullanıcının yazdığı özel ürün açıklaması.',
            'price' => 12345.00,
        ]);
        $this->assertDatabaseHas('products', [
            'slug' => 'kullanicinin-ekledigi-ozel-buket',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('banners', [
            'placement' => 'hero_main',
            'title' => 'Özel Banner Başlığım',
            'subtitle' => 'Özel Banner Alt Yazım',
        ]);
    }

    public function test_florist_and_cleanup_seeders_keep_logo_and_ekstra_oguz_amca_products_only(): void
    {
        // Kullanıcının canlı sitede farklı slug'lı mevcut kategorisi ve kendi yüklediği ürünü olsun
        $existingRoseCat = Category::create([
            'name' => 'Gül Buketleri',
            'slug' => 'ozel-guller',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $customProduct = Product::create([
            'category_id' => $existingRoseCat->id,
            'name' => 'Şatafatlı Kasımpatı Buketi',
            'slug' => 'satafatli-kasimpati-buketi',
            'price' => 4500.00,
            'image_path' => 'products/custom_user.webp',
            'is_active' => true,
            'in_stock' => true,
        ]);

        // Önceki istenmeyen 20..25 ürünlerinden biri yanlışlıkla eklenmiş olsun
        $nonLogoOld = Product::create([
            'category_id' => $existingRoseCat->id,
            'name' => '15 Kırmızı Gül Buketi — Beyaz Gold Origami Ambalaj',
            'slug' => '15-kirmizi-gul-beyaz-gold-origami-buket',
            'price' => 3590.00,
            'image_path' => 'products/20.png',
            'is_active' => true,
            'in_stock' => true,
        ]);
        Setting::setValue('top_deal_3', (string) $nonLogoOld->id);

        // Temizlik + FloristSeeder + StudioBatchCatalogSeeder çalıştırıldığında 19 logolu + 7 ekstra + kullanıcı ürünü kalmalı
        $this->seed(RemoveNonLogoProductsSeeder::class);

        // Kullanıcının özel ürünü ve özel kategorisi korunmalı (ikinci Gül Buketleri açılmamalı)
        $this->assertEquals(1, Category::where('name', 'Gül Buketleri')->count());
        $this->assertDatabaseHas('products', [
            'id' => $customProduct->id,
            'name' => 'Şatafatlı Kasımpatı Buketi',
            'is_active' => true,
        ]);

        // 19 logolu görsel (products/1.png..19.png) aktif olmalı
        foreach (range(1, 19) as $num) {
            $this->assertDatabaseHas('products', [
                'image_path' => "products/{$num}.png",
                'is_active' => true,
            ]);
            $this->assertFileExists(public_path("images/products/{$num}.png"));
        }

        // 20..25 arası istenmeyen ürünler tamamen kaldırılmış olmalı
        foreach (range(20, 25) as $num) {
            $this->assertDatabaseMissing('products', [
                'image_path' => "products/{$num}.png",
            ]);
        }

        // "ekstra oğuz amca" klasöründeki 7 ürün KDV dahil exact fiyatlarıyla aktif olmalı
        $expectedExtra = [
            26 => 2650.00,
            27 => 1750.00,
            28 => 2650.00,
            29 => 13200.00,
            30 => 2100.00,
            31 => 3500.00,
            32 => 4200.00,
        ];
        foreach ($expectedExtra as $num => $price) {
            $this->assertDatabaseHas('products', [
                'image_path' => "products/{$num}.png",
                'price' => $price,
                'is_active' => true,
            ]);
            $this->assertFileExists(public_path("images/products/{$num}.png"));
        }

        // Toplamda 19 logolu + 7 ekstra + 1 kullanıcı ürünü = 27 aktif ürün olmalı
        $this->assertEquals(27, Product::where('is_active', true)->count());

        // Silinen 20.png ürününe bakan top_deal_3 geçerli logolu ürüne onarılmış olmalı
        $this->assertNotEquals((string) $nonLogoOld->id, Setting::getValue('top_deal_3'));

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('101 Yapay Kırmızı Gül Dev VIP Buket');
    }
}

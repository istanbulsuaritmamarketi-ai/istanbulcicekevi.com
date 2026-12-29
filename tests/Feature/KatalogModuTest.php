<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Support\Katalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/** ETBİS kaydı tamamlanana kadar site yalnızca ürün kataloğudur: ürün görünür, fiyat ve satış yoktur. */
class KatalogModuTest extends TestCase
{
    use RefreshDatabase;

    private Product $urun;

    protected function setUp(): void
    {
        parent::setUp();
        config(['katalog.satis_acik' => false]);

        $kategori = Category::create(['name' => 'Deneme Kategorisi', 'slug' => 'deneme-kategorisi', 'is_active' => true]);
        $this->urun = Product::create([
            'category_id' => $kategori->id,
            'name' => 'Deneme Ürünü',
            'slug' => 'deneme-urunu',
            'price' => 7431,
            'short_description' => 'Kısa açıklama',
            'description' => '<p>Uzun açıklama.</p>',
            'is_active' => true,
        ]);
    }

    public function test_urunler_gorunur_ama_fiyat_ve_sepet_gorunmez(): void
    {
        $adresler = [
            route('home'),
            route('products.index'),
            route('category.show', 'deneme-kategorisi'),
            route('product.show', $this->urun->slug),
        ];

        foreach ($adresler as $adres) {
            $this->get($adres)->assertOk()
                ->assertDontSee('7.431')
                ->assertDontSee('7431')
                ->assertDontSee('₺')
                ->assertDontSee('Sepete Ekle')
                ->assertDontSee('"offers"', false)
                ->assertDontSee('href="'.route('cart.index').'"', false);
        }

        $this->get(route('product.show', $this->urun->slug))
            ->assertSee('Deneme Ürünü')
            ->assertSee('Online satışımız yakında açılıyor');
    }

    public function test_satis_acilinca_fiyat_geri_gelir(): void
    {
        config(['katalog.satis_acik' => true]);

        $this->get(route('product.show', $this->urun->slug))->assertOk()
            ->assertSee('7.431')
            ->assertDontSee('Online satışımız yakında açılıyor');
    }

    public function test_kapali_modda_fiyat_suzgeci_fiyati_ele_vermez(): void
    {
        $this->get(route('products.index', ['max_price' => 100, 'sort' => 'price_asc']))->assertOk()->assertSee('Deneme Ürünü');

        config(['katalog.satis_acik' => true]);
        $this->get(route('products.index', ['max_price' => 100]))->assertOk()->assertDontSee('Deneme Ürünü');
    }

    public function test_kapali_modda_teslimat_sozu_verilmez(): void
    {
        $this->assertSame('<title>Kadıköy Çiçekçi</title>', Katalog::htmlTemizle('<title>Aynı Gün Teslimat | Kadıköy Çiçekçi</title>'));
        $this->assertTrue(Katalog::satisSozuVar('İstanbul içi 90 dakikada kurye ile teslim'));
        $this->assertFalse(Katalog::satisSozuVar('Saplarını kesip 15 dakika suda bekletin'));
    }

    public function test_su_aritma_sayfalari_cicek_sitesinde_acilmaz(): void
    {
        config(['katalog.satis_acik' => true]);

        foreach (['/tasarruf-hesapla', '/filtre-bulucu', '/marka/ihlas'] as $adres) {
            $this->get($adres)->assertStatus(301)->assertRedirect('/urunler');
        }
        $this->get('/servis-talebi')->assertStatus(301)->assertRedirect('/iletisim');
    }

    public function test_sepet_ve_odeme_adresleri_kapalidir(): void
    {
        $adresler = ['/sepet', '/odeme', '/tasarruf-hesapla'];
        if (Route::has('paytr.iframe')) {
            $adresler[] = '/odeme/paytr/SIP-1';
        }

        foreach ($adresler as $adres) {
            $this->get($adres)->assertRedirect(route('products.index'));
        }

        $this->post('/sepet/ekle/'.$this->urun->id)->assertRedirect(route('products.index'));
        $this->postJson('/sepet/ekle/'.$this->urun->id)->assertForbidden();
        $this->post('/odeme', ['customer_name' => 'Deneme'])->assertRedirect(route('products.index'));
        $this->postJson('/leads', ['name' => 'Deneme', 'phone' => '05000000000'])->assertForbidden();

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_onceden_verilmis_siparislerin_yolu_acik_kalir(): void
    {
        $this->get(route('order.track'))->assertOk();
        $this->assertNotContains($this->post('/paytr/callback')->getStatusCode(), [303, 403, 419]);
    }

    public function test_google_alisveris_beslemesi_bosalir(): void
    {
        $this->get(route('feed.googleMerchant'))->assertOk()->assertDontSee('<item>', false);

        config(['katalog.satis_acik' => true]);
        $this->get(route('feed.googleMerchant'))->assertOk()->assertSee('<item>', false);
    }

    public function test_arama_aciklamasindan_siparis_cagrisi_cikar(): void
    {
        $temiz = Katalog::htmlTemizle('<title>Orkide Fiyatları</title><meta name="description" content="Zarif orkideler. Aynı gün teslimatla sipariş verin.">');

        $this->assertSame('<title>Orkide Modelleri</title><meta name="description" content="Zarif orkideler.">', $temiz);

        $tekCumle = Katalog::htmlTemizle('<meta name="description" content="Kaliteli cihazlar, orijinal filtreler, uygun fiyatlar, kapıda ödeme ve ücretsiz montaj.">');
        $this->assertSame('<meta name="description" content="Kaliteli cihazlar, orijinal filtreler">', $tekCumle);
    }

    public function test_yapisal_veride_satis_sorulari_kalmaz(): void
    {
        $soru = fn (string $ad, string $yanit): array => ['@type' => 'Question', 'name' => $ad, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $yanit]];
        $sss = fn (array ...$sorular): string => '<script type="application/ld+json">'.json_encode(['@type' => 'FAQPage', 'mainEntity' => $sorular]).'</script>';

        $bakim = $soru('Bakım nasıl yapılır?', 'Suyunu her gün tazeleyin.');
        $odeme = $soru('Nasıl öderim?', 'Kapıda ödeme yapabilirsiniz.');

        $temiz = Katalog::htmlTemizle($sss($bakim, $odeme));
        $this->assertStringContainsString('Bakım nasıl yapılır?', $temiz);
        $this->assertStringNotContainsString('öde', $temiz);
        $this->assertStringContainsString('"mainEntity":[{', $temiz);
        $this->assertSame('', Katalog::htmlTemizle($sss($odeme)));
    }

    public function test_yapay_zeka_asistani_fiyat_ve_siparis_sozu_vermez(): void
    {
        foreach (['en ucuz ürün hangisi, fiyatı ne kadar?', 'teslimat ve montaj nasıl oluyor?'] as $soru) {
            $yanit = $this->postJson(route('arimo.ask'), ['message' => $soru])->assertOk()->json();

            $this->assertFalse(Katalog::satisSozuVar($yanit['reply'].' '.$yanit['action_text']), $yanit['reply'].' | '.$yanit['action_text']);
            foreach ($yanit['products'] as $urun) {
                $this->assertNull($urun['price']);
                $this->assertNull($urun['campaign_price']);
            }
        }
    }

    public function test_metinlerde_kalan_tutarlar_temizlenir(): void
    {
        $html = '<title>Gül Siparişi</title><meta name="description" content="Güller 499 TL\'den başlayan fiyatlarla.">'
            .'<script type="application/ld+json">{"@type":"Product","name":"Gül","offers":{"price":"499"}}</script>'
            .'<p data-product-price="499">Taze güller. Sadece ₺499,90! Her gün gelir.</p>'
            .'<script>var a = "₺1";</script><textarea>500 TL</textarea>';

        $temiz = Katalog::htmlTemizle($html);

        $this->assertStringContainsString('<title>Gül Kataloğu</title>', $temiz);
        $this->assertStringContainsString('{"@type":"Product","name":"Gül"}', $temiz);
        $this->assertStringContainsString('<p>Taze güller. Her gün gelir.</p>', $temiz);
        $this->assertStringNotContainsString('499', $temiz);
        $this->assertStringContainsString('<script>var a = "₺1";</script><textarea>500 TL</textarea>', $temiz);
    }

    public function test_site_aciklamasindaki_teslim_vaadi_yumusatilir(): void
    {
        $this->assertSame('Atölyemiz — Taze Çiçek, Gül Buketleri ve Orkide', Katalog::aciklama('Atölyemiz — Aynı Gün Taze Çiçek, Gül Buketleri ve Orkide'));
        $this->assertSame('Taze çiçek kataloğu.', Katalog::aciklama('Aynı gün taze çiçek siparişi.'));
    }

    public function test_urun_metninde_tutar_notu_ve_teslim_vaadi_kalmaz(): void
    {
        $this->assertSame('Cam vazoda 3 kırmızı gül ve papatya.', Katalog::icerik('Cam vazoda 3 kırmızı gül (3 × 200 TL = 600 TL) ve papatya.'));
        $this->assertSame('Beyaz lilyum buketi.', Katalog::icerik('Beyaz lilyum buketi (KDV dahil).'));
        $this->assertSame('Beyaz lilyum buketi.', Katalog::icerik('Beyaz lilyum buketi. %20 KDV dahil net fiyattır.'));
        $this->assertSame("• Ambalaj: Mat kağıt\n• Boyut: 45 cm", Katalog::icerik("• Ambalaj: Mat kağıt\n• Fiyatlandırma: KDV dahil\n• Boyut: 45 cm"));
        $this->assertSame('<p>Kuru portakal detaylı mor orkide hazırlanır.</p>', Katalog::icerik('<p>Kuru portakal detaylı mor orkide aynı gün teslim edilir.</p>'));
        $this->assertSame('Renkli hüsnüyusuflar hasır sepette.', Katalog::icerik('Renkli hüsnüyusuflar hasır sepette.'));
        $this->assertSame('<p>11 kırmızı gül.</p>', Katalog::icerik('<p>11 kırmızı gül.</p><p><strong>Teslimat:</strong> Kart notuyla aynı gün teslim edilir.</p>'));
    }

    public function test_icerikten_yalnizca_satis_sozleri_cikar(): void
    {
        config(['katalog.satis_acik' => false]);
        $tanitim = str_repeat('Her tasarım atölyemizde özenle hazırlanır. ', 9);

        $this->assertSame(
            "<p>{$tanitim}</p><ul><li>Doğal malzeme</li></ul>",
            Katalog::icerik("<p>{$tanitim}</p><p>KAMPANYALARIMIZ</p><ul><li>Kapıda ödeme</li><li>Doğal malzeme</li></ul>")
        );
        $this->assertSame(trim($tanitim).' Bakımı kolaydır.', Katalog::icerik($tanitim.'Sepette %10 indirim var. Bakımı kolaydır.'));
        $this->assertSame('Kampanya', Katalog::icerik('Kampanya'));

        config(['katalog.satis_acik' => true]);
        $this->assertSame('Kapıda ödeme var.', Katalog::icerik('Kapıda ödeme var.'));
    }
}

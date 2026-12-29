<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Arama, sözcüğün içinden marka yakalamadan doğru ürünlere gider. */
class UrunAramaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $kategori = Category::create(['name' => 'Çiçekler', 'slug' => 'deneme', 'is_active' => true]);
        foreach (['Gold Kutuda Kırmızı Gül', 'Beyaz Orkide'] as $sira => $ad) {
            Product::create(['category_id' => $kategori->id, 'name' => $ad, 'slug' => 'urun-'.$sira, 'price' => 100, 'description' => $ad, 'is_active' => true]);
        }

        $arcelik = Brand::create(['name' => 'Arçelik', 'slug' => 'arcelik', 'search_query' => 'arcelik, arçelik', 'is_active' => true]);
        Brand::create(['name' => 'Gold Kabinli', 'slug' => 'gold-kabinli', 'parent_id' => $arcelik->id, 'search_query' => 'arcelik gold', 'is_active' => true]);
    }

    public function test_cicek_aramasi_su_aritma_markasina_yonlenmez(): void
    {
        $this->get('/urunler?search=gold')->assertOk()->assertSee('Gold Kutuda Kırmızı Gül')->assertDontSee('Beyaz Orkide');
        $this->get('/urunler?search=gül kutuda')->assertOk()->assertSee('Gold Kutuda Kırmızı Gül');
    }
}

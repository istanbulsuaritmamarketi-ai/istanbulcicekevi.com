<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();

        $bannerCounts = Banner::selectRaw('placement, count(*) as total')
            ->where('is_active', true)
            ->groupBy('placement')
            ->pluck('total', 'placement')
            ->toArray();

        $carouselConfig = json_decode($settings['home_carousels_json'] ?? '[]', true);
        if (!is_array($carouselConfig) || empty($carouselConfig)) {
            $carouselConfig = $categories->take(4)->values()->map(function ($cat, $idx) {
                return [
                    'category_id' => $cat->id,
                    'title' => $cat->name,
                    'enabled' => true,
                    'order' => $idx + 1,
                    'limit' => 10,
                ];
            })->toArray();
        }

        $carouselById = collect($carouselConfig)->keyBy('category_id');
        $featuredIds = array_map('intval', json_decode($settings['home_featured_product_ids'] ?? '[]', true) ?: []);

        return view('admin.homepage.index', compact(
            'settings',
            'categories',
            'products',
            'bannerCounts',
            'carouselById',
            'featuredIds'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'top_bar_text' => 'nullable|string|max:255',
            'top_bar_link' => 'nullable|string|max:255',
            'top_bar_link_text' => 'nullable|string|max:80',
            'top_bar_bg_color' => 'nullable|string|max:30',
            'home_featured_title' => 'nullable|string|max:120',
            'home_featured_subtitle' => 'nullable|string|max:255',
            'home_featured_limit' => 'nullable|integer|min:5|max:40',
            'top_deal_1' => 'nullable|exists:products,id',
            'top_deal_2' => 'nullable|exists:products,id',
            'top_deal_3' => 'nullable|exists:products,id',
            'top_deal_4' => 'nullable|exists:products,id',
        ]);

        // 1. Bool Anahtarlar
        $toggles = [
            'top_bar_active',
            'home_show_hero',
            'home_show_triple',
            'home_show_circles',
            'home_show_featured',
            'home_show_carousels',
            'home_show_wide_banner',
            'home_show_seo_guide',
            'home_show_faqs',
            'flash_deal_active',
        ];
        foreach ($toggles as $key) {
            Setting::setValue($key, $request->boolean($key) ? '1' : '0');
        }

        // 2. Metin & Seçim Değerleri
        $scalars = [
            'top_bar_text',
            'top_bar_link',
            'top_bar_link_text',
            'top_bar_bg_color',
            'home_featured_title',
            'home_featured_subtitle',
            'home_featured_limit',
            'top_deal_1',
            'top_deal_2',
            'top_deal_3',
            'top_deal_4',
        ];
        foreach ($scalars as $key) {
            Setting::setValue($key, (string) ($request->input($key) ?? ''));
        }

        // 3. Öne Çıkan Ürün Seçimi (opsiyonel sıralı ID dizisi)
        $featuredIds = collect($request->input('featured_product_ids', []))
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values()
            ->all();
        Setting::setValue('home_featured_product_ids', json_encode($featuredIds));

        // 4. Kategori Karusel Konfigürasyonu
        $carouselsInput = $request->input('carousels', []);
        $normalized = [];
        foreach ($carouselsInput as $catId => $row) {
            if (!is_array($row)) {
                continue;
            }
            $normalized[] = [
                'category_id' => (int) $catId,
                'enabled' => !empty($row['enabled']),
                'title' => trim((string) ($row['title'] ?? '')),
                'order' => (int) ($row['order'] ?? 99),
                'limit' => max(5, min(20, (int) ($row['limit'] ?? 10))),
            ];
        }
        usort($normalized, fn ($a, $b) => $a['order'] <=> $b['order']);
        Setting::setValue('home_carousels_json', json_encode($normalized, JSON_UNESCAPED_UNICODE));

        return redirect()
            ->route('admin.homepage.index')
            ->with('success', 'Ana sayfa vitrin düzeni, duyuru barı ve karusel ayarları kaydedildi.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $settings = Setting::allCached();

        // 1. Öne Çıkan Çiçekler (5 Sütunlu Grid)
        $featuredLimit = max(5, min(40, (int) ($settings['home_featured_limit'] ?? 15)));
        $selectedFeaturedIds = array_values(array_filter(array_map('intval', json_decode($settings['home_featured_product_ids'] ?? '[]', true) ?: [])));

        if ($request->filled('search')) {
            $term = $request->search;
            $featuredProducts = Product::with('category')
                ->where('is_active', true)
                ->where(function ($q) use ($term) {
                    $q->where('name', 'like', '%' . $term . '%')
                      ->orWhere('short_description', 'like', '%' . $term . '%');
                })
                ->take($featuredLimit)
                ->get();
        } elseif (!empty($selectedFeaturedIds)) {
            $featuredProducts = Product::with('category')
                ->where('is_active', true)
                ->whereIn('id', $selectedFeaturedIds)
                ->get()
                ->sortBy(fn ($p) => array_search($p->id, $selectedFeaturedIds))
                ->values()
                ->take($featuredLimit);

            if ($featuredProducts->count() < $featuredLimit) {
                $more = Product::with('category')
                    ->where('is_active', true)
                    ->whereNotIn('id', $featuredProducts->pluck('id'))
                    ->orderByDesc('campaign_price')
                    ->orderByDesc('id')
                    ->take($featuredLimit - $featuredProducts->count())
                    ->get();
                $featuredProducts = $featuredProducts->concat($more);
            }
        } else {
            $featuredProducts = Product::with('category')
                ->where('is_active', true)
                ->orderByDesc('id')
                ->take($featuredLimit)
                ->get();
        }

        // 2. Yüzen Günün Fırsatı Slider Ürünleri (top_deal_1..4)
        $topDealIds = array_values(array_filter([
            $settings['top_deal_1'] ?? null,
            $settings['top_deal_2'] ?? null,
            $settings['top_deal_3'] ?? null,
            $settings['top_deal_4'] ?? null,
        ]));

        if (!empty($topDealIds)) {
            $topDealProducts = Product::with('category')
                ->whereIn('id', $topDealIds)
                ->where('is_active', true)
                ->get()
                ->sortBy(fn ($p) => array_search($p->id, $topDealIds))
                ->values();
        } else {
            $topDealProducts = Product::with('category')->where('is_active', true)->take(4)->get();
        }

        // 3. Yerleşim Bazlı Bannerlar
        $banners = Banner::where('is_active', true)
            ->orderBy('order')
            ->orderBy('id')
            ->get();
        $bannersByPlacement = $banners->groupBy('placement');

        // 4. Kategori Ürün Karuselleri
        $carouselConfig = json_decode($settings['home_carousels_json'] ?? '[]', true);
        $carouselSections = collect();
        $catById = $categories->keyBy('id');

        if (is_array($carouselConfig) && !empty($carouselConfig)) {
            foreach ($carouselConfig as $row) {
                if (empty($row['enabled'])) {
                    continue;
                }
                $cat = $catById->get((int) ($row['category_id'] ?? 0));
                if (!$cat) {
                    continue;
                }
                $limit = max(5, min(20, (int) ($row['limit'] ?? 10)));
                $catProducts = $cat->products()->with('category')->where('is_active', true)->orderByDesc('id')->take($limit)->get();
                if ($cat->slug === 'gul-buketleri' && $catProducts->count() < 5) {
                    $extraRoses = Product::with('category')
                        ->where('is_active', true)
                        ->whereNotIn('id', $catProducts->pluck('id'))
                        ->where('name', 'like', '%Gül%')
                        ->orderByDesc('campaign_price')
                        ->take(5 - $catProducts->count())
                        ->get();
                    $catProducts = $catProducts->concat($extraRoses);
                }
                if ($catProducts->isNotEmpty()) {
                    $carouselSections->push([
                        'category' => $cat,
                        'title' => !empty($row['title']) ? $row['title'] : $cat->name,
                        'products' => $catProducts,
                    ]);
                }
            }
        } else {
            foreach ($categories->take(4) as $cat) {
                $catProducts = $cat->products()->with('category')->where('is_active', true)->orderByDesc('id')->take(10)->get();
                if ($catProducts->isNotEmpty()) {
                    $carouselSections->push([
                        'category' => $cat,
                        'title' => $cat->name,
                        'products' => $catProducts,
                    ]);
                }
            }
        }

        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();

        $homeCat1 = !empty($settings['home_cat_1']) ? $catById->get((int) $settings['home_cat_1']) : $categories->first();
        $homeCat2 = !empty($settings['home_cat_2']) ? $catById->get((int) $settings['home_cat_2']) : $categories->skip(1)->first();

        return view('welcome', compact(
            'categories',
            'homeCat1',
            'homeCat2',
            'featuredProducts',
            'topDealProducts',
            'banners',
            'bannersByPlacement',
            'carouselSections',
            'faqs',
            'settings'
        ));
    }
}

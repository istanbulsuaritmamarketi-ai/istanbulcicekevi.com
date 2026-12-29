<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Setting;
use App\Support\Katalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $buildPayload = function () use ($request): array {
            $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
            $settings = Setting::allCached();

            $baseProductQuery = fn () => Product::with('category')
                ->where('is_active', true)
                ->withCount('approvedReviews as approved_reviews_count')
                ->withAvg('approvedReviews as approved_reviews_avg', 'rating');

            // 1. Öne Çıkan Çiçekler (5 Sütunlu Grid)
            $featuredLimit = max(5, min(40, (int) ($settings['home_featured_limit'] ?? 15)));
            $selectedFeaturedIds = array_values(array_filter(array_map('intval', json_decode($settings['home_featured_product_ids'] ?? '[]', true) ?: [])));

            if ($request->filled('search')) {
                $term = $request->search;
                $featuredProducts = $baseProductQuery()
                    ->where(function ($q) use ($term) {
                        $q->where('name', 'like', '%' . $term . '%')
                          ->orWhere('short_description', 'like', '%' . $term . '%');
                    })
                    ->take($featuredLimit)
                    ->get();
            } elseif (!empty($selectedFeaturedIds)) {
                $featuredProducts = $baseProductQuery()
                    ->whereIn('id', $selectedFeaturedIds)
                    ->get()
                    ->sortBy(fn ($p) => array_search($p->id, $selectedFeaturedIds))
                    ->values()
                    ->take($featuredLimit);

                if ($featuredProducts->count() < $featuredLimit) {
                    $more = $baseProductQuery()
                        ->whereNotIn('id', $featuredProducts->pluck('id'))
                        ->orderByDesc('campaign_price')
                        ->orderByDesc('id')
                        ->take($featuredLimit - $featuredProducts->count())
                        ->get();
                    $featuredProducts = $featuredProducts->concat($more);
                }
            } else {
                $featuredProducts = $baseProductQuery()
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
                $topDealProducts = $baseProductQuery()
                    ->whereIn('id', $topDealIds)
                    ->get()
                    ->sortBy(fn ($p) => array_search($p->id, $topDealIds))
                    ->values();
            } else {
                $topDealProducts = $baseProductQuery()->take(4)->get();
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
                    $catProducts = $cat->products()->with('category')
                        ->where('is_active', true)
                        ->withCount('approvedReviews as approved_reviews_count')
                        ->withAvg('approvedReviews as approved_reviews_avg', 'rating')
                        ->orderByDesc('id')
                        ->take($limit)
                        ->get();
                    if ($cat->slug === 'gul-buketleri' && $catProducts->count() < 5) {
                        $extraRoses = $baseProductQuery()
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
                    $catProducts = $cat->products()->with('category')
                        ->where('is_active', true)
                        ->withCount('approvedReviews as approved_reviews_count')
                        ->withAvg('approvedReviews as approved_reviews_avg', 'rating')
                        ->orderByDesc('id')
                        ->take(10)
                        ->get();
                    if ($catProducts->isNotEmpty()) {
                        $carouselSections->push([
                            'category' => $cat,
                            'title' => $cat->name,
                            'products' => $catProducts,
                        ]);
                    }
                }
            }

            $faqs = Katalog::sorular(Faq::where('is_active', true)->orderBy('sort_order')->get());

            $homeCat1 = !empty($settings['home_cat_1']) ? $catById->get((int) $settings['home_cat_1']) : $categories->first();
            $homeCat2 = !empty($settings['home_cat_2']) ? $catById->get((int) $settings['home_cat_2']) : $categories->skip(1)->first();

            return compact(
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
            );
        };

        $data = $buildPayload();

        return view('welcome', $data);
    }
}

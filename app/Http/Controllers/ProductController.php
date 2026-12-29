<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)
            ->whereHas('products', fn ($sorgu) => $sorgu->where('is_active', true))
            ->withCount(['products' => fn ($sorgu) => $sorgu->where('is_active', true)])
            ->orderBy('sort_order')->get();

        $query = Product::where('is_active', true)->with('category');
        $compatibleNotice = null;

        // Arama (İsim, Kısa Açıklama, Açıklama ve Kategori Arama)
        if ($request->filled('search')) {
            $searchTerm = trim($request->search);

            // Aranan sözcüklerin hepsi geçen ürünler
            $kelimeler = array_slice(preg_split('/\s+/u', $searchTerm, -1, PREG_SPLIT_NO_EMPTY) ?: [], 0, 8);
            $eslesen = function ($sorgu) use ($kelimeler) {
                foreach ($kelimeler as $kelime) {
                    $sorgu->where(fn ($q) => $q->where('name', 'like', '%'.$kelime.'%')
                        ->orWhere('short_description', 'like', '%'.$kelime.'%')
                        ->orWhere('description', 'like', '%'.$kelime.'%')
                        ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', '%'.$kelime.'%')));
                }
            };

            $query->where($eslesen);
        }

        // Kategori filtresi
        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        // Fiyat filtresi
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sıralama
        match($request->get('sort', 'newest')) {
            'price_asc'  => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name'       => $query->orderBy('name', 'asc'),
            default      => $query->latest(),
        };

        $products = $query->paginate(16)->withQueryString();

        return view('products', compact('products', 'categories', 'compatibleNotice'));
    }
}

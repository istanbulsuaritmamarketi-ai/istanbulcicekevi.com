@props(['product', 'index' => 0])

@satisacik
@php
    $badgePalettes = [
        'bg-[#C8FCEA] text-emerald-950',
        'bg-[#FCE7F3] text-rose-950',
        'bg-[#FFEDD5] text-amber-950',
    ];
    $badgeClass = $badgePalettes[$index % count($badgePalettes)];
    $badgeLabel = $product->custom_badge ?: ($product->discount_percent ? 'Çiçek Gibi Fırsat' : 'Taze Mezat Seçimi');
    $effectivePrice = $product->campaign_price && $product->campaign_price < $product->price
        ? $product->campaign_price
        : $product->price;
@endphp
@else
@php
    $badgePalettes = [
        'bg-[#C8FCEA] text-emerald-950',
        'bg-[#FCE7F3] text-rose-950',
        'bg-[#FFEDD5] text-amber-950',
    ];
    $badgeClass = $badgePalettes[$index % count($badgePalettes)];
    $badgeLabel = 'Taze Mezat Seçimi';
@endphp
@endsatisacik

<div class="group bg-white rounded-2xl border border-gray-200/90 hover:border-rose-300 shadow-2xs hover:shadow-lg transition-all duration-200 overflow-hidden flex flex-col justify-between h-full">
    <div>
        <!-- Kare Ürün Görseli -->
        <div class="relative aspect-square w-full bg-white p-2.5 sm:p-3 overflow-hidden flex items-center justify-center">
            <a href="{{ route('product.show', $product->slug) }}" class="w-full h-full flex items-center justify-center">
                @if($product->image_path)
                    <img src="{{ $product->card_image_url }}"
                         alt="{{ $product->name }}"
                         loading="lazy"
                         decoding="async"
                         class="object-contain max-h-full max-w-full group-hover:scale-105 transition-transform duration-300">
                @else
                    <i class="fas fa-spa text-3xl text-rose-300"></i>
                @endif
            </a>

            <!-- Sağ Üst İkon: Ürün Detayı / Hızlı İncele -->
            <a href="{{ route('product.show', $product->slug) }}"
               title="Ürünü İncele"
               aria-label="{{ $product->name }}"
               class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-white/95 hover:bg-rose-50 text-gray-500 hover:text-rose-600 border border-gray-200/80 shadow-xs flex items-center justify-center transition-colors">
                <i class="far fa-heart text-xs"></i>
            </a>
        </div>

        <!-- Pastel Kampanya Şeridi (istanbulcicekleri.com kart stili) -->
        <div class="px-2.5 sm:px-3">
            <div class="w-full rounded-md px-2.5 py-1 text-[11px] font-bold truncate {{ $badgeClass }}">
                {{ $badgeLabel }}
            </div>
        </div>
    </div>

    <!-- Başlık, İndirim / Fiyat & Yıldız + Sepet Satırı -->
    <div class="p-2.5 sm:p-3.5 pt-2 flex flex-col justify-between flex-1">
        <a href="{{ route('product.show', $product->slug) }}" class="block mb-2">
            <h3 class="text-xs sm:text-[13px] font-bold text-gray-900 group-hover:text-rose-600 transition-colors line-clamp-2 leading-snug min-h-[2.25rem]">
                {{ $product->name }}
            </h3>
        </a>

        @satisacik
        <div>
            <!-- Fiyat Satırı -->
            <div class="flex flex-wrap items-center gap-1.5 mb-1.5">
                @if($product->discount_percent)
                    <span class="bg-[#E11D48] text-white text-[10px] font-black px-1.5 py-0.5 rounded-md leading-none">
                        %{{ $product->discount_percent }}
                    </span>
                    <span class="text-[11px] text-gray-400 line-through font-medium">
                        {{ number_format($product->price, 0, ',', '.') }} TL
                    </span>
                @endif
                <span class="text-sm sm:text-base font-black text-gray-950 tracking-tight">
                    {{ number_format($effectivePrice, 0, ',', '.') }} TL
                </span>
            </div>

            <!-- 5 Yıldız + Kompakt Sepet Ekle Butonu -->
            <div class="flex items-center justify-between pt-1.5 border-t border-gray-100">
                <x-urun-puan :product="$product" />
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1 text-[11px] font-extrabold text-rose-600 hover:text-white bg-rose-50 hover:bg-rose-600 px-2.5 py-1 rounded-lg transition-colors cursor-pointer"
                            title="Sepete Ekle">
                        <i class="fas fa-cart-plus text-[10px]"></i>
                        <span>Ekle</span>
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="pt-1.5 border-t border-gray-100">
            <a href="{{ route('product.show', $product->slug) }}"
               class="w-full inline-flex items-center justify-center gap-1 text-[11px] font-extrabold text-rose-600 hover:text-white bg-rose-50 hover:bg-rose-600 px-2.5 py-1.5 rounded-lg transition-colors">
                <span>İncele</span>
            </a>
        </div>
        @endsatisacik
    </div>
</div>

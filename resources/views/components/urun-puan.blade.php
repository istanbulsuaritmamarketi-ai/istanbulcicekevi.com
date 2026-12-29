@props(['product'])
{{-- Puanı yalnızca onaylı değerlendirmesi olan üründe gösterir; sayı sorguyla yüklenmiş olmalıdır. --}}
@if((int) $product->getAttribute('approved_reviews_count') > 0)
    <span class="inline-flex items-center gap-1 text-[10px] sm:text-xs font-bold text-amber-600 shrink-0">
        <i class="fas fa-star text-amber-400"></i>{{ number_format((float) $product->getAttribute('approved_reviews_avg'), 1, ',', '') }}
        <span class="text-gray-400 font-medium">({{ $product->getAttribute('approved_reviews_count') }})</span>
    </span>
@endif

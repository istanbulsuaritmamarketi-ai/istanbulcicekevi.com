@php
    // Yasal metinler satış kapalıyken de eksiksiz kalır.
    $icerik = preg_match('/sozlesme|kvkk|gizlilik|cerez|iade|kosul|bilgilendirme/', $page->slug) ? (string) $page->content : \App\Support\Katalog::icerik((string) $page->content);
@endphp
<x-frontend-layout 
    :title="$page->title . ' - İstanbul Çiçek Evi'" 
    :description="Str::limit(strip_tags($icerik), 155)">
    <div class="bg-gray-50 py-12 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100 p-8">
                <h1 class="text-3xl font-extrabold text-gray-900 mb-8 border-b pb-4">{{ $page->title }}</h1>
                <div class="prose max-w-none text-gray-700 leading-relaxed">
                    {!! $icerik === strip_tags($icerik) ? nl2br(e($icerik)) : $icerik !!}
                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>

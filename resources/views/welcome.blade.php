<x-frontend-layout>
    @php
        $heroMains = $bannersByPlacement->get('hero_main', collect())->values();
        $heroTopRight = $bannersByPlacement->get('hero_top_right', collect())->first();
        $heroBottomRight = $bannersByPlacement->get('hero_bottom_right', collect())->first();
        $triplePromos = $bannersByPlacement->get('triple_promo', collect())->take(3);
        $quickCircles = $bannersByPlacement->get('quick_circle', collect());
        $wideBanner = $bannersByPlacement->get('wide_banner', collect())->first();
    @endphp

    <!-- 1. ASİMETRİK 1 + 2 BENTO HERO BANNER ALANI (istanbulcicekleri.com stili) -->
    @if(($settings['home_show_hero'] ?? '1') == '1' && ($heroMains->isNotEmpty() || $heroTopRight || $heroBottomRight))
        <section class="bg-white pt-4 sm:pt-6 pb-3 sm:pb-4">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 sm:gap-3.5 items-stretch">

                    <!-- Sol Büyük Hero Banner / Slider (8 sütun) -->
                    @if($heroMains->isNotEmpty())
                        <div class="lg:col-span-8 relative rounded-2xl overflow-hidden shadow-sm border border-gray-100 h-[250px] sm:h-[360px] lg:h-[456px] group"
                             x-data="{
                                active: 0,
                                count: {{ $heroMains->count() }},
                                next() { if (this.count > 1) this.active = (this.active + 1) % this.count; },
                                prev() { if (this.count > 1) this.active = (this.active - 1 + this.count) % this.count; }
                             }"
                             x-init="if (count > 1) setInterval(() => next(), 5500)">
                            @foreach($heroMains as $idx => $hero)
                                <a href="{{ $hero->link_url ?: route('products.index') }}"
                                   x-show="active === {{ $idx }}"
                                   x-transition.opacity.duration.300ms
                                   @if($idx > 0) x-cloak @endif
                                   class="block w-full h-full relative">
                                    <img src="{{ $hero->image_url }}"
                                         alt="{{ $hero->title ?: 'İstanbul Çiçek Evi' }}"
                                         @if($idx === 0) fetchpriority="high" decoding="async" @else loading="lazy" decoding="async" @endif
                                         class="w-full h-full object-cover object-center group-hover:scale-[1.02] transition-transform duration-500">

                                    @if(!$hero->hide_text_overlay && ($hero->title || $hero->subtitle || $hero->badge_text || $hero->button_text))
                                        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/80 via-slate-950/35 to-transparent flex items-end sm:items-center p-5 sm:p-8 lg:p-10">
                                            <div class="max-w-md space-y-2 sm:space-y-3 text-white">
                                                @if($rozet = \App\Support\Katalog::notr($hero->badge_text))
                                                    <span class="inline-flex items-center gap-1.5 bg-[#BDFCE4] text-emerald-950 text-[10px] sm:text-xs font-black px-3 py-1 rounded-full uppercase tracking-wider shadow-xs">
                                                        {{ $rozet }}
                                                    </span>
                                                @endif
                                                @if($baslik = \App\Support\Katalog::notr($hero->title, 'Taze Çiçek ve Buket Koleksiyonu'))
                                                    <h1 class="text-xl sm:text-3xl lg:text-4xl font-black leading-tight drop-shadow-sm">
                                                        {{ $baslik }}
                                                    </h1>
                                                @endif
                                                @if($hero->subtitle)
                                                    <p class="text-xs sm:text-sm text-gray-100/95 font-medium leading-relaxed line-clamp-2">
                                                        {{ \App\Support\Katalog::cumleler($hero->subtitle, 'Atölyemizde özenle hazırlanan taze buketler, orkideler ve aranjmanlar.') }}
                                                    </p>
                                                @endif
                                                @if($hero->button_text)
                                                    <span class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-black px-4 sm:px-5 py-2 sm:py-2.5 rounded-full shadow-md transition-colors">
                                                        <span>{{ $hero->button_text }}</span>
                                                        <i class="fas fa-arrow-right text-[10px]"></i>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </a>
                            @endforeach

                            @if($heroMains->count() > 1)
                                <button type="button" @click.prevent="prev()" aria-label="Önceki Banner"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-gray-900 shadow-md flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 cursor-pointer">
                                    <i class="fas fa-chevron-left text-xs"></i>
                                </button>
                                <button type="button" @click.prevent="next()" aria-label="Sonraki Banner"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-gray-900 shadow-md flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10 cursor-pointer">
                                    <i class="fas fa-chevron-right text-xs"></i>
                                </button>
                                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-1.5 z-10">
                                    @foreach($heroMains as $idx => $hero)
                                        <button type="button" @click.prevent="active = {{ $idx }}"
                                                :class="active === {{ $idx }} ? 'w-6 bg-white' : 'w-2 bg-white/50'"
                                                class="h-2 rounded-full transition-all cursor-pointer" aria-label="Slide {{ $idx + 1 }}"></button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Sağ 2'li Yatay Bento Bannerlar (4 sütun) -->
                    <div class="lg:col-span-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3 sm:gap-3.5">
                        @foreach([$heroTopRight, $heroBottomRight] as $sideIndex => $sideBanner)
                            @if($sideBanner)
                                <a href="{{ $sideBanner->link_url ?: route('products.index') }}"
                                   class="group relative rounded-2xl overflow-hidden shadow-sm border border-gray-100 h-[165px] sm:h-[190px] lg:h-[221px] block">
                                    <img src="{{ $sideBanner->image_url }}"
                                         alt="{{ $sideBanner->title ?: (\App\Support\Katalog::satisAcik() ? 'Kampanya' : 'İstanbul Çiçek Evi') }}"
                                         loading="lazy"
                                         decoding="async"
                                         class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                    @if(!$sideBanner->hide_text_overlay && ($sideBanner->title || $sideBanner->subtitle || $sideBanner->badge_text))
                                        <div class="absolute inset-0 bg-gradient-to-l {{ $sideIndex === 0 ? 'from-sky-950/75 via-sky-900/25' : 'from-rose-950/80 via-rose-950/30' }} to-transparent flex items-center justify-end p-5 text-right">
                                            <div class="max-w-[65%] space-y-1 text-white">
                                                @if($rozet = \App\Support\Katalog::notr($sideBanner->badge_text))
                                                    <span class="inline-block bg-amber-400 text-slate-950 text-[10px] font-black px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                                                        {{ $rozet }}
                                                    </span>
                                                @endif
                                                @if($sideBanner->title)
                                                    <h2 class="text-base sm:text-lg lg:text-xl font-black leading-tight drop-shadow-xs">
                                                        {{ $sideBanner->title }}
                                                    </h2>
                                                @endif
                                                @if($altBaslik = \App\Support\Katalog::notr($sideBanner->subtitle))
                                                    <p class="text-[11px] sm:text-xs text-white/90 font-semibold line-clamp-2">
                                                        {{ $altBaslik }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </a>
                            @endif
                        @endforeach
                    </div>

                </div>
            </div>
        </section>
    @endif

    <!-- 2. ÜÇLÜ EŞİT KATEGORİ PROMO BANNER ŞERİDİ -->
    @if(($settings['home_show_triple'] ?? '1') == '1' && $triplePromos->isNotEmpty())
        <section class="bg-white pb-5 sm:pb-6">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-3.5">
                    @foreach($triplePromos as $tBanner)
                        <a href="{{ $tBanner->link_url ?: route('categories.index') }}"
                           class="group relative rounded-2xl overflow-hidden shadow-xs hover:shadow-md border border-gray-100 h-[128px] sm:h-[145px] lg:h-[157px] block transition-all">
                            <img src="{{ $tBanner->image_url }}"
                                 alt="{{ $tBanner->title }}"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                            @if(!$tBanner->hide_text_overlay && ($tBanner->title || $tBanner->subtitle))
                                <div class="absolute inset-0 bg-gradient-to-l from-black/75 via-black/25 to-transparent flex items-center justify-end px-5 sm:px-6 text-right">
                                    <div class="text-white max-w-[60%]">
                                        @if($rozet = \App\Support\Katalog::notr($tBanner->badge_text))
                                            <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-rose-200 mb-0.5">{{ $rozet }}</span>
                                        @endif
                                        @if($tBanner->title)
                                            <h3 class="text-lg sm:text-xl font-black tracking-tight drop-shadow-xs">{{ $tBanner->title }}</h3>
                                        @endif
                                        @if($altBaslik = \App\Support\Katalog::notr($tBanner->subtitle))
                                            <p class="text-[11px] text-white/85 font-medium line-clamp-1 mt-0.5">{{ $altBaslik }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 3. YUVARLAK HIZLI KATEGORİ / KONSEPT KARUSELİ -->
    @if(($settings['home_show_circles'] ?? '1') == '1' && $quickCircles->isNotEmpty())
        <section class="bg-white py-4 sm:py-6 border-b border-gray-100" x-data>
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 relative">
                <button type="button"
                        @click="$refs.circleTrack.scrollBy({ left: -320, behavior: 'smooth' })"
                        aria-label="Sola Kaydır"
                        class="hidden lg:flex absolute left-2 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white border border-gray-200 shadow-md items-center justify-center text-gray-700 hover:text-rose-600 cursor-pointer">
                    <i class="fas fa-chevron-left text-xs"></i>
                </button>

                <div x-ref="circleTrack"
                     class="flex items-start gap-4 sm:gap-6 lg:justify-between overflow-x-auto no-scrollbar py-1 px-1 scroll-smooth">
                    @foreach($quickCircles as $cBanner)
                        <a href="{{ $cBanner->link_url ?: route('categories.index') }}"
                           class="group flex flex-col items-center text-center flex-shrink-0 w-[84px] sm:w-[100px]">
                            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full p-2 flex items-center justify-center overflow-hidden shadow-2xs border border-gray-100 group-hover:scale-105 group-hover:shadow-md transition-all duration-200"
                                 style="background-color: {{ $cBanner->bg_color ?: '#FCE7F3' }};">
                                <img src="{{ $cBanner->image_url }}"
                                     alt="{{ $cBanner->title }}"
                                     loading="lazy"
                                     decoding="async"
                                     class="w-full h-full object-contain rounded-full">
                            </div>
                            <span class="mt-2 text-[11px] sm:text-xs font-bold text-gray-800 group-hover:text-rose-600 leading-tight line-clamp-2 transition-colors">
                                {{ $cBanner->title }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <button type="button"
                        @click="$refs.circleTrack.scrollBy({ left: 320, behavior: 'smooth' })"
                        aria-label="Sağa Kaydır"
                        class="hidden lg:flex absolute right-2 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white border border-gray-200 shadow-md items-center justify-center text-gray-700 hover:text-rose-600 cursor-pointer">
                    <i class="fas fa-chevron-right text-xs"></i>
                </button>
            </div>
        </section>
    @endif

    <!-- 4. ÖNE ÇIKAN ÇİÇEKLER (5 SÜTUNLU E-TİCARET VİTRİN GRİDİ) -->
    @if(($settings['home_show_featured'] ?? '1') == '1')
        <section id="urunler" class="bg-white py-8 sm:py-12">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
                <div class="text-center mb-6 sm:mb-8">
                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                        {{ $settings['home_featured_title'] ?? 'Öne Çıkan Çiçekler' }}
                    </h2>
                    @if(!empty($settings['home_featured_subtitle']))
                        <p class="text-xs sm:text-sm text-gray-500 mt-1.5">{{ $settings['home_featured_subtitle'] }}</p>
                    @endif
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4">
                    @forelse($featuredProducts as $idx => $product)
                        <x-product-card-grid :product="$product" :index="$idx" />
                    @empty
                        <div class="col-span-full text-center text-gray-500 py-10">
                            Henüz ürün eklenmemiş.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    @endif

    <!-- 5. KATEGORİ ÜRÜN KARUSELLERİ (YATAY 5'Lİ ŞERİTLER) -->
    @if(($settings['home_show_carousels'] ?? '1') == '1' && isset($carouselSections) && $carouselSections->isNotEmpty())
        <div class="bg-white space-y-8 sm:space-y-10 pb-10 sm:pb-12">
            @foreach($carouselSections as $section)
                <section x-data class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 relative">
                    <div class="flex items-center justify-between gap-3 mb-4 sm:mb-5">
                        <h2 class="text-xl sm:text-2xl font-black text-gray-900 tracking-tight">
                            {{ $section['title'] }}
                        </h2>
                        <a href="{{ route('category.show', $section['category']->slug) }}"
                           class="text-xs sm:text-sm font-bold text-gray-900 underline underline-offset-4 hover:text-rose-600 transition-colors whitespace-nowrap">
                            Tümünü Gör
                        </a>
                    </div>

                    <div class="relative group/carousel">
                        <button type="button"
                                @click="$refs.track.scrollBy({ left: -520, behavior: 'smooth' })"
                                aria-label="Önceki Ürünler"
                                class="hidden md:flex absolute -left-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white hover:bg-rose-50 text-gray-800 hover:text-rose-600 border border-gray-200 shadow-lg items-center justify-center opacity-0 group-hover/carousel:opacity-100 transition-opacity cursor-pointer">
                            <i class="fas fa-chevron-left text-xs"></i>
                        </button>

                        <div x-ref="track"
                             class="flex gap-3 sm:gap-4 overflow-x-auto no-scrollbar scroll-smooth pb-2 snap-x">
                            @foreach($section['products'] as $pIdx => $cProd)
                                <div class="flex-shrink-0 w-[47%] sm:w-[31.5%] lg:w-[23.8%] xl:w-[19%] snap-start">
                                    <x-product-card-grid :product="$cProd" :index="$pIdx" />
                                </div>
                            @endforeach
                        </div>

                        <button type="button"
                                @click="$refs.track.scrollBy({ left: 520, behavior: 'smooth' })"
                                aria-label="Sonraki Ürünler"
                                class="hidden md:flex absolute -right-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white hover:bg-rose-50 text-gray-800 hover:text-rose-600 border border-gray-200 shadow-lg items-center justify-center transition-all cursor-pointer">
                            <i class="fas fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </section>
            @endforeach
        </div>
    @endif

    <!-- 6. GENİŞ KAMPANYA BANNERI (Admin panelinden istenirse açılabilir) -->
    @satisacik
    @if(($settings['home_show_wide_banner'] ?? '0') == '1' && $wideBanner)
        <section class="bg-white pb-10 sm:pb-12">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
                <a href="{{ $wideBanner->link_url ?: route('products.index') }}"
                   class="group relative rounded-2xl sm:rounded-3xl overflow-hidden shadow-sm border border-gray-200/80 h-[200px] sm:h-[260px] lg:h-[300px] block">
                    <img src="{{ $wideBanner->image_url }}"
                         alt="{{ $wideBanner->title }}"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover object-center group-hover:scale-[1.02] transition-transform duration-500">
                    @if(!$wideBanner->hide_text_overlay && ($wideBanner->title || $wideBanner->subtitle || $wideBanner->button_text))
                        <div class="absolute inset-0 bg-gradient-to-r from-[#FFF7F5]/95 via-[#FFF7F5]/80 to-transparent flex items-center p-6 sm:p-10 lg:p-14">
                            <div class="max-w-lg space-y-2.5 sm:space-y-3">
                                @if($rozet = \App\Support\Katalog::notr($wideBanner->badge_text))
                                    <span class="inline-block bg-rose-100 text-rose-700 text-[10px] sm:text-xs font-black px-3 py-1 rounded-full uppercase tracking-wider">
                                        {{ $rozet }}
                                    </span>
                                @endif
                                @if($wideBanner->title)
                                    <h2 class="text-xl sm:text-3xl font-black text-gray-900 leading-tight">
                                        {{ $wideBanner->title }}
                                    </h2>
                                @endif
                                @if($wideBanner->subtitle)
                                    <p class="text-xs sm:text-sm text-gray-700 font-medium leading-relaxed line-clamp-2">
                                        {{ $wideBanner->subtitle }}
                                    </p>
                                @endif
                                @if($wideBanner->button_text)
                                    <span class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-black px-5 py-2.5 rounded-full shadow-sm transition-colors">
                                        <span>{{ $wideBanner->button_text }}</span>
                                        <i class="fas fa-arrow-right text-xs"></i>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                </a>
            </div>
        </section>
    @endif
    @endsatisacik

    <!-- 7. TESLİMAT REHBERİ & AVANTAJLAR -->
    @if(($settings['home_show_seo_guide'] ?? '1') == '1')
        @satisacik
        <section class="bg-gray-50 py-12 sm:py-16 border-t border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-sm border border-gray-200/80">
                    <div class="max-w-3xl mb-6">
                        <span class="text-xs font-extrabold text-rose-600 uppercase tracking-widest block mb-1.5">İstanbul Çiçek Siparişi &amp; Teslimat Rehberi</span>
                        <h2 class="text-xl sm:text-3xl font-black text-gray-900 leading-tight">
                            Aynı Gün Çiçek Siparişi: Gün İçinde Sipariş Verin, Bugün Teslim Edelim
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 text-xs sm:text-sm text-gray-700 leading-relaxed">
                        <div class="space-y-3">
                            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                                <i class="fas fa-check-circle text-rose-600"></i> Neden İstanbul Çiçek Evi?
                            </h3>
                            <p>
                                Çiçeklerimiz mezattan her sabah taze seçilir, usta çiçek tasarımcılarımız tarafından özenle bağlanır ve soğuk korumalı araçlarımızla alıcısına tam vaktinde ulaştırılır. İster tek gül 200 TL esaslı kırmızı gül buketi, ister çift dallı orkide gönderin; ilk günkü tazeliği korunur.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                                <i class="fas fa-heart text-pink-600"></i> Zaman Dilimli Teslimat &amp; Gizli Gönderim
                            </h3>
                            <p>
                                İstanbul genelindeki 39 ilçede gün içi 4 farklı teslimat penceresi ve PayTR 256-Bit SSL / Kapıda Ödeme seçenekleriyle güvenle sipariş verebilir; isterseniz gizli gönderim tercihini işaretleyebilirsiniz.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 mt-8 pt-6 border-t border-gray-100">
                        <div class="p-4 bg-rose-50/50 rounded-2xl border border-rose-100">
                            <h4 class="font-bold text-rose-900 text-sm mb-1.5 flex items-center gap-2">
                                <i class="fas fa-clock text-rose-600"></i> Zaman Dilimli Teslimat
                            </h4>
                            <p class="text-xs text-gray-600 leading-relaxed">39 ilçeye seçtiğiniz saat aralığında hızlı kurye teslimatı.</p>
                        </div>
                        <div class="p-4 bg-emerald-50/50 rounded-2xl border border-emerald-100">
                            <h4 class="font-bold text-emerald-900 text-sm mb-1.5 flex items-center gap-2">
                                <i class="fas fa-leaf text-emerald-600"></i> %100 Taze Mezat Çiçeği
                            </h4>
                            <p class="text-xs text-gray-600 leading-relaxed">7-10 gün vazoda tazelik ve ücretsiz çiçek besini paketi.</p>
                        </div>
                        <div class="p-4 bg-purple-50/50 rounded-2xl border border-purple-100">
                            <h4 class="font-bold text-purple-900 text-sm mb-1.5 flex items-center gap-2">
                                <i class="fas fa-envelope text-purple-600"></i> Ücretsiz Not Kartı &amp; Flora AI
                            </h4>
                            <p class="text-xs text-gray-600 leading-relaxed">Mühürlü zarfta özel kart mesajınız ve yapay zeka not desteği.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @else
        <section class="bg-gray-50 py-12 sm:py-16 border-t border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-sm border border-gray-200/80">
                    <div class="max-w-3xl mb-6">
                        <span class="text-xs font-extrabold text-rose-600 uppercase tracking-widest block mb-1.5">İstanbul Çiçek Evi Atölyesi</span>
                        <h2 class="text-xl sm:text-3xl font-black text-gray-900 leading-tight">
                            Özenle Hazırlanan Taze Çiçek Koleksiyonumuz
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 text-xs sm:text-sm text-gray-700 leading-relaxed">
                        <div class="space-y-3">
                            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                                <i class="fas fa-spa text-rose-600"></i> Atölyemiz ve Çiçek Seçkimiz
                            </h3>
                            <p>
                                Kırmızı gül buketlerinden çift dallı orkidelere, mevsim çiçeklerinden kutu aranjmanlara kadar tüm tasarımlarımız atölyemizde çiçek tasarımcılarımız tarafından hazırlanır.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                                <i class="fas fa-info-circle text-pink-600"></i> Ürünler Hakkında Bilgi
                            </h3>
                            <p>
                                Kataloğumuzda yer alan buketler, saksı bitkileri ve özel tasarım aranjmanlar hakkında detaylı bilgi almak için iletişim kanallarımızdan bize ulaşabilirsiniz.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endsatisacik
    @endif

    <!-- 8. SIKÇA SORULAN SORULAR (SSS) -->
    @if(($settings['home_show_faqs'] ?? '1') == '1' && isset($faqs) && $faqs->count() > 0)
        <div class="bg-gray-50 py-12 sm:py-14 border-t border-gray-200">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-8">
                    <span class="text-xs font-extrabold text-rose-600 uppercase tracking-widest block mb-1">Merak Edilenler</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900">Sıkça Sorulan Sorular</h2>
                </div>

                <div class="space-y-3">
                    @foreach($faqs as $faq)
                        <details class="group bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs [&_summary::-webkit-details-marker]:hidden" {{ $loop->first ? 'open' : '' }}>
                            <summary class="flex justify-between items-center font-bold text-sm sm:text-base text-gray-900 cursor-pointer list-none">
                                <span>{{ $faq->question }}</span>
                                <span class="transition group-open:rotate-180 text-rose-600">
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </span>
                            </summary>
                            <div class="text-xs sm:text-sm text-gray-600 mt-3 leading-relaxed border-t pt-3">
                                {!! nl2br(e($faq->answer)) !!}
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>

        @php
            $faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => $faqs->map(fn ($faqItem) => [
                    '@type' => 'Question',
                    'name' => $faqItem->question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($faqItem->answer)],
                ])->values()->all(),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_PRETTY_PRINT) !!}</script>
    @endif

    <!-- 9. SAĞ ALT YÜZEN "TAZE İNDİRİM / GÜNÜN FIRSATI" MİNİ WIDGET (istanbulcicekleri.com stili) -->
    @satisacik
    @if(($settings['flash_deal_active'] ?? '1') == '1' && isset($topDealProducts) && $topDealProducts->count() > 0)
        @php
            $dealSlides = $topDealProducts->map(fn ($p) => [
                'name' => $p->name,
                'price' => number_format($p->effective_price, 0, ',', '.') . ' TL',
                'old_price' => ($p->campaign_price && $p->campaign_price < $p->price) ? number_format($p->price, 0, ',', '.') . ' TL' : null,
                'image' => $p->card_image_url,
                'url' => route('product.show', $p->slug),
            ])->values()->all();
        @endphp
        <div x-data="{
                open: true,
                idx: 0,
                slides: {{ json_encode($dealSlides, JSON_UNESCAPED_UNICODE) }},
                countdown: '03:45:12',
                init() {
                    let secs = 13512;
                    setInterval(() => {
                        if (secs > 0) secs--; else secs = 13512;
                        const h = String(Math.floor(secs / 3600)).padStart(2, '0');
                        const m = String(Math.floor((secs % 3600) / 60)).padStart(2, '0');
                        const s = String(secs % 60).padStart(2, '0');
                        this.countdown = h + ':' + m + ':' + s;
                    }, 1000);
                    if (this.slides.length > 1) {
                        setInterval(() => { this.idx = (this.idx + 1) % this.slides.length; }, 4500);
                    }
                }
             }"
             x-show="open"
             x-transition
             x-cloak
             class="hidden sm:block fixed bottom-5 right-20 z-40 w-[320px] rounded-2xl shadow-2xl border border-rose-200 bg-gradient-to-br from-[#FFF0F3] to-[#FFE4E8] p-3.5 text-gray-900">
            <div class="flex items-center justify-between mb-2">
                <div class="flex items-center gap-1.5">
                    <span class="text-xs font-black text-rose-700">{{ $settings['flash_deal_badge'] ?? '⚡ Taze İndirim!' }}</span>
                    <span class="text-[10px] font-mono font-black bg-white/90 text-rose-700 px-1.5 py-0.5 rounded border border-rose-200" x-text="countdown"></span>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="text-[10px] font-bold text-gray-500"><span x-text="idx + 1"></span>/<span x-text="slides.length"></span></span>
                    <button type="button" @click="open = false" class="text-[10px] font-bold text-gray-500 hover:text-gray-900 bg-white/80 px-2 py-0.5 rounded-md cursor-pointer">
                        Kapat
                    </button>
                </div>
            </div>

            <template x-if="slides[idx]">
                <a :href="slides[idx].url" class="flex items-center gap-3 bg-white rounded-xl p-2.5 border border-rose-100 hover:border-rose-300 transition-colors">
                    <img :src="slides[idx].image" :alt="slides[idx].name" class="w-16 h-16 object-contain rounded-lg flex-shrink-0 bg-white">
                    <div class="min-w-0 flex-1">
                        <div class="text-xs font-bold text-gray-900 line-clamp-2 leading-snug" x-text="slides[idx].name"></div>
                        <div class="flex items-baseline gap-1.5 mt-1">
                            <span class="text-sm font-black text-rose-600" x-text="slides[idx].price"></span>
                            <template x-if="slides[idx].old_price">
                                <span class="text-[10px] text-gray-400 line-through" x-text="slides[idx].old_price"></span>
                            </template>
                        </div>
                    </div>
                </a>
            </template>

            <div class="flex items-center justify-between gap-2 mt-2.5">
                <div class="flex items-center gap-1">
                    <button type="button" @click="idx = (idx - 1 + slides.length) % slides.length" class="w-7 h-7 rounded-full bg-white text-gray-700 hover:text-rose-600 shadow-2xs flex items-center justify-center text-[10px] cursor-pointer">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button type="button" @click="idx = (idx + 1) % slides.length" class="w-7 h-7 rounded-full bg-white text-gray-700 hover:text-rose-600 shadow-2xs flex items-center justify-center text-[10px] cursor-pointer">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
                <a :href="slides[idx]?.url || '/urunler'" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-black px-3.5 py-1.5 rounded-xl shadow-xs transition-colors">
                    <span>Hemen İncele</span>
                    <i class="fas fa-arrow-right text-[10px]"></i>
                </a>
            </div>
        </div>
    @endif
    @endsatisacik
</x-frontend-layout>

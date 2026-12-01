<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-black text-2xl text-gray-800 leading-tight flex items-center gap-2">
                    <i class="fas fa-store text-rose-600"></i> Ana Sayfa Vitrin &amp; Karusel Yönetimi
                </h2>
                <p class="text-xs text-gray-500 mt-1">Üst duyuru barını, ana sayfa bölümlerini, 5'li vitrin ürünlerini ve kategori karusellerini yönetin.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.banners.index') }}" class="bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl flex items-center gap-1.5">
                    <i class="fas fa-images"></i> Banner Görsellerini Yönet
                </a>
                <a href="{{ route('home') }}" target="_blank" class="bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-xs px-4 py-2.5 rounded-xl flex items-center gap-1.5">
                    <i class="fas fa-external-link-alt"></i> Mağazayı Gör
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 text-emerald-800 rounded-r-2xl shadow-sm text-sm font-bold flex items-center gap-2">
                    <i class="fas fa-check-circle text-emerald-600 text-lg"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Hızlı Slot Durum Özeti -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach(\App\Models\Banner::PLACEMENTS as $pKey => $pMeta)
                    <a href="{{ route('admin.banners.index', ['placement' => $pKey]) }}"
                       class="bg-white rounded-2xl border border-gray-200/80 p-3.5 hover:border-rose-400 transition-colors shadow-2xs">
                        <div class="text-[11px] font-bold text-gray-500 truncate">{{ $pMeta['short'] }}</div>
                        <div class="text-xl font-black text-gray-900 mt-0.5">{{ $bannerCounts[$pKey] ?? 0 }} <span class="text-xs font-semibold text-emerald-600">aktif</span></div>
                    </a>
                @endforeach
            </div>

            <form action="{{ route('admin.homepage.update') }}" method="POST" class="space-y-6">
                @csrf

                <!-- 1. En Üst Duyuru Şeridi -->
                <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm p-6 sm:p-8 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-4">
                        <div>
                            <h3 class="text-base font-black text-gray-900">1. En Üst Duyuru Şeridi (Top Bar)</h3>
                            <p class="text-xs text-gray-400 mt-0.5">Menünün en üstünde yer alan ince kampanya/indirim bandı.</p>
                        </div>
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="top_bar_active" value="1"
                                   {{ ($settings['top_bar_active'] ?? '1') == '1' ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                            <span class="ml-2 text-xs font-black text-gray-800">Aktif Göster</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Duyuru Metni</label>
                            <input type="text" name="top_bar_text"
                                   value="{{ $settings['top_bar_text'] ?? '🌸 İstanbul İçi 90 Dakikada VIP Teslimat! Tek Gül 200 TL Bazlı Buketleri Keşfet' }}"
                                   class="w-full rounded-xl border-gray-300 text-xs font-semibold text-gray-900 focus:border-rose-500 focus:ring-rose-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Altı Çizili Link Metni</label>
                            <input type="text" name="top_bar_link_text"
                                   value="{{ $settings['top_bar_link_text'] ?? 'Hemen İncele' }}"
                                   class="w-full rounded-xl border-gray-300 text-xs font-semibold text-gray-900 focus:border-rose-500 focus:ring-rose-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Link Adresi</label>
                            <input type="text" name="top_bar_link"
                                   value="{{ $settings['top_bar_link'] ?? '/urunler' }}"
                                   class="w-full rounded-xl border-gray-300 text-xs font-mono text-gray-900 focus:border-rose-500 focus:ring-rose-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Şerit Arka Plan Rengi</label>
                        <select name="top_bar_bg_color" class="rounded-xl border-gray-300 text-xs font-bold text-gray-900">
                            @php $curTopBg = $settings['top_bar_bg_color'] ?? '#BDFCE4'; @endphp
                            <option value="#BDFCE4" {{ $curTopBg === '#BDFCE4' ? 'selected' : '' }}>Nane Yeşili (#BDFCE4 — istanbulcicekleri.com stili)</option>
                            <option value="#FFE4E6" {{ $curTopBg === '#FFE4E6' ? 'selected' : '' }}>Pastel Gül Pembe (#FFE4E6)</option>
                            <option value="#FEF3C7" {{ $curTopBg === '#FEF3C7' ? 'selected' : '' }}>Sıcak Altın Sarısı (#FEF3C7)</option>
                            <option value="#0F172A" {{ $curTopBg === '#0F172A' ? 'selected' : '' }}>Koyu Gece Laciverti (#0F172A)</option>
                        </select>
                    </div>
                </div>

                <!-- 2. Ana Sayfa Bölüm Görünürlükleri -->
                <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm p-6 sm:p-8 space-y-4">
                    <div class="border-b border-gray-100 pb-3">
                        <h3 class="text-base font-black text-gray-900">2. Ana Sayfa Bölümlerini Aç / Kapat</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Hangi vitrin alanlarının ana sayfada yayınlanacağını seçin.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach([
                            'home_show_hero' => ['1+2 Bento Hero Banner Alanı', '1'],
                            'home_show_triple' => ['3\'lü Kategori Promo Bannerları', '1'],
                            'home_show_circles' => ['Yuvarlak Hızlı Kategori Kısayolları', '1'],
                            'home_show_featured' => ['Öne Çıkan Çiçekler (5\'li Grid)', '1'],
                            'home_show_carousels' => ['Kategori Ürün Karuselleri (Yatay)', '1'],
                            'home_show_wide_banner' => ['Geniş Kampanya / Tasarım Bannerı', '1'],
                            'home_show_seo_guide' => ['Teslimat Rehberi & Avantajlar', '1'],
                            'home_show_faqs' => ['Sıkça Sorulan Sorular (SSS)', '1'],
                            'flash_deal_active' => ['Sağ Alt Yüzen "Günün Fırsatı" Kutusu', '1'],
                        ] as $tKey => [$tLabel, $tDefault])
                            <label class="flex items-center p-3 rounded-2xl border border-gray-200 bg-gray-50/70 hover:bg-rose-50/50 cursor-pointer">
                                <input type="checkbox" name="{{ $tKey }}" value="1"
                                       {{ ($settings[$tKey] ?? $tDefault) == '1' ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                                <span class="ml-2.5 text-xs font-bold text-gray-800">{{ $tLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- 3. Öne Çıkan Çiçekler Vitrin Ayarı -->
                <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm p-6 sm:p-8 space-y-5">
                    <div class="border-b border-gray-100 pb-3">
                        <h3 class="text-base font-black text-gray-900">3. "Öne Çıkan Çiçekler" Bölümü (5 Sütunlu Vitrin)</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Masaüstünde yan yana 5 kart halinde gösterilen ana ürün vitrinini özelleştirin.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Bölüm Başlığı</label>
                            <input type="text" name="home_featured_title"
                                   value="{{ $settings['home_featured_title'] ?? 'Öne Çıkan Çiçekler' }}"
                                   class="w-full rounded-xl border-gray-300 text-xs font-bold text-gray-900">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Alt Açıklama (Opsiyonel)</label>
                            <input type="text" name="home_featured_subtitle"
                                   value="{{ $settings['home_featured_subtitle'] ?? 'İstanbul içi aynı gün teslimat ve tek gül 200 TL esaslı taze tasarımlar' }}"
                                   class="w-full rounded-xl border-gray-300 text-xs font-medium text-gray-900">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Gösterilecek Ürün Adedi</label>
                            <select name="home_featured_limit" class="w-full rounded-xl border-gray-300 text-xs font-bold text-gray-900">
                                @foreach([10, 15, 20, 25, 30] as $lim)
                                    <option value="{{ $lim }}" {{ (int)($settings['home_featured_limit'] ?? 15) === $lim ? 'selected' : '' }}>
                                        {{ $lim }} Ürün ({{ (int)($lim / 5) }} Satır × 5 Sütun)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">Öne Çıkarılacak Ürünleri Seç (Hiçbiri seçilmezse aktif ürünler otomatik listelenir)</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2 max-h-60 overflow-y-auto p-3 rounded-2xl bg-slate-50 border border-slate-200">
                            @foreach($products as $prod)
                                <label class="flex items-center gap-2 p-2 rounded-xl bg-white border border-gray-200 hover:border-rose-300 cursor-pointer">
                                    <input type="checkbox" name="featured_product_ids[]" value="{{ $prod->id }}"
                                           {{ in_array($prod->id, $featuredIds, true) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                                    <span class="text-xs font-semibold text-gray-800 truncate flex-1">{{ $prod->name }}</span>
                                    <span class="text-[11px] font-black text-rose-600 shrink-0">{{ number_format($prod->effective_price, 0, ',', '.') }}₺</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- 4. Kategori Ürün Karuselleri -->
                <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm p-6 sm:p-8 space-y-4">
                    <div class="border-b border-gray-100 pb-3">
                        <h3 class="text-base font-black text-gray-900">4. Kategori Ürün Karuselleri (Yatay Kaydırmalı Şeritler)</h3>
                        <p class="text-xs text-gray-400 mt-0.5">Ana sayfanın alt kısmında hangi kategorilerin yatay 5'li karusel olarak gösterileceğini ve sıralamasını ayarlayın.</p>
                    </div>

                    <div class="space-y-3">
                        @foreach($categories as $idx => $cat)
                            @php
                                $row = $carouselById->get($cat->id, [
                                    'enabled' => $idx < 4,
                                    'title' => $cat->name,
                                    'order' => $idx + 1,
                                    'limit' => 10,
                                ]);
                            @endphp
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                                <div class="sm:col-span-4 flex items-center gap-2.5">
                                    <input type="checkbox" name="carousels[{{ $cat->id }}][enabled]" value="1"
                                           {{ !empty($row['enabled']) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                                    <div>
                                        <div class="text-xs font-black text-gray-900">{{ $cat->name }}</div>
                                        <div class="text-[10px] text-gray-400">/kategori/{{ $cat->slug }}</div>
                                    </div>
                                </div>
                                <div class="sm:col-span-4">
                                    <input type="text" name="carousels[{{ $cat->id }}][title]"
                                           value="{{ $row['title'] ?: $cat->name }}"
                                           placeholder="Özel Bölüm Başlığı"
                                           class="w-full rounded-xl border-gray-300 text-xs font-semibold text-gray-900">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-[10px] font-bold text-gray-500 mb-0.5">Sıra</label>
                                    <input type="number" name="carousels[{{ $cat->id }}][order]" min="1" max="50"
                                           value="{{ $row['order'] ?? ($idx + 1) }}"
                                           class="w-full rounded-xl border-gray-300 text-xs font-bold text-gray-900">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-[10px] font-bold text-gray-500 mb-0.5">Ürün Limiti</label>
                                    <input type="number" name="carousels[{{ $cat->id }}][limit]" min="5" max="20"
                                           value="{{ $row['limit'] ?? 10 }}"
                                           class="w-full rounded-xl border-gray-300 text-xs font-bold text-gray-900">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 5. Yüzen Günün Fırsatı Slider Ürünleri -->
                <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm p-6 sm:p-8 space-y-4">
                    <div class="border-b border-gray-100 pb-3 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-base font-black text-gray-900">5. Sağ Alt Yüzen "Günün Fırsatı" Slider Ürünleri</h3>
                            <p class="text-xs text-gray-400 mt-0.5">Sağ alt köşedeki mini fırsat kutusunda dönecek 4 ürünü seçin.</p>
                        </div>
                        <a href="{{ route('admin.marketing.flashDeal') }}" class="text-xs font-bold text-amber-700 bg-amber-50 px-3 py-1.5 rounded-xl border border-amber-200 hover:bg-amber-100">
                            Sayaç Süresi &amp; Başlığı →
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        @foreach(['top_deal_1' => '1. Fırsat', 'top_deal_2' => '2. Fırsat', 'top_deal_3' => '3. Fırsat', 'top_deal_4' => '4. Fırsat'] as $dKey => $dLabel)
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">{{ $dLabel }}</label>
                                <select name="{{ $dKey }}" class="w-full rounded-xl border-gray-300 text-xs font-semibold text-gray-900">
                                    <option value="">-- Otomatik --</option>
                                    @foreach($products as $prod)
                                        <option value="{{ $prod->id }}" {{ ($settings[$dKey] ?? '') == $prod->id ? 'selected' : '' }}>
                                            {{ $prod->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-black text-sm px-10 py-3.5 rounded-2xl shadow-md transition-colors cursor-pointer">
                        Tüm Vitrin Ayarlarını Kaydet
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>

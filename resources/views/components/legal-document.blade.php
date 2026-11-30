<x-frontend-layout
    :title="$title . ' - ' . ($siteSettings['company_name'] ?? 'İstanbul Çiçek Evi')"
    :description="$metaDescription">
    <div class="bg-gradient-to-b from-rose-50/50 via-white to-gray-50 border-b border-rose-100 py-8 sm:py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-gray-500 mb-3 font-semibold">
                <a href="{{ route('home') }}" class="hover:text-rose-600 transition-colors">Ana Sayfa</a>
                <i class="fas fa-chevron-right text-[9px] text-gray-400"></i>
                <span class="text-rose-700 font-bold">{{ $breadcrumb }}</span>
            </nav>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">{{ $title }}</h1>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1 font-medium">{{ $subtitle }}</p>
                </div>
                <span class="inline-flex items-center gap-1.5 bg-white text-rose-700 border border-rose-200 text-xs font-black px-3 py-1.5 rounded-full shadow-2xs">
                    <i class="fas fa-balance-scale"></i> {{ $badge }}
                </span>
            </div>
        </div>
    </div>

    <div class="bg-gray-50/60 py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white rounded-3xl border border-gray-200/80 p-6 sm:p-10 shadow-xs space-y-6 text-sm text-gray-700 leading-relaxed">
                @if(!empty($siteSettings[$settingKey] ?? ''))
                    <div class="legal-markdown-content space-y-4">
                        {!! \Illuminate\Support\Str::markdown($siteSettings[$settingKey], ['html_input' => 'strip']) !!}
                    </div>
                @else
                    {{ $slot }}
                @endif
            </div>

            <!-- Hızlı Yasal Sayfa Geçişleri -->
            <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 pt-2 text-xs font-bold">
                <a href="{{ route('legal.kvkk') }}" class="px-3.5 py-2 rounded-xl border {{ request()->routeIs('legal.kvkk', 'legal.privacy', 'legal.cookies') ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-gray-700 border-gray-200 hover:border-rose-300' }} transition">
                    KVKK &amp; Gizlilik
                </a>
                <a href="{{ route('legal.distance_sales') }}" class="px-3.5 py-2 rounded-xl border {{ request()->routeIs('legal.distance_sales') ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-gray-700 border-gray-200 hover:border-rose-300' }} transition">
                    Mesafeli Satış Sözleşmesi
                </a>
                <a href="{{ route('legal.pre_information') }}" class="px-3.5 py-2 rounded-xl border {{ request()->routeIs('legal.pre_information') ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-gray-700 border-gray-200 hover:border-rose-300' }} transition">
                    Ön Bilgilendirme Formu
                </a>
                <a href="{{ route('legal.delivery_returns') }}" class="px-3.5 py-2 rounded-xl border {{ request()->routeIs('legal.delivery_returns') ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-gray-700 border-gray-200 hover:border-rose-300' }} transition">
                    Teslimat &amp; İade Şartları
                </a>
            </div>
        </div>
    </div>

    <style>
        .legal-markdown-content h2 { font-size: 1.05rem; font-weight: 800; color: #111827; margin-top: 1.5rem; margin-bottom: 0.5rem; padding-bottom: 0.35rem; border-bottom: 1px solid #f3f4f6; }
        .legal-markdown-content h2:first-child { margin-top: 0; }
        .legal-markdown-content h3 { font-size: 0.95rem; font-weight: 700; color: #881337; margin-top: 1rem; margin-bottom: 0.35rem; }
        .legal-markdown-content ul { list-style: disc; padding-left: 1.25rem; margin: 0.5rem 0; }
        .legal-markdown-content li { margin-bottom: 0.25rem; }
        .legal-markdown-content p { margin: 0.5rem 0; }
    </style>
</x-frontend-layout>

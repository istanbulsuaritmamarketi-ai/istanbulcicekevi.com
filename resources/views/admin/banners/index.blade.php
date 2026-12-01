<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-black text-2xl text-gray-800 leading-tight flex items-center gap-2">
                    <i class="fas fa-images text-rose-600"></i> Banner &amp; Hero Yönetimi
                </h2>
                <p class="text-xs text-gray-500 mt-1">Ana sayfadaki 1+2 Bento Hero, 3'lü Kategori Şeridi, Yuvarlak Kısayollar ve Geniş Kampanya afişlerini yönetin.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.homepage.index') }}" class="bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs px-4 py-2.5 rounded-xl flex items-center gap-1.5">
                    <i class="fas fa-sliders-h text-amber-400"></i> Vitrin Düzeni &amp; Karuseller
                </a>
                <a href="{{ route('admin.banners.create', ['placement' => $selectedPlacement !== 'all' ? $selectedPlacement : 'hero_main']) }}"
                   class="bg-rose-600 hover:bg-rose-700 text-white font-black text-xs px-4 py-2.5 rounded-xl shadow-xs flex items-center gap-1.5">
                    <i class="fas fa-plus"></i> Yeni Banner Ekle
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 text-emerald-800 rounded-r-2xl shadow-sm text-sm font-bold flex items-center gap-2">
                    <i class="fas fa-check-circle text-emerald-600"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Yerleşim Haritası & Filtre Sekmeleri -->
            <div class="bg-white rounded-3xl border border-gray-200/80 shadow-sm p-5">
                <div class="text-xs font-black text-gray-500 uppercase tracking-wider mb-3">Ana Sayfa Slotlarına Göre Filtrele</div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.banners.index') }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all border {{ $selectedPlacement === 'all' ? 'bg-slate-900 text-white border-slate-900' : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-gray-100' }}">
                        Tümü ({{ array_sum($counts) }})
                    </a>
                    @foreach($placements as $key => $meta)
                        <a href="{{ route('admin.banners.index', ['placement' => $key]) }}"
                           class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all border {{ $selectedPlacement === $key ? 'bg-rose-600 text-white border-rose-600' : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-rose-50 hover:text-rose-700' }}">
                            {{ $meta['short'] }} ({{ $counts[$key] ?? 0 }})
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Banner Listesi -->
            <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-gray-200/80">
                <div class="overflow-x-auto">
                    <table class="w-full table-fixed divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="w-24 px-3 py-3 text-left text-[11px] font-black text-gray-500 uppercase">Önizleme</th>
                                <th class="w-36 px-3 py-3 text-left text-[11px] font-black text-gray-500 uppercase">Yerleşim</th>
                                <th class="px-3 py-3 text-left text-[11px] font-black text-gray-500 uppercase">Başlık &amp; Rozet</th>
                                <th class="w-36 px-3 py-3 text-left text-[11px] font-black text-gray-500 uppercase hidden md:table-cell">Link</th>
                                <th class="w-14 px-2 py-3 text-center text-[11px] font-black text-gray-500 uppercase">Sıra</th>
                                <th class="w-20 px-2 py-3 text-center text-[11px] font-black text-gray-500 uppercase">Durum</th>
                                <th class="w-28 px-3 py-3 text-right text-[11px] font-black text-gray-500 uppercase">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($banners as $banner)
                                <tr class="hover:bg-gray-50/70 transition-colors">
                                    <td class="px-3 py-3">
                                        @if($banner->placement === 'quick_circle')
                                            <div class="w-12 h-12 rounded-full p-1 flex items-center justify-center border border-gray-200 shadow-2xs"
                                                 style="background-color: {{ $banner->bg_color ?: '#FCE7F3' }};">
                                                <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-full h-full object-contain rounded-full">
                                            </div>
                                        @else
                                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="h-12 w-20 object-cover rounded-lg border border-gray-200 shadow-2xs">
                                        @endif
                                    </td>
                                    <td class="px-3 py-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[10px] font-extrabold bg-slate-100 text-slate-800 truncate max-w-full">
                                            {{ $banner->placement_label }}
                                        </span>
                                        @if($banner->hide_text_overlay)
                                            <span class="block text-[10px] text-gray-400 mt-0.5">Tam görsel</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3">
                                        <div class="font-bold text-xs text-gray-900 truncate">{{ $banner->title ?: '—' }}</div>
                                        @if($banner->subtitle)
                                            <div class="text-[11px] text-gray-500 truncate">{{ $banner->subtitle }}</div>
                                        @endif
                                        <div class="flex flex-wrap gap-1 mt-1">
                                            @if($banner->badge_text)
                                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200 truncate max-w-[140px]">{{ $banner->badge_text }}</span>
                                            @endif
                                            @if($banner->button_text)
                                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">{{ $banner->button_text }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-[11px] font-mono text-gray-500 truncate hidden md:table-cell">
                                        {{ $banner->link_url ?: '/' }}
                                    </td>
                                    <td class="px-2 py-3 text-center font-bold text-xs text-gray-700">
                                        {{ $banner->order }}
                                    </td>
                                    <td class="px-2 py-3 text-center">
                                        <form action="{{ route('admin.banners.toggle', $banner) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2 py-1 rounded-full text-[11px] font-bold cursor-pointer transition-colors {{ $banner->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                                {{ $banner->is_active ? 'Aktif' : 'Pasif' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-3 py-3 text-right whitespace-nowrap text-[11px] font-bold">
                                        <a href="{{ route('admin.banners.edit', $banner) }}" class="text-blue-600 hover:text-blue-900 mr-2">Düzenle</a>
                                        <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-900 cursor-pointer" onclick="return confirm('Bu bannerı silmek istediğinize emin misiniz?')">Sil</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">
                                        Bu alanda henüz banner bulunmuyor.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

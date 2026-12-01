@php
    $currentPlacement = old('placement', $banner->placement ?? ($defaultPlacement ?? 'hero_main'));
    $bgPresets = [
        '' => 'Varsayılan / Şeffaf',
        '#FCE7F3' => 'Pastel Pembe (#FCE7F3)',
        '#DCFCE7' => 'Pastel Nane Yeşili (#DCFCE7)',
        '#FFEDD5' => 'Pastel Şeftali (#FFEDD5)',
        '#E0F2FE' => 'Pastel Gökyüzü Mavisi (#E0F2FE)',
        '#F3E8FF' => 'Pastel Lavanta (#F3E8FF)',
        '#FEF9C3' => 'Pastel Güneş Sarısı (#FEF9C3)',
        '#FEE2E2' => 'Pastel Kırmızı (#FEE2E2)',
        '#0F172A' => 'Koyu Gece Laciverti (#0F172A)',
    ];
    $currentBg = old('bg_color', $banner->bg_color ?? '');
@endphp

@if($errors->any())
    <div class="mb-6 bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-2xl text-sm text-rose-800">
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="block text-xs font-black text-gray-800 mb-1.5 uppercase tracking-wider">Yerleşim Alanı (Slot) *</label>
        <select name="placement" id="placement-select"
                class="w-full rounded-2xl border-gray-300 text-sm font-bold text-gray-900 focus:border-rose-500 focus:ring-rose-500">
            @foreach($placements as $key => $meta)
                <option value="{{ $key }}" data-hint="{{ $meta['size_hint'] }}" {{ $currentPlacement === $key ? 'selected' : '' }}>
                    {{ $meta['label'] }}
                </option>
            @endforeach
        </select>
        <p id="placement-hint" class="text-[11px] text-rose-600 font-semibold mt-1.5">
            {{ $placements[$currentPlacement]['size_hint'] ?? '' }}
        </p>
    </div>

    <div>
        <label class="block text-xs font-black text-gray-800 mb-1.5 uppercase tracking-wider">Sıra No (Küçük olan önce çıkar)</label>
        <input type="number" name="order" min="0" max="999" value="{{ old('order', $banner->order ?? 1) }}"
               class="w-full rounded-2xl border-gray-300 text-sm font-bold text-gray-900 focus:border-rose-500 focus:ring-rose-500">
    </div>

    <div>
        <label class="block text-xs font-black text-gray-800 mb-1.5 uppercase tracking-wider">Başlık</label>
        <input type="text" name="title" value="{{ old('title', $banner->title ?? '') }}"
               placeholder="Örn: Tek Gül 200 TL İle Özel Buketler"
               class="w-full rounded-2xl border-gray-300 text-sm font-semibold text-gray-900 focus:border-rose-500 focus:ring-rose-500">
    </div>

    <div>
        <label class="block text-xs font-black text-gray-800 mb-1.5 uppercase tracking-wider">Alt Başlık / Açıklama</label>
        <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle ?? '') }}"
               placeholder="Örn: Aynı gün 90 dakikada VIP kurye ile teslimat"
               class="w-full rounded-2xl border-gray-300 text-sm font-medium text-gray-900 focus:border-rose-500 focus:ring-rose-500">
    </div>

    <div>
        <label class="block text-xs font-black text-gray-800 mb-1.5 uppercase tracking-wider">Üst Rozet / Etiket (İsteğe Bağlı)</label>
        <input type="text" name="badge_text" value="{{ old('badge_text', $banner->badge_text ?? '') }}"
               placeholder="Örn: %15 İNDİRİM veya YENİ SEZON"
               class="w-full rounded-2xl border-gray-300 text-sm font-semibold text-gray-900 focus:border-rose-500 focus:ring-rose-500">
    </div>

    <div>
        <label class="block text-xs font-black text-gray-800 mb-1.5 uppercase tracking-wider">Buton Metni (İsteğe Bağlı)</label>
        <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text ?? '') }}"
               placeholder="Örn: Hemen İncele"
               class="w-full rounded-2xl border-gray-300 text-sm font-semibold text-gray-900 focus:border-rose-500 focus:ring-rose-500">
    </div>

    <div>
        <label class="block text-xs font-black text-gray-800 mb-1.5 uppercase tracking-wider">Tıklama Linki (URL)</label>
        <input type="text" name="link_url" value="{{ old('link_url', $banner->link_url ?? '') }}"
               placeholder="Örn: /kategori/gul-buketleri veya /kendi-cicegini-tasarla"
               class="w-full rounded-2xl border-gray-300 text-sm font-mono text-gray-900 focus:border-rose-500 focus:ring-rose-500">
        <div class="flex flex-wrap gap-1.5 mt-2">
            @foreach(['/kategori/gul-buketleri' => 'Gül Buketleri', '/kategori/orkide-ve-saksi-cicekleri' => 'Orkideler', '/kategori/vazoda-ve-kutuda-tasarimlar' => 'Kutuda', '/kategori/mevsim-cicekleri-ve-lilyum' => 'Mevsim', '/kendi-cicegini-tasarla' => 'Kendin Tasarla', '/urunler' => 'Tüm Ürünler'] as $u => $lbl)
                <button type="button" onclick="document.querySelector('[name=link_url]').value='{{ $u }}'"
                        class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-gray-100 hover:bg-rose-100 text-gray-700 hover:text-rose-700 transition-colors cursor-pointer">
                    {{ $lbl }}
                </button>
            @endforeach
        </div>
    </div>

    <div>
        <label class="block text-xs font-black text-gray-800 mb-1.5 uppercase tracking-wider">Zemin / Daire Rengi (Yuvarlak Kısayol veya Vurgu)</label>
        <select name="bg_color" class="w-full rounded-2xl border-gray-300 text-sm font-semibold text-gray-900 focus:border-rose-500 focus:ring-rose-500">
            @foreach($bgPresets as $hex => $label)
                <option value="{{ $hex }}" {{ $currentBg === $hex ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
            @if($currentBg && !array_key_exists($currentBg, $bgPresets))
                <option value="{{ $currentBg }}" selected>Özel ({{ $currentBg }})</option>
            @endif
        </select>
    </div>
</div>

<div class="mt-6 p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-4">
    <div>
        <label class="block text-xs font-black text-gray-800 mb-2 uppercase tracking-wider">
            Banner Görseli {{ isset($banner) ? '(Değiştirmek için seçin)' : '*' }}
        </label>
        @if(isset($banner) && $banner->image_path)
            <div class="mb-3">
                <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="h-32 w-auto max-w-full object-cover rounded-xl border border-gray-200 shadow-xs bg-white p-1">
            </div>
        @endif
        <input type="file" name="image" {{ isset($banner) ? '' : 'required' }} accept="image/*"
               class="block w-full text-xs text-gray-700 border border-gray-300 rounded-2xl cursor-pointer bg-white p-2 file:mr-3 file:py-1.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rose-600 file:text-white hover:file:bg-rose-700">
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center gap-4 pt-2 border-t border-slate-200">
        <label class="inline-flex items-center cursor-pointer">
            <input type="checkbox" name="is_active" value="1"
                   {{ old('is_active', $banner->is_active ?? true) ? 'checked' : '' }}
                   class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
            <span class="ml-2 text-xs font-bold text-gray-800">Aktif (Ana Sayfada Göster)</span>
        </label>

        <label class="inline-flex items-center cursor-pointer">
            <input type="checkbox" name="hide_text_overlay" value="1"
                   {{ old('hide_text_overlay', $banner->hide_text_overlay ?? false) ? 'checked' : '' }}
                   class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
            <span class="ml-2 text-xs font-bold text-gray-700">Hazır Tasarımlı Görsel (Üzerine yazı/buton bindirme)</span>
        </label>
    </div>
</div>

<script>
    document.getElementById('placement-select')?.addEventListener('change', function () {
        const hint = this.options[this.selectedIndex]?.dataset?.hint || '';
        document.getElementById('placement-hint').textContent = hint;
    });
</script>

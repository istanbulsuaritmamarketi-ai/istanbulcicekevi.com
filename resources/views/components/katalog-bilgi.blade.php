{{-- Online satış kapalıyken fiyat ve sepet alanının yerine geçen bilgi kutusu (bkz. config/katalog.php). --}}
@props(['urun' => null])
@php
    $whatsapp = \App\Support\Telefon::wa($siteSettings['whatsapp'] ?? '');
    $telefon = trim((string) ($siteSettings['phone'] ?? ''));
    $mesaj = $urun
        ? "Merhaba, {$urun} hakkında bilgi almak istiyorum."
        : 'Merhaba, ürünleriniz hakkında bilgi almak istiyorum.';
@endphp
<div {{ $attributes->class('rounded-2xl border border-slate-200 bg-slate-50 p-5') }}>
    <p class="text-base font-bold text-slate-900">Online satışımız yakında açılıyor</p>
    <p class="mt-1 text-sm leading-relaxed text-slate-600">Ürünlerimizi şimdilik yalnızca tanıtıyoruz. Merak ettiklerinizi bize sorabilirsiniz.</p>
    <div class="mt-4 flex flex-col gap-2 sm:flex-row">
        @if($whatsapp !== '')
            <a href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode($mesaj) }}" target="_blank" rel="noopener"
               class="bg-rose-700 hover:bg-rose-800 inline-flex min-h-11 flex-1 items-center justify-center rounded-xl px-4 py-2.5 text-sm font-bold text-white transition-colors">
                WhatsApp'tan bilgi al
            </a>
        @endif
        @if($telefon !== '')
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $telefon) }}"
               class="inline-flex min-h-11 flex-1 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-800 transition-colors hover:border-slate-400">
                Bizi arayın
            </a>
        @endif
    </div>
</div>

<x-frontend-layout title="PayTR Güvenli Kart Ödemesi - İstanbul Çiçek Evi">
    <div class="bg-gray-50 py-10 sm:py-14 min-h-[70vh]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Üst Özet Kartı --}}
            <div class="bg-white rounded-3xl border border-gray-200/80 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl border border-emerald-200 shrink-0">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-black text-gray-900">PayTR 256-Bit SSL 3D Secure Güvenli Ödeme</h1>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Sipariş No: <strong class="font-mono text-gray-900">#{{ $order->order_number }}</strong> • Alıcı: {{ $order->recipient_name ?: $order->customer_name }}
                        </p>
                    </div>
                </div>
                <div class="sm:text-right border-t sm:border-t-0 pt-3 sm:pt-0 border-gray-100">
                    <span class="text-[11px] font-bold text-gray-400 uppercase block">Ödenecek Tutar</span>
                    <span class="text-2xl font-black text-rose-600">{{ number_format($order->total_amount, 2, ',', '.') }} TL</span>
                </div>
            </div>

            {{-- PayTR iFrame veya Hata Ekranı --}}
            @if(!empty($paytrError) || empty($token))
                <div class="bg-white rounded-3xl border border-rose-200 p-8 sm:p-10 shadow-sm text-center space-y-5">
                    <div class="w-16 h-16 mx-auto rounded-full bg-rose-50 text-rose-600 flex items-center justify-center text-2xl border border-rose-200">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="space-y-2 max-w-lg mx-auto">
                        <h2 class="text-lg font-black text-gray-900">Ödeme Sayfası Başlatılamadı</h2>
                        <p class="text-xs sm:text-sm text-rose-700 bg-rose-50 border border-rose-200 rounded-2xl p-4 font-medium">
                            {{ $paytrError ?? 'PayTR ödeme oturumu oluşturulamadı.' }}
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                        <a href="{{ route('paytr.iframe', $order->order_number) }}" class="px-6 py-3 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-black inline-flex items-center gap-2 shadow transition">
                            <i class="fas fa-redo"></i> Tekrar Dene
                        </a>
                        <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="px-6 py-3 rounded-2xl border border-gray-300 bg-white hover:bg-gray-50 text-gray-800 text-xs font-bold inline-flex items-center gap-2 transition">
                            <i class="fas fa-search"></i> Sipariş Durumunu Gör
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-3xl border border-gray-200/80 p-3 sm:p-6 shadow-sm min-h-[520px]">
                    <script src="https://www.paytr.com/js/iframeResizer.min.js"></script>
                    <iframe
                        src="https://www.paytr.com/odeme/guvenli/{{ $token }}"
                        id="paytriframe"
                        frameborder="0"
                        scrolling="no"
                        style="width: 100%; min-height: 540px; border: none;"
                    ></iframe>
                    <script>if (typeof iFrameResize === 'function') { iFrameResize({}, '#paytriframe'); }</script>
                </div>
            @endif

            {{-- Alt Güvenlik Rozetleri --}}
            <div class="text-center space-y-2 pt-2">
                <div class="flex flex-wrap items-center justify-center gap-2 text-[10px] font-black tracking-wider">
                    <span class="px-2.5 py-1 rounded bg-white text-[#1A1F71] border border-gray-200 shadow-2xs">VISA</span>
                    <span class="px-2.5 py-1 rounded bg-white text-gray-900 border border-gray-200 shadow-2xs">Mastercard</span>
                    <span class="px-2.5 py-1 rounded bg-white text-[#00A8B5] border border-gray-200 shadow-2xs">TROY</span>
                    <span class="px-2.5 py-1 rounded bg-emerald-50 text-emerald-800 border border-emerald-200">PayTR 3D Secure</span>
                </div>
                <p class="text-xs text-gray-500 flex items-center justify-center gap-1.5">
                    <i class="fas fa-shield-alt text-emerald-600"></i>
                    <span>Kart bilgileriniz sunucularımızda tutulmaz, doğrudan BDDK lisanslı PayTR 256-bit SSL altyapısı ile şifrelenir.</span>
                </p>
            </div>
        </div>
    </div>
</x-frontend-layout>

<x-frontend-layout>
    <x-slot name="title">İletişim &amp; Atölyemiz - İstanbul Çiçek Evi</x-slot>

    <div class="bg-gray-100 py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl font-black text-center text-gray-900 mb-8">Bize Ulaşın 🌸</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-white rounded-3xl shadow-lg overflow-hidden border border-gray-100">
                <!-- İletişim Bilgileri ve Harita -->
                <div class="p-8 bg-rose-50/50">
                    @satisacik
                    <h2 class="text-2xl font-bold text-rose-950 mb-6">İletişim &amp; Sipariş Bilgileri</h2>
                    @else
                    <h2 class="text-2xl font-bold text-rose-950 mb-6">İletişim Bilgileri</h2>
                    @endsatisacik
                    <ul class="space-y-4 mb-6">
                        <li class="flex items-start gap-3">
                            <i class="fas fa-building text-rose-600 mt-1 text-xl"></i>
                            <div>
                                <strong class="block text-gray-800">Firma Ünvanı:</strong>
                                <span class="text-gray-700 font-semibold">{{ $siteSettings['company_name'] ?? ($siteSettings['site_name'] ?? 'İstanbul Çiçek Evi') }}</span>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt text-rose-600 mt-1 text-xl"></i>
                            <div>
                                <strong class="block text-gray-800">Atölye Adresi:</strong>
                                <span class="text-gray-600">{{ $siteSettings['address'] ?? 'Bağdat Caddesi No: 142 Kadıköy / İstanbul' }}</span>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-phone text-rose-600 mt-1 text-xl"></i>
                            <div>
                                @satisacik
                                <strong class="block text-gray-800">Müşteri &amp; Sipariş Hattı:</strong>
                                @else
                                <strong class="block text-gray-800">İletişim Hattı:</strong>
                                @endsatisacik
                                <a href="tel:{{ $siteSettings['phone'] ?? '0212 555 12 34' }}" class="text-rose-600 font-bold hover:underline">{{ $siteSettings['phone'] ?? '0212 555 12 34' }}</a>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fab fa-whatsapp text-emerald-500 mt-1 text-xl"></i>
                            <div>
                                @satisacik
                                <strong class="block text-gray-800">WhatsApp Çiçek Danışmanı:</strong>
                                @php $waNum = $siteSettings['whatsapp'] ?? ($siteSettings['whatsapp_number'] ?? '905013798236'); @endphp
                                <a href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/[^0-9]/', '', $waNum)) }}" class="text-emerald-600 font-bold hover:underline">{{ \App\Support\Telefon::yaz($waNum) }}</a>
                                @else
                                <strong class="block text-gray-800">WhatsApp Bilgi Hattı:</strong>
                                @php $waNum = $siteSettings['whatsapp'] ?? ($siteSettings['whatsapp_number'] ?? '905013798236'); @endphp
                                <a href="https://wa.me/{{ \App\Support\Telefon::wa(preg_replace('/[^0-9]/', '', $waNum)) }}?text=Merhaba,%20%C3%BCr%C3%BCnleriniz%20hakk%C4%B1nda%20bilgi%20almak%20istiyorum." class="text-emerald-600 font-bold hover:underline">{{ \App\Support\Telefon::yaz($waNum) }}</a>
                                @endsatisacik
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-envelope text-rose-600 mt-1 text-xl"></i>
                            <div>
                                <strong class="block text-gray-800">E-Posta:</strong>
                                @php $emailAddr = $siteSettings['email'] ?? ($siteSettings['contact_email'] ?? 'info@istanbulcicekevi.com'); @endphp
                                <!--email_off-->
                                <a href="mailto:{{ $emailAddr }}" class="text-rose-600 hover:underline">{{ $emailAddr }}</a>
                                <!--/email_off-->
                            </div>
                        </li>
                        @if(!empty($siteSettings['tax_office']) || !empty($siteSettings['tax_number']) || !empty($siteSettings['mersis_number']))
                            <li class="pt-3 border-t border-rose-200/70 text-xs text-gray-600 space-y-1">
                                <strong class="block text-gray-800 uppercase tracking-wider text-[11px]">Kurumsal Künye Bilgileri</strong>
                                @if(!empty($siteSettings['tax_office']) || !empty($siteSettings['tax_number']))
                                    <p>Vergi Dairesi / No: <strong>{{ $siteSettings['tax_office'] ?? '-' }} {{ !empty($siteSettings['tax_number']) ? '(' . $siteSettings['tax_number'] . ')' : '' }}</strong></p>
                                @endif
                                @if(!empty($siteSettings['mersis_number']))
                                    <p>MERSİS No: <strong class="font-mono">{{ $siteSettings['mersis_number'] }}</strong></p>
                                @endif
                                @if(!empty($siteSettings['trade_registry_number']))
                                    <p>Ticaret Sicil No: <strong class="font-mono">{{ $siteSettings['trade_registry_number'] }}</strong></p>
                                @endif
                            </li>
                        @endif
                    </ul>

                    @if(!empty($siteSettings['map_url']))
                    <div class="w-full h-64 rounded-2xl overflow-hidden shadow">
                        <iframe src="{{ $siteSettings['map_url'] }}" width="100%" height="100%" class="border-0 w-full h-full" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                    @else
                    <div class="w-full h-64 rounded-2xl overflow-hidden shadow bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-500 text-sm">Harita yüklenemedi</span>
                    </div>
                    @endif
                </div>

                <!-- Form -->
                <div class="p-8">
                    @satisacik
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Özel Sipariş / Mesaj Gönderin</h2>
                    @else
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Mesaj Gönderin</h2>
                    @endsatisacik
                    
                    @if(session('success'))
                        <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-2xl relative mb-4 text-sm font-bold">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-700 text-xs font-bold mb-2">Adınız Soyadınız *</label>
                            <input type="text" name="name" required class="shadow-xs appearance-none border border-gray-300 rounded-xl w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-rose-500 focus:ring-rose-500 text-sm" value="{{ old('name') }}">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 text-xs font-bold mb-2">Telefon *</label>
                                <input type="text" name="phone" required class="shadow-xs appearance-none border border-gray-300 rounded-xl w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-rose-500 focus:ring-rose-500 text-sm" value="{{ old('phone') }}">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-xs font-bold mb-2">E-Posta (İsteğe Bağlı)</label>
                                <input type="email" name="email" class="shadow-xs appearance-none border border-gray-300 rounded-xl w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-rose-500 focus:ring-rose-500 text-sm" value="{{ old('email') }}">
                            </div>
                        </div>
                        <div class="mb-6">
                            @satisacik
                            <label class="block text-gray-700 text-xs font-bold mb-2">Mesajınız / Çiçek Talebiniz *</label>
                            @else
                            <label class="block text-gray-700 text-xs font-bold mb-2">Mesajınız *</label>
                            @endsatisacik
                            <textarea name="message" rows="5" required class="shadow-xs appearance-none border border-gray-300 rounded-xl w-full py-3 px-4 text-gray-700 leading-tight focus:outline-none focus:border-rose-500 focus:ring-rose-500 text-sm">{{ old('message') }}</textarea>
                        </div>
                        <div class="flex items-center justify-end">
                            <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-black py-3 px-8 rounded-xl shadow-lg focus:outline-none w-full md:w-auto transition-all transform active:scale-95 text-sm">
                                <i class="fas fa-paper-plane mr-1.5"></i> Mesajı Gönder
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-frontend-layout>

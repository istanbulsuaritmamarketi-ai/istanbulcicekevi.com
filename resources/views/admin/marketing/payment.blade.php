<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 class="font-black text-xl sm:text-2xl text-gray-900 leading-tight flex items-center gap-2.5">
                    <i class="fas fa-credit-card text-emerald-600"></i> PayTR, Banka Havalesi &amp; Ödeme Ayarları
                </h2>
                <p class="text-xs text-gray-500 mt-1">PayTR 3D Secure iFrame entegrasyonu, API testi, Havale/EFT IBAN ve Kapıda Ödeme yönetimi</p>
            </div>
            <div class="flex items-center gap-2">
                @if(($paytrEnabled ?? false))
                    <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-800 text-xs font-black px-3.5 py-1.5 rounded-full border border-emerald-200 shadow-2xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> PayTR Aktif &amp; Hazır
                    </span>
                @elseif(($paytrConfigured ?? false))
                    <span class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-800 text-xs font-black px-3.5 py-1.5 rounded-full border border-amber-200">
                        <i class="fas fa-key"></i> Anahtarlar Girili (Ödeme Pasif)
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-600 text-xs font-black px-3.5 py-1.5 rounded-full border border-gray-200">
                        <i class="fas fa-pause"></i> PayTR Kurulmadı
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-2xl shadow-xs flex items-center gap-3">
                    <i class="fas fa-check-circle text-emerald-600 text-lg"></i>
                    <p class="text-xs sm:text-sm font-bold text-emerald-900">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-2xl shadow-xs flex items-center gap-3">
                    <i class="fas fa-exclamation-triangle text-red-600 text-lg"></i>
                    <p class="text-xs sm:text-sm font-bold text-red-900">{{ session('error') }}</p>
                </div>
            @endif

            <!-- 1. PAYTR BAŞVURU HAZIRLIK KONTROL LİSTESİ -->
            <div class="bg-gradient-to-r from-emerald-900 via-teal-950 to-slate-900 text-white rounded-3xl p-6 sm:p-8 shadow-md relative overflow-hidden">
                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="max-w-2xl space-y-2">
                        <span class="bg-emerald-500/20 text-emerald-300 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider border border-emerald-400/30">
                            🛡️ PAYTR iFRAME 3D SECURE (PCI-DSS UYUMLU)
                        </span>
                        <h3 class="text-lg sm:text-xl font-black">PayTR Mağaza Onayına %100 Hazır Altyapı</h3>
                        <p class="text-xs text-emerald-100/80 leading-relaxed">
                            Sitenizde PayTR'ın istediği KVKK, Mesafeli Satış Sözleşmesi, Ön Bilgilendirme, İade Şartları, Ödeme Onay Kutucukları, SSL &amp; Kart Logoları aktiftir. Mağaza onayınız geldiğinde aşağıdaki 3 anahtarı girip **"Bağlantıyı Test Et"** butonuna tıklamanız yeterlidir.
                        </p>
                    </div>
                    <div class="shrink-0">
                        <form action="{{ route('admin.marketing.payment.test') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-5 py-3 rounded-2xl bg-white hover:bg-emerald-50 text-emerald-950 font-black text-xs shadow-lg transition flex items-center gap-2 cursor-pointer">
                                <i class="fas fa-bolt text-amber-500"></i>
                                <span>PayTR Bağlantısını Test Et</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- 2. PAYTR BİLDİRİM URL (WEBHOOK / CALLBACK) -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200/80 shadow-xs space-y-4"
                 x-data="{ copiedCallback: false, callbackUrl: '{{ url('/paytr/callback') }}' }">
                <div class="flex items-center gap-3 border-b border-gray-100 pb-4">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-base">
                        <i class="fas fa-link"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-gray-900">PayTR Bildirim URL'si (Callback / Webhook)</h3>
                        <p class="text-xs text-gray-400">PayTR Mağaza Paneli &gt; Ayarlar &gt; Bildirim URL bölümüne yapıştırılacak zorunlu adres</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-2">
                    <input type="text" readonly :value="callbackUrl"
                           class="shadow-2xs border border-gray-300 rounded-2xl flex-1 py-2.5 px-3.5 text-xs font-mono font-bold bg-gray-50 text-gray-900 select-all">
                    <button type="button" @click="navigator.clipboard.writeText(callbackUrl); copiedCallback = true; setTimeout(() => copiedCallback = false, 2500);"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-black text-xs px-5 py-2.5 rounded-2xl shadow-xs transition flex items-center justify-center gap-1.5 shrink-0 cursor-pointer">
                        <i class="fas fa-copy" x-show="!copiedCallback"></i>
                        <i class="fas fa-check" x-show="copiedCallback"></i>
                        <span x-text="copiedCallback ? 'Kopyalandı!' : 'Linki Kopyala'"></span>
                    </button>
                </div>
            </div>

            <!-- 3. PAYTR + HAVALE + KAPIDA ÖDEME AYARLARI FORMU -->
            <form action="{{ route('admin.marketing.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- PayTR Kartı -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200/80 shadow-xs space-y-6">
                    <div class="border-b border-gray-100 pb-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-black text-gray-900 flex items-center gap-2">
                                <i class="fas fa-key text-emerald-600"></i> PayTR Mağaza API Bilgileri
                            </h3>
                            <p class="text-xs text-gray-400 mt-0.5">PayTR Mağaza Paneli &gt; Bilgi sekmesindeki API verilerini girin.</p>
                        </div>
                        <a href="{{ route('admin.legal.index') }}" class="text-xs font-bold text-rose-600 hover:underline">
                            <i class="fas fa-balance-scale mr-1"></i> Sözleşme &amp; KVKK Ayarları &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-200/70">
                        <label class="flex items-center justify-between cursor-pointer p-2">
                            <div>
                                <span class="text-xs font-black text-gray-900 block">PayTR Kredi Kartı Ödemesini Aç</span>
                                <span class="text-[11px] text-gray-500">Ödeme adımında Kredi Kartı (3D Secure) seçeneği görünür</span>
                            </div>
                            <input type="hidden" name="paytr_active" value="0">
                            <input type="checkbox" name="paytr_active" value="1"
                                   class="w-5 h-5 text-emerald-600 rounded-lg border-gray-300 focus:ring-0"
                                   {{ ($settings['paytr_active'] ?? '0') == '1' ? 'checked' : '' }}>
                        </label>

                        <label class="flex items-center justify-between cursor-pointer p-2 sm:border-l sm:border-gray-200 sm:pl-6">
                            <div>
                                <span class="text-xs font-black text-amber-900 block">Test Modu (Canlı Ödeme Öncesi)</span>
                                <span class="text-[11px] text-gray-500">Canlıya geçerken bu işareti kaldırın</span>
                            </div>
                            <input type="hidden" name="paytr_test_mode" value="0">
                            <input type="checkbox" name="paytr_test_mode" value="1"
                                   class="w-5 h-5 text-amber-600 rounded-lg border-gray-300 focus:ring-0"
                                   {{ ($settings['paytr_test_mode'] ?? '1') == '1' ? 'checked' : '' }}>
                        </label>
                    </div>

                    <div class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Mağaza Numarası (Merchant ID) <span class="text-red-500">*</span></label>
                                <input type="text" name="paytr_merchant_id" value="{{ $settings['paytr_merchant_id'] ?? '' }}"
                                       placeholder="Örn: 123456"
                                       class="shadow-2xs border border-gray-300 rounded-2xl w-full py-2.5 px-3.5 text-xs font-mono font-bold">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Maksimum Taksit Sayısı</label>
                                <select name="paytr_max_installment" class="shadow-2xs border border-gray-300 rounded-2xl w-full py-2.5 px-3.5 text-xs font-bold bg-white">
                                    <option value="0" {{ ($settings['paytr_max_installment'] ?? '12') == '0' ? 'selected' : '' }}>Sadece Tek Çekim (Taksitsiz)</option>
                                    <option value="3" {{ ($settings['paytr_max_installment'] ?? '12') == '3' ? 'selected' : '' }}>Maksimum 3 Taksit</option>
                                    <option value="6" {{ ($settings['paytr_max_installment'] ?? '12') == '6' ? 'selected' : '' }}>Maksimum 6 Taksit</option>
                                    <option value="9" {{ ($settings['paytr_max_installment'] ?? '12') == '9' ? 'selected' : '' }}>Maksimum 9 Taksit</option>
                                    <option value="12" {{ ($settings['paytr_max_installment'] ?? '12') == '12' ? 'selected' : '' }}>Maksimum 12 Taksit</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Mağaza Parolası (Merchant Key) <span class="text-red-500">*</span></label>
                                <input type="password" name="paytr_merchant_key" value="{{ $settings['paytr_merchant_key'] ?? '' }}"
                                       placeholder="PayTR Mağaza Parolası"
                                       class="shadow-2xs border border-gray-300 rounded-2xl w-full py-2.5 px-3.5 text-xs font-mono font-bold">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Mağaza Gizli Anahtarı (Merchant Salt) <span class="text-red-500">*</span></label>
                                <input type="password" name="paytr_merchant_salt" value="{{ $settings['paytr_merchant_salt'] ?? '' }}"
                                       placeholder="PayTR Mağaza Gizli Anahtarı"
                                       class="shadow-2xs border border-gray-300 rounded-2xl w-full py-2.5 px-3.5 text-xs font-mono font-bold">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Havale/EFT & Kapıda Ödeme Kartı -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200/80 shadow-xs space-y-5">
                    <div class="border-b border-gray-100 pb-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-black text-gray-900 flex items-center gap-2">
                                <i class="fas fa-university text-rose-600"></i> Banka Havalesi / EFT &amp; Kapıda Ödeme Seçenekleri
                            </h3>
                            <p class="text-xs text-gray-400 mt-0.5">Müşteri Havale seçtiğinde sipariş onay ekranında gösterilecek IBAN ve kapıda ödeme ayarı.</p>
                        </div>
                        <label class="inline-flex items-center gap-2 cursor-pointer bg-gray-50 px-3.5 py-2 rounded-xl border border-gray-200">
                            <input type="hidden" name="cash_on_delivery_enabled" value="0">
                            <input type="checkbox" name="cash_on_delivery_enabled" value="1"
                                   class="w-4 h-4 text-rose-600 rounded border-gray-300"
                                   {{ ($settings['cash_on_delivery_enabled'] ?? '1') == '1' ? 'checked' : '' }}>
                            <span class="text-xs font-black text-gray-800">Kapıda Ödeme Aktif</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Banka Adı</label>
                            <input type="text" name="bank_name" value="{{ $settings['bank_name'] ?? '' }}" placeholder="Örn: Garanti BBVA / Ziraat"
                                   class="shadow-2xs border border-gray-300 rounded-2xl w-full py-2.5 px-3.5 text-xs font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Hesap Sahibi / Ünvan</label>
                            <input type="text" name="bank_account_holder" value="{{ $settings['bank_account_holder'] ?? ($settings['company_name'] ?? 'İstanbul Çiçek Evi') }}"
                                   class="shadow-2xs border border-gray-300 rounded-2xl w-full py-2.5 px-3.5 text-xs font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">IBAN Numarası</label>
                            <input type="text" name="bank_iban" value="{{ $settings['bank_iban'] ?? '' }}" placeholder="TR00 0000 0000 0000 0000 0000 00"
                                   class="shadow-2xs border border-gray-300 rounded-2xl w-full py-2.5 px-3.5 text-xs font-mono font-bold">
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-gray-100">
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs py-3 px-8 rounded-2xl shadow-lg transition transform active:scale-95 flex items-center gap-2 cursor-pointer">
                            <i class="fas fa-save"></i> Tüm Ödeme Ayarlarını Kaydet
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>

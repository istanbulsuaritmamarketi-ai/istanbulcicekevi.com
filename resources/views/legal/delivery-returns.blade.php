@php
    $companyName = $siteSettings['company_name'] ?? ($siteSettings['site_name'] ?? 'İstanbul Çiçek Evi');
    $phone = $siteSettings['phone'] ?? '0212 555 12 34';
    $workingHours = $siteSettings['working_hours'] ?? 'Hergün 08:30 – 22:00';
@endphp
<x-legal-document
    title="Teslimat ve İade Şartları"
    breadcrumb="Teslimat & İade"
    subtitle="İstanbul 39 İlçe Aynı Gün Teslimat, İptal ve Taze Çiçek Değişim Koşulları"
    badge="Operasyon & Garanti"
    metaDescription="İstanbul içi aynı gün çiçek teslimatı saatleri, iptal şartları ve PayTR kredi kartı iade süreçleri."
    settingKey="legal_delivery_returns_content">
    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">1. TESLİMAT SAATLERİ VE İSTANBUL 39 İLÇE DAĞITIMI</h2>
        <p>
            {{ $companyName }} olarak haftanın her günü <strong>{{ $workingHours }}</strong> saatleri arasında İstanbul genelinde aynı gün VIP kurye teslimatı yapmaktayız.
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-3">
            <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-200 text-xs">
                <span class="font-black text-gray-900 block">Sabah Kuşağı</span>
                <span class="text-gray-500 font-medium">09:00 – 12:00</span>
            </div>
            <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-200 text-xs">
                <span class="font-black text-gray-900 block">Öğle / İkindi Kuşağı</span>
                <span class="text-gray-500 font-medium">12:00 – 15:00 / 15:00 – 18:00</span>
            </div>
            <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-200 text-xs">
                <span class="font-black text-gray-900 block">Akşam Kuşağı</span>
                <span class="text-gray-500 font-medium">18:00 – 21:00</span>
            </div>
        </div>
    </section>

    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">2. ALICININ ADRESTE BULUNAMAMASI</h2>
        <p class="text-gray-600">
            Alıcının adreste bulunamaması durumunda, alıcı telefonla aranarak teyit alınır. Alıcının onayıyla çiçek kapı komşusuna, bina güvenliğine veya iş yeri resepsiyonuna imza karşılığı teslim edilir ve teslimat bilgisi derhal sipariş verene iletilir.
        </p>
    </section>

    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">3. İPTAL VE ÜCRET İADESİ ŞARTLARI</h2>
        <p class="text-gray-600">
            Siparişinizi, teslimat saatinden <strong>en az 2 saat önce</strong> telefon/WhatsApp destek hattımızdan (<strong>{{ $phone }}</strong>) ücretsiz iptal edebilirsiniz. Onaylanan iptal ve ücret iadeleri, kredi kartı ödemelerinde PayTR üzerinden <strong>1-3 iş günü</strong> içerisinde kart hesabınıza iade edilir (banka süreçlerine göre yansıması birkaç iş günü sürebilir). Çiçek hazırlanıp kuryeye verildikten sonra iptal yapılamamaktadır.
        </p>
    </section>

    <section class="p-4 sm:p-5 rounded-2xl bg-rose-50/80 border border-rose-200">
        <h2 class="text-base font-black text-rose-900 mb-2">4. %100 TAZELİK VE HASAR DEĞİŞİM GARANTİSİ</h2>
        <p class="text-xs sm:text-sm text-rose-950/90 leading-relaxed">
            {{ $companyName }} güvencesiyle; teslim edilen çiçeğin tazeliğinden memnun kalmazsanız veya taşıma esnasında bir hasar meydana gelmişse, teslimattan sonraki <strong>2 saat içinde</strong> bizimle iletişime geçmeniz halinde derhal aynı gün yenisi hazırlanıp ücretsiz teslim edilir.
        </p>
    </section>
</x-legal-document>

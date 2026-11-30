@php
    $companyName = $siteSettings['company_name'] ?? ($siteSettings['site_name'] ?? 'İstanbul Çiçek Evi');
    $address = $siteSettings['address'] ?? 'Bağdat Caddesi No: 142 Kadıköy / İstanbul';
    $phone = $siteSettings['phone'] ?? '0212 555 12 34';
    $email = $siteSettings['email'] ?? ($siteSettings['contact_email'] ?? 'info@istanbulcicekevi.com');
    $city = $siteSettings['city'] ?? 'İstanbul';
@endphp
<x-legal-document
    title="Ön Bilgilendirme Formu"
    breadcrumb="Ön Bilgilendirme Formu"
    subtitle="Sipariş Öncesi Satıcı Künyesi, Ödeme & Teslimat Bilgilendirmesi"
    badge="Sipariş Öncesi"
    metaDescription="{{ $companyName }} sipariş öncesi tüketici ön bilgilendirme koşulları, satıcı künyesi ve PayTR ödeme bilgileri."
    settingKey="legal_pre_information_content">
    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">1. SATICI BİLGİLERİ</h2>
        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-200/80 text-xs sm:text-sm space-y-1">
            <p><strong>Ünvan:</strong> {{ $companyName }}</p>
            <p><strong>Adres:</strong> {{ $address }}</p>
            <p><strong>Telefon / WhatsApp:</strong> {{ $phone }}</p>
            <p><strong>E-posta:</strong> {{ $email }}</p>
            @if(!empty($siteSettings['tax_office']))
                <p><strong>Vergi Dairesi &amp; No:</strong> {{ $siteSettings['tax_office'] }} @if(!empty($siteSettings['tax_number'])) ({{ $siteSettings['tax_number'] }}) @endif</p>
            @endif
            @if(!empty($siteSettings['mersis_number']))
                <p><strong>MERSİS No:</strong> {{ $siteSettings['mersis_number'] }}</p>
            @endif
            @if(!empty($siteSettings['trade_registry_number']))
                <p><strong>Ticaret Sicil No:</strong> {{ $siteSettings['trade_registry_number'] }}</p>
            @endif
        </div>
    </section>

    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">2. ÜRÜN VE TESLİMAT BİLGİLERİ</h2>
        <p>
            Sipariş edilen çiçeklerin temel nitelikleri, adedi, KDV dahil satış fiyatı ve teslimat ücreti sepette ve ödeme onay ekranında alıcıya ayrıntılı olarak gösterilmektedir.
        </p>
        <p class="mt-2 text-gray-600">
            Teslimatlar, alıcının siparişte seçtiği <strong>{{ $city }}</strong> teslimat ilçesine ve randevu saat dilimine uygun olarak özel çiçek taşıma kuryemiz ile gerçekleştirilir.
        </p>
    </section>

    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">3. ÖDEME YÖNTEMLERİ</h2>
        <p>
            Alıcı; <strong>PayTR Güvenli Sanal POS</strong> (Visa, Mastercard, Troy Kredi Kartı / Banka Kartı tek çekim ve taksit), <strong>Banka Havalesi / EFT</strong> veya <strong>Kapıda Nakit / Kredi Kartı POS</strong> ile ödeme yapabilir.
        </p>
    </section>

    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">4. CAYMA HAKKI İSTİSNASI</h2>
        <p class="text-gray-600">
            6502 sayılı Kanun m.15/ç gereği çabuk bozulabilen taze kesme çiçek ürünlerinde cayma hakkı bulunmamaktadır. Ancak ürünün hasarlı veya taahhüt edilenden farklı ulaşması durumunda derhal yenisi ile ücretsiz telafi garantimiz mevcuttur.
        </p>
    </section>
</x-legal-document>

@php
    $companyName = $siteSettings['company_name'] ?? ($siteSettings['site_name'] ?? 'İstanbul Çiçek Evi');
    $address = $siteSettings['address'] ?? 'Bağdat Caddesi No: 142 Kadıköy / İstanbul';
    $phone = $siteSettings['phone'] ?? '0212 555 12 34';
    $email = $siteSettings['email'] ?? ($siteSettings['contact_email'] ?? 'info@istanbulcicekevi.com');
    $city = $siteSettings['city'] ?? 'İstanbul';
@endphp
<x-legal-document
    title="Mesafeli Satış Sözleşmesi"
    breadcrumb="Mesafeli Satış Sözleşmesi"
    subtitle="Son Güncelleme: 1 Ocak {{ date('Y') }} • 6502 Sayılı Tüketici Kanunu"
    badge="6502 Sayılı Kanun"
    metaDescription="{{ $companyName }} mesafeli satış sözleşmesi. Canlı çiçek teslimatı, alıcı hakları ve 6502 sayılı kanun bilgilendirmesi."
    settingKey="legal_distance_sales_content">
    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">MADDE 1 – TARAFLAR</h2>
        <div class="bg-gray-50 p-4 rounded-2xl border border-gray-200/80 space-y-1 text-xs sm:text-sm">
            <p><strong>SATICI:</strong> {{ $companyName }}</p>
            <p><strong>Adres:</strong> {{ $address }}</p>
            <p><strong>Telefon:</strong> {{ $phone }}</p>
            <p><strong>E-posta:</strong> {{ $email }}</p>
            @if(!empty($siteSettings['tax_office']))
                <p><strong>Vergi Dairesi:</strong> {{ $siteSettings['tax_office'] }} @if(!empty($siteSettings['tax_number'])) (VKN/TCKN: {{ $siteSettings['tax_number'] }}) @endif</p>
            @endif
            @if(!empty($siteSettings['mersis_number']))
                <p><strong>MERSİS No:</strong> {{ $siteSettings['mersis_number'] }}</p>
            @endif
            @if(!empty($siteSettings['trade_registry_number']))
                <p><strong>Ticaret Sicil No:</strong> {{ $siteSettings['trade_registry_number'] }}</p>
            @endif
        </div>
        <p class="mt-2.5 text-xs sm:text-sm text-gray-600"><strong>ALICI:</strong> {{ request()->getHost() }} alan adı üzerinden elektronik ortamda sipariş veren gerçek veya tüzel kişi (Müşteri).</p>
    </section>

    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">MADDE 2 – KONU</h2>
        <p>
            İşbu sözleşmenin konusu, ALICI'nın SATICI'ya ait internet sitesinden elektronik ortamda siparişini yaptığı, taze kesme çiçek, saksı bitkisi, buket, çelenk ve aranjman ürünlerinin satışı ve teslimi ile ilgili olarak 6502 sayılı Tüketicinin Korunması Hakkında Kanun ve Mesafeli Sözleşmeler Yönetmeliği hükümleri gereğince tarafların hak ve yükümlülüklerinin saptanmasıdır.
        </p>
    </section>

    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">MADDE 3 – SÖZLEŞME KONUSU ÜRÜN VE TESLİMAT</h2>
        <p>
            Ürünlerin cinsi, türü, miktarı ve vergiler dahil satış bedeli sipariş özetinde belirtilmiştir. Teslimat, <strong>{{ $city }}</strong> ili sınırları içerisinde ALICI'nın sipariş formunda belirttiği teslimat adresine, seçilen tarih ve saat diliminde SATICI'nın özel kuryesi tarafından elden yapılır.
        </p>
    </section>

    <section class="p-4 sm:p-5 rounded-2xl bg-amber-50/80 border border-amber-200">
        <h2 class="text-base font-black text-amber-900 mb-2">MADDE 4 – CAYMA HAKKI VE CANLI ÇİÇEK İSTİSNASI</h2>
        <p class="text-xs sm:text-sm text-amber-950/90 leading-relaxed">
            6502 sayılı Tüketicinin Korunması Hakkında Kanun ve Mesafeli Sözleşmeler Yönetmeliği'nin 15/ç maddesi uyarınca; <strong>"Çabuk bozulabilen veya son kullanma tarihi geçebilecek malların teslimine ilişkin sözleşmelerde tüketici cayma hakkını kullanamaz."</strong>
        </p>
        <p class="mt-2 text-xs sm:text-sm text-amber-950/90 leading-relaxed">
            Kesme çiçekler, özel buketler ve canlı bitkiler doğası gereği çabuk bozulabilen hassas ürünler kapsamında olduğundan, hazırlanıp yola çıkan veya teslim edilen çiçeklerde keyfi cayma hakkı bulunmamaktadır.
        </p>
    </section>

    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">MADDE 5 – TAZELİK &amp; HASAR TELAFİ GARANTİSİ</h2>
        <p>
            Cayma hakkı istisnasına rağmen, {{ $companyName }} müşteri memnuniyeti esasıyla çalışır. Alıcıya teslim edilen çiçeğin taşıma esnasında hasar görmüş, vazosunun kırık ya da solmuş olması durumunda teslimattan sonraki <strong>2 saat içinde</strong> WhatsApp destek hattımıza (<strong>{{ $phone }}</strong>) fotoğraf gönderilmesi halinde derhal <strong>aynı gün ücretsiz yenisiyle değişim</strong> veya <strong>ücret iadesi</strong> yapılır.
        </p>
    </section>

    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">MADDE 6 – YETKİLİ MAHKEME</h2>
        <p>
            İşbu sözleşmeden doğabilecek uyuşmazlıklarda, Bakanlıkça ilan edilen değere kadar Tüketici Hakem Heyetleri, bu değerin üzerinde ise <strong>{{ $city }} Tüketici Mahkemeleri ve İcra Daireleri</strong> yetkilidir.
        </p>
    </section>
</x-legal-document>

@php
    $companyName = $siteSettings['company_name'] ?? ($siteSettings['site_name'] ?? 'İstanbul Çiçek Evi');
    $email = $siteSettings['email'] ?? ($siteSettings['contact_email'] ?? 'info@istanbulcicekevi.com');
@endphp
<x-legal-document
    title="KVKK Aydınlatma Metni & Çerez Politikası"
    breadcrumb="KVKK & Gizlilik"
    subtitle="6698 Sayılı Kişisel Verilerin Korunması Kanunu Kapsamında Bilgilendirme"
    badge="6698 Sayılı KVKK"
    metaDescription="6698 sayılı KVKK uyarınca {{ $companyName }} müşteri kişisel verilerinin işlenmesi, PayTR kart güvenliği ve çerez politikası."
    settingKey="legal_kvkk_content">
    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">1. VERİ SORUMLUSU</h2>
        <p>
            6698 sayılı Kişisel Verilerin Korunması Kanunu (“KVKK”) uyarınca, <strong>{{ $companyName }}</strong> olarak, veri sorumlusu sıfatıyla kişisel verilerinizi mevzuata uygun şekilde işlemekte ve korumaktayız.
        </p>
    </section>

    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">2. İŞLENEN KİŞİSEL VERİLER</h2>
        <p>Sipariş ve üyelik süreçlerinde aşağıdaki verileriniz işlenmektedir:</p>
        <ul class="list-disc pl-5 mt-2 space-y-1.5 text-xs sm:text-sm text-gray-600">
            <li><strong>Kimlik Bilgileri:</strong> Gönderen ad-soyadı, Alıcı ad-soyadı.</li>
            <li><strong>İletişim Bilgileri:</strong> Telefon numarası, teslimat adresi, e-posta adresi.</li>
            <li><strong>Sipariş ve Ödeme Bilgileri:</strong> Sipariş detayları, ödeme yöntemi, kart notu mesajı. <em>(Kredi kartı bilgileri sistemimizde kesinlikle tutulmaz; doğrudan BDDK lisanslı PayTR 256-Bit SSL altyapısıyla işlenir.)</em></li>
            <li><strong>Çerez ve İşlem Güvenliği:</strong> IP adresi ve çerez tercih kayıtları yasal ispat kütüğümüzde zaman damgasıyla saklanır.</li>
        </ul>
    </section>

    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">3. KİŞİSEL VERİLERİN İŞLENME AMACI</h2>
        <p class="text-gray-600">
            Toplanan kişisel verileriniz; siparişin atölyede hazırlanması, İstanbul içi kurye tarafından alıcıya ulaştırılması, sipariş bilgilendirme mesajlarının iletilmesi, yasal muhasebe ve faturalandırma yükümlülüklerinin yerine getirilmesi amacıyla işlenmektedir.
        </p>
    </section>

    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">4. VERİLERİN AKTARIMI VE SAKLANMASI</h2>
        <p class="text-gray-600">
            Kişisel verileriniz hiçbir üçüncü tarafa ticari amaçla satılmaz veya devredilmez. Yalnızca ödemenin güvenle tahsil edilmesi için PayTR Ödeme Kuruluşu'na, teslimatın ifası için kurye personeline ve yasal zorunluluk halinde yetkili kamu kurumlarına aktarılır.
        </p>
    </section>

    <section>
        <h2 class="text-base font-black text-gray-900 mb-2">5. HAKLARINIZ</h2>
        <p class="text-gray-600">
            KVKK'nın 11. maddesi uyarınca dilediğiniz zaman verilerinizin işlenip işlenmediğini öğrenme, düzeltilmesini veya silinmesini talep etme hakkına sahipsiniz. Başvurularınızı <strong>{{ $email }}</strong> e-posta adresimize iletebilirsiniz.
        </p>
    </section>
</x-legal-document>

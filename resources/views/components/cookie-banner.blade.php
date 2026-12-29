<div x-data="{
    open: false,
    showManage: false,
    analytics: true,
    marketing: true,
    init() {
        // Yüzen düğmeler kutunun altında kalmasın: kutunun yüksekliği kadar yukarı kayarlar.
        this.$nextTick(() => new ResizeObserver(() => document.documentElement.style.setProperty('--cerez', this.$refs.kutu.offsetHeight + 'px')).observe(this.$refs.kutu));

        if (!localStorage.getItem('kvkk_consent_token')) {
            const showBanner = () => {
                if (!this.open) {
                    this.open = true;
                    window.removeEventListener('scroll', showBanner);
                    window.removeEventListener('touchstart', showBanner);
                    window.removeEventListener('mousemove', showBanner);
                }
            };
            window.addEventListener('scroll', showBanner, { passive: true, once: true });
            window.addEventListener('touchstart', showBanner, { passive: true, once: true });
            window.addEventListener('mousemove', showBanner, { passive: true, once: true });
            setTimeout(showBanner, 5000);
        }
    },
    generateToken() {
        return 'cst_' + Date.now().toString(36) + '_' + Math.random().toString(36).substring(2, 10);
    },
    saveConsent(type, analyticsVal, marketingVal) {
        const token = this.generateToken();
        localStorage.setItem('kvkk_consent_token', token);
        localStorage.setItem('kvkk_consent_type', type);
        this.open = false;

        // AJAX ile yasal ispat kütüğüne kaydet
        fetch('{{ route('cookieConsent.store') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                consent_token: token,
                consent_type: type,
                necessary: true,
                analytics: analyticsVal,
                marketing: marketingVal
            })
        }).then(res => res.json()).catch(err => console.error(err));
    },
    acceptAll() {
        this.saveConsent('all', true, true);
        window.dispatchEvent(new Event('cerez-kabul'));
    },
    rejectAll() {
        this.saveConsent('rejected', false, false);
    },
    saveCustom() {
        this.saveConsent('custom', this.analytics, this.marketing);
    }
}" x-show="open" x-cloak @cerez-ayar.window="open = true" class="relative z-50">
    <style>
        /* Kutu açıkken yüzen düğmeler altında kalmasın. */
        [data-yuzen] { transition: margin-bottom .3s ease; }
        [data-yuzen="sag"] { margin-bottom: var(--cerez, 0px); }
        @media (max-width: 639px) { [data-yuzen] { margin-bottom: var(--cerez, 0px); } }
    </style>

    <!-- 🍪 KVKK ÇEREZ BİLDİRİMİ (MİNİMAL & ŞIK FLOATING KART) -->
    <div x-ref="kutu" class="fixed bottom-3 left-3 right-3 sm:left-1/2 sm:-translate-x-1/2 sm:right-auto sm:w-full sm:max-w-md sm:bottom-5 z-50 p-3 sm:p-3.5 bg-slate-950/95 backdrop-blur-md text-white border border-slate-800 rounded-2xl shadow-2xl transition-all"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4">
        
        <div class="flex flex-col gap-3">
            <div class="flex items-start gap-2.5 text-left">
                <span class="text-lg flex-shrink-0">🍪</span>
                <p class="text-xs text-gray-300 leading-relaxed">
                    Ziyaretleri ölçmek ve reklamlarımızı iyileştirmek için çerez kullanmak istiyoruz. Kabul etmezseniz yalnızca zorunlu çerezler çalışır.
                    <a href="{{ route('legal.kvkk') }}" class="text-rose-400 underline hover:text-rose-300 font-bold">KVKK &amp; Çerez Politikası</a>
                </p>
            </div>

            <!-- Kompakt Butonlar -->
            <div class="flex items-center justify-end gap-2">
                <button type="button" @click="rejectAll()"
                        class="px-3.5 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition-colors">
                    Reddet
                </button>
                <button type="button" @click="acceptAll()"
                        class="px-3.5 py-2 rounded-lg bg-gradient-to-r from-rose-500 to-pink-600 hover:from-rose-600 hover:to-pink-700 text-white font-bold text-xs shadow transition-all transform active:scale-95">
                    Kabul Et
                </button>
            </div>
        </div>
    </div>

</div>

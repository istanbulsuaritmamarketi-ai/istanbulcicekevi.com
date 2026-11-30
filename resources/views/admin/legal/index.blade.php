<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-black text-xl sm:text-2xl text-gray-900 leading-tight flex items-center gap-2.5">
                    <i class="fas fa-balance-scale text-rose-600"></i> Sözleşmeler, KVKK &amp; Şirket Künyesi
                </h2>
                <p class="text-xs text-gray-500 mt-1">PayTR ve 6502 / 6698 mevzuatı için zorunlu yasal metinleri canlı önizlemeyle düzenleyin</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.marketing.cookieConsents') }}"
                   class="px-3.5 py-2 rounded-xl bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 text-xs font-bold inline-flex items-center gap-1.5 shadow-2xs transition">
                    <i class="fas fa-cookie-bite text-amber-500"></i> KVKK Çerez Rıza Kütüğü
                </a>
                <button type="submit" form="legal-form"
                        class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-black inline-flex items-center gap-1.5 shadow-sm transition cursor-pointer">
                    <i class="fas fa-save"></i> Değişiklikleri Kaydet
                </button>
            </div>
        </div>
    </x-slot>

    @php
        $companyName = $settings['company_name'] ?? ($settings['site_name'] ?? 'İstanbul Çiçek Evi');
        $emailVal = $settings['email'] ?? ($settings['contact_email'] ?? 'info@istanbulcicekevi.com');
        $legalSeed = collect($documents)->mapWithKeys(fn ($doc) => [
            $doc['id'] => [
                'content' => old($doc['field'], $doc['value']),
                'defaultTemplate' => $doc['default_template'],
            ],
        ]);
    @endphp

    <script>
        window.__legalSeed = @json($legalSeed);

        window.legalManager = function () {
            const docs = {};
            const defaults = {};
            for (const [id, data] of Object.entries(window.__legalSeed || {})) {
                docs[id] = data.content || '';
                defaults[id] = data.defaultTemplate || '';
            }

            return {
                activeTab: 'kvkk',
                viewMode: 'split',
                showCompanyDrawer: false,
                docs,
                defaults,

                isCustom(id) {
                    return (this.docs[id] || '').trim().length > 0;
                },

                wordCount(id) {
                    const text = (this.isCustom(id) ? this.docs[id] : this.defaults[id]).trim();
                    return text ? text.split(/\s+/).length : 0;
                },

                loadDefaultTemplate(id) {
                    if (this.isCustom(id) && !confirm('Mevcut özel metnin üzerine sitedeki varsayılan ayrıntılı şablon yüklensin mi?')) {
                        return;
                    }
                    this.docs[id] = this.defaults[id] || '';
                },

                resetToDefault(id) {
                    if (!this.isCustom(id)) return;
                    if (!confirm('Özel metin silinsin ve sitede otomatik şirket şablonu yayınlansın mı?')) {
                        return;
                    }
                    this.docs[id] = '';
                },

                insertSnippet(id, before, after = '') {
                    const el = document.getElementById('editor_' + id);
                    if (!el) return;

                    const start = el.selectionStart || 0;
                    const end = el.selectionEnd || 0;
                    const current = this.docs[id] || '';
                    const selected = current.slice(start, end);
                    const replacement = before + (selected || (after ? 'metin' : '')) + after;

                    this.docs[id] = current.slice(0, start) + replacement + current.slice(end);

                    this.$nextTick(() => {
                        el.focus();
                        const cursorPos = start + replacement.length;
                        el.setSelectionRange(cursorPos, cursorPos);
                    });
                },

                renderPreview(id) {
                    const raw = this.isCustom(id) ? this.docs[id] : (this.defaults[id] || '');
                    const escaped = raw
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;');

                    const lines = escaped.split(/\r?\n/);
                    let html = '';
                    let inList = false;

                    const inlineFormat = (txt) => txt
                        .replace(/\*\*(.+?)\*\*/g, '<strong class="font-bold text-gray-900">$1</strong>')
                        .replace(/\*(.+?)\*/g, '<em class="italic">$1</em>');

                    for (const line of lines) {
                        const trimmed = line.trim();
                        if (!trimmed) {
                            if (inList) { html += '</ul>'; inList = false; }
                            continue;
                        }
                        if (trimmed.startsWith('- ')) {
                            if (!inList) {
                                html += '<ul class="list-disc pl-5 space-y-1 text-xs text-gray-700 my-2">';
                                inList = true;
                            }
                            html += '<li>' + inlineFormat(trimmed.slice(2)) + '</li>';
                            continue;
                        }
                        if (inList) { html += '</ul>'; inList = false; }

                        if (trimmed === '---') {
                            html += '<hr class="my-4 border-gray-200">';
                        } else if (trimmed.startsWith('### ')) {
                            html += '<h4 class="text-sm font-bold text-rose-900 mt-4 mb-1.5">' + inlineFormat(trimmed.slice(4)) + '</h4>';
                        } else if (trimmed.startsWith('## ')) {
                            html += '<h3 class="text-sm sm:text-base font-extrabold text-gray-900 mt-5 mb-2 border-b border-gray-100 pb-1">' + inlineFormat(trimmed.slice(3)) + '</h3>';
                        } else if (trimmed.startsWith('# ')) {
                            html += '<h2 class="text-base sm:text-lg font-extrabold text-rose-900 mt-4 mb-2">' + inlineFormat(trimmed.slice(2)) + '</h2>';
                        } else {
                            html += '<p class="text-xs sm:text-[13px] text-gray-700 leading-relaxed my-2">' + inlineFormat(trimmed) + '</p>';
                        }
                    }
                    if (inList) html += '</ul>';
                    return html;
                }
            };
        };
    </script>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-2xl shadow-xs flex items-center gap-3">
                    <i class="fas fa-check-circle text-emerald-600 text-lg"></i>
                    <p class="text-xs sm:text-sm font-bold text-emerald-900">{{ session('success') }}</p>
                </div>
            @endif

            <form id="legal-form" method="POST" action="{{ route('admin.legal.store') }}" x-data="legalManager()" class="space-y-6">
                @csrf

                {{-- 1. Üst Durum & Hızlı Seçim Kartları (4 Sözleşme) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5">
                    @foreach($documents as $doc)
                        <div @click="activeTab = '{{ $doc['id'] }}'"
                             :class="activeTab === '{{ $doc['id'] }}' ? 'border-rose-600 ring-2 ring-rose-600/15 bg-white shadow-sm' : 'border-gray-200 bg-white hover:border-rose-300'"
                             class="rounded-2xl border p-4 cursor-pointer transition flex flex-col justify-between gap-3">
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-gray-100 text-gray-600">{{ $doc['badge'] }}</span>
                                    <template x-if="isCustom('{{ $doc['id'] }}')">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Özel Metin</span>
                                    </template>
                                    <template x-if="!isCustom('{{ $doc['id'] }}')">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Hazır Şablon</span>
                                    </template>
                                </div>
                                <h2 class="text-sm font-black text-gray-900">{{ $doc['title'] }}</h2>
                                <p class="text-[11px] text-gray-500 leading-snug">{{ $doc['usage'] }}</p>
                            </div>

                            <div class="flex items-center justify-between pt-2 border-t border-gray-100 text-[11px]">
                                <span class="text-gray-500 font-semibold" x-text="wordCount('{{ $doc['id'] }}') + ' kelime'"></span>
                                <a href="{{ $doc['route'] }}" target="_blank" @click.stop
                                   class="font-bold text-rose-600 hover:underline inline-flex items-center gap-1">
                                    <span>Canlı Sayfa</span>
                                    <i class="fas fa-external-link-alt text-[9px]"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- 2. Satıcı / Şirket Künye Bilgileri Çekmecesi (PayTR Onayı İçin Önemli) --}}
                <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-2xs">
                    <div class="px-5 py-4 flex flex-wrap items-center justify-between gap-3 bg-gray-50/80">
                        <div class="space-y-0.5">
                            <h3 class="text-xs font-black uppercase tracking-wider text-gray-900 flex items-center gap-2">
                                <i class="fas fa-building text-rose-600"></i> Sözleşmelerde &amp; PayTR Onayında Kullanılan Şirket Künyesi
                            </h3>
                            <p class="text-xs text-gray-600">
                                <strong>{{ $companyName }}</strong>
                                • {{ $settings['phone'] ?? '0212 555 12 34' }}
                                • {{ $emailVal }}
                                @if(!empty($settings['tax_number']))
                                    • VKN: <span class="font-mono font-bold">{{ $settings['tax_number'] }}</span>
                                @else
                                    • <span class="text-amber-700 font-bold">Vergi Dairesi / VKN girmeniz önerilir</span>
                                @endif
                            </p>
                        </div>
                        <button type="button" @click="showCompanyDrawer = !showCompanyDrawer"
                                class="px-3.5 py-2 rounded-xl border border-gray-300 bg-white hover:bg-gray-50 text-xs font-bold text-gray-800 transition cursor-pointer"
                                x-text="showCompanyDrawer ? 'Künyeyi Gizle' : 'Şirket / Vergi Bilgilerini Düzenle'"></button>
                    </div>

                    <div x-show="showCompanyDrawer" x-cloak class="p-5 border-t border-gray-200 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <label for="company_name" class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">Firma / Şahıs Ünvanı *</label>
                            <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $companyName) }}" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-xs text-gray-900 font-semibold">
                        </div>
                        <div>
                            <label for="phone" class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">Telefon</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $settings['phone'] ?? '0212 555 12 34') }}" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-xs text-gray-900">
                        </div>
                        <div>
                            <label for="email" class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">Resmi E-posta (KVKK Başvuru)</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $emailVal) }}" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-xs text-gray-900">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="address" class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">Açık Adres</label>
                            <input type="text" id="address" name="address" value="{{ old('address', $settings['address'] ?? 'Bağdat Caddesi No: 142 Kadıköy / İstanbul') }}" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-xs text-gray-900">
                        </div>
                        <div>
                            <label for="working_hours" class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">Teslimat / Çalışma Saatleri</label>
                            <input type="text" id="working_hours" name="working_hours" value="{{ old('working_hours', $settings['working_hours'] ?? 'Hergün 08:30 – 22:00') }}" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-xs text-gray-900">
                        </div>
                        <div>
                            <label for="tax_office" class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">Vergi Dairesi</label>
                            <input type="text" id="tax_office" name="tax_office" value="{{ old('tax_office', $settings['tax_office'] ?? '') }}" placeholder="Örn: Kadıköy V.D." class="w-full h-10 px-3 rounded-xl border border-gray-300 text-xs text-gray-900">
                        </div>
                        <div>
                            <label for="tax_number" class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">Vergi / T.C. Kimlik No</label>
                            <input type="text" id="tax_number" name="tax_number" value="{{ old('tax_number', $settings['tax_number'] ?? '') }}" class="w-full h-10 px-3 rounded-xl border border-gray-300 font-mono text-xs text-gray-900">
                        </div>
                        <div>
                            <label for="mersis_number" class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">MERSİS No</label>
                            <input type="text" id="mersis_number" name="mersis_number" value="{{ old('mersis_number', $settings['mersis_number'] ?? '') }}" class="w-full h-10 px-3 rounded-xl border border-gray-300 font-mono text-xs text-gray-900">
                        </div>
                        <div>
                            <label for="trade_registry_number" class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">Ticaret Sicil No</label>
                            <input type="text" id="trade_registry_number" name="trade_registry_number" value="{{ old('trade_registry_number', $settings['trade_registry_number'] ?? '') }}" class="w-full h-10 px-3 rounded-xl border border-gray-300 font-mono text-xs text-gray-900">
                        </div>
                        <div>
                            <label for="kep_address" class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">KEP Adresi (Opsiyonel)</label>
                            <input type="text" id="kep_address" name="kep_address" value="{{ old('kep_address', $settings['kep_address'] ?? '') }}" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-xs text-gray-900">
                        </div>
                        <div>
                            <label for="city" class="block text-[11px] font-bold uppercase tracking-wider text-gray-600 mb-1">Yetkili Mahkeme İli</label>
                            <input type="text" id="city" name="city" value="{{ old('city', $settings['city'] ?? 'İstanbul') }}" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-xs text-gray-900">
                        </div>
                    </div>
                </div>

                {{-- 3. Aktif Sözleşme Düzenleyicisi --}}
                @foreach($documents as $doc)
                    <div x-show="activeTab === '{{ $doc['id'] }}'" x-cloak class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
                        <div class="p-5 border-b border-gray-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-base font-black text-gray-900">{{ $doc['title'] }}</h3>
                                    <template x-if="isCustom('{{ $doc['id'] }}')">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Özel Metin Aktif</span>
                                    </template>
                                    <template x-if="!isCustom('{{ $doc['id'] }}')">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Varsayılan Şablon Aktif</span>
                                    </template>
                                </div>
                                <p class="text-xs text-gray-500">{{ $doc['description'] }}</p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <div class="inline-flex rounded-xl border border-gray-200 bg-gray-50 p-0.5 text-[11px] font-bold">
                                    <button type="button" @click="viewMode = 'edit'" :class="viewMode === 'edit' ? 'bg-white text-gray-900 shadow-2xs' : 'text-gray-500'" class="px-2.5 py-1.5 rounded-lg cursor-pointer transition">Sadece Editör</button>
                                    <button type="button" @click="viewMode = 'split'" :class="viewMode === 'split' ? 'bg-white text-gray-900 shadow-2xs' : 'text-gray-500'" class="px-2.5 py-1.5 rounded-lg cursor-pointer transition hidden lg:inline-block">Bölünmüş Önizleme</button>
                                    <button type="button" @click="viewMode = 'preview'" :class="viewMode === 'preview' ? 'bg-white text-gray-900 shadow-2xs' : 'text-gray-500'" class="px-2.5 py-1.5 rounded-lg cursor-pointer transition">Müşteri Görünümü</button>
                                </div>

                                <a href="{{ $doc['route'] }}" target="_blank"
                                   class="h-8 px-3 rounded-xl border border-gray-300 hover:bg-gray-50 text-xs font-bold text-gray-800 inline-flex items-center gap-1.5 transition">
                                    <span>Canlıda Gör</span>
                                    <i class="fas fa-external-link-alt text-[10px]"></i>
                                </a>
                            </div>
                        </div>

                        {{-- Biçimlendirme & Hazır Şablon Araç Çubuğu --}}
                        <div class="px-5 py-2.5 bg-gray-50 border-b border-gray-200 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="text-[11px] font-bold text-gray-500 mr-1">Biçim:</span>
                                <button type="button" @click="insertSnippet('{{ $doc['id'] }}', '## ', '')" class="px-2 py-1 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 text-[11px] font-bold text-gray-800 cursor-pointer">Başlık</button>
                                <button type="button" @click="insertSnippet('{{ $doc['id'] }}', '### ', '')" class="px-2 py-1 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 text-[11px] font-bold text-gray-800 cursor-pointer">Alt Başlık</button>
                                <button type="button" @click="insertSnippet('{{ $doc['id'] }}', '**', '**')" class="px-2 py-1 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 text-[11px] font-extrabold text-gray-800 cursor-pointer">Kalın</button>
                                <button type="button" @click="insertSnippet('{{ $doc['id'] }}', '*', '*')" class="px-2 py-1 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 text-[11px] italic font-semibold text-gray-800 cursor-pointer">İtalik</button>
                                <button type="button" @click="insertSnippet('{{ $doc['id'] }}', '- ', '')" class="px-2 py-1 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 text-[11px] font-semibold text-gray-800 cursor-pointer">• Liste</button>

                                <span class="hidden sm:inline text-gray-300 mx-1">|</span>
                                <span class="text-[11px] font-bold text-gray-500 mr-1">Hızlı Ekle:</span>
                                <button type="button" @click="insertSnippet('{{ $doc['id'] }}', @js($companyName))" class="px-2 py-1 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-[11px] font-bold text-rose-700 cursor-pointer">Firma Adı</button>
                                <button type="button" @click="insertSnippet('{{ $doc['id'] }}', @js($settings['phone'] ?? ''))" class="px-2 py-1 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-[11px] font-bold text-rose-700 cursor-pointer">Telefon</button>
                                <button type="button" @click="insertSnippet('{{ $doc['id'] }}', @js($emailVal))" class="px-2 py-1 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-[11px] font-bold text-rose-700 cursor-pointer">E-posta</button>
                                <button type="button" @click="insertSnippet('{{ $doc['id'] }}', @js($settings['address'] ?? ''))" class="px-2 py-1 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-[11px] font-bold text-rose-700 cursor-pointer">Adres</button>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" @click="loadDefaultTemplate('{{ $doc['id'] }}')"
                                        class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-rose-700 text-white text-[11px] font-bold transition cursor-pointer">
                                    Hazır Şablonu Düzenlemek İçin Doldur
                                </button>
                                <button type="button" x-show="isCustom('{{ $doc['id'] }}')" @click="resetToDefault('{{ $doc['id'] }}')"
                                        class="px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-bold transition cursor-pointer">
                                    Varsayılana Dön
                                </button>
                            </div>
                        </div>

                        {{-- Editör & Önizleme --}}
                        <div class="grid grid-cols-1" :class="viewMode === 'split' ? 'lg:grid-cols-2 lg:divide-x lg:divide-gray-200' : ''">
                            <div x-show="viewMode !== 'preview'" class="p-5 space-y-2">
                                <div class="flex items-center justify-between">
                                    <label for="editor_{{ $doc['id'] }}" class="text-xs font-black text-gray-900">Metin Editörü (Markdown)</label>
                                    <span class="text-[11px] text-gray-500" x-text="isCustom('{{ $doc['id'] }}') ? 'Özel metin düzenleniyor' : 'Boş (Varsayılan şirket şablonu aktif)'"></span>
                                </div>
                                <textarea id="editor_{{ $doc['id'] }}" name="{{ $doc['field'] }}" x-model="docs['{{ $doc['id'] }}']" rows="18"
                                          placeholder="Hazır şablonu düzenlemek için sağ üstteki 'Hazır Şablonu Düzenlemek İçin Doldur' butonuna tıklayın veya kendi metninizi yazın. Boş bırakılırsa sağdaki otomatik şablon yayında kalır."
                                          class="w-full p-4 rounded-xl border border-gray-300 text-xs sm:text-[13px] font-mono leading-relaxed text-gray-900 focus:border-rose-500 focus:ring-rose-500 bg-gray-50/40"></textarea>
                            </div>

                            <div x-show="viewMode !== 'edit'" class="p-5 bg-gray-50/70 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-black text-gray-900">Müşterinin Sitede Göreceği Önizleme</span>
                                    <span class="text-[11px] font-bold"
                                          :class="isCustom('{{ $doc['id'] }}') ? 'text-emerald-700' : 'text-amber-700'"
                                          x-text="isCustom('{{ $doc['id'] }}') ? 'Yayındaki Özel Metin' : 'Yayındaki Hazır Şablon'"></span>
                                </div>
                                <div class="bg-white rounded-2xl border border-gray-200 p-5 max-h-[450px] overflow-y-auto"
                                     x-html="renderPreview('{{ $doc['id'] }}')"></div>
                            </div>
                        </div>

                        <div class="px-5 py-3.5 bg-gray-50 border-t border-gray-200 flex flex-wrap items-center justify-between gap-3">
                            <span class="text-[11px] text-gray-500">Değişiklikler anında veritabanına kaydedilir ve canlı hukuki sayfalarda güncellenir.</span>
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-black inline-flex items-center gap-2 shadow-sm transition cursor-pointer">
                                <i class="fas fa-save"></i> Tüm Sözleşmeleri Kaydet
                            </button>
                        </div>
                    </div>
                @endforeach
            </form>
        </div>
    </div>
</x-app-layout>

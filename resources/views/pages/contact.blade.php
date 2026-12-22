@extends('layouts.app')

@section('title', 'Kontak — ' . $siteSettings['company_name'])

@section('content')
    @php
        $waNumberClean = preg_replace('/\D+/', '', (string) $siteSettings['whatsapp_number']);
        $initialType = old('type', request('tipe', 'penawaran'));
        if (! in_array($initialType, ['penawaran', 'pertanyaan'], true)) {
            $initialType = 'penawaran';
        }
        $productsPayload = $products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'variants' => $p->variants->map(fn ($v) => [
                'id' => $v->id,
                'name' => $v->name,
                'size_label' => $v->size_label,
                'weight_kg' => (float) $v->weight_kg,
                'price' => $v->price ? (float) $v->price : null,
                'formatted_price' => $v->formatted_price,
                'price_unit' => $v->price_unit ?: 'unit',
                'min_order_qty' => $v->effective_min_order_qty,
                'min_order_kg' => $v->min_order_total_kg,
                'moq_label' => $v->formatted_moq,
            ])->values(),
        ])->values();
    @endphp

    <section class="pt-24 pb-12 sm:pt-36 sm:pb-24 mood-atmosphere-home">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-6 sm:space-y-12">
            {{-- Header --}}
            <div class="max-w-2xl space-y-1.5 sm:space-y-3">
                <span class="text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#9A7120]">Hubungi Kami &amp; Penawaran Harga</span>
                <h1 class="font-display text-2xl sm:text-5xl text-[#1A3524] leading-tight">Kontak {{ $siteSettings['company_name'] }}</h1>
                <p class="text-xs sm:text-base text-[#5B6B60] leading-relaxed">
                    Ajukan permintaan penawaran harga (RFQ) atau konsultasi langsung dengan tim sales kami.
                </p>
            </div>

            {{-- Main 2-Column Inquiry Form + Direct Sales Contact Cards --}}
            <div id="form-inquiry" class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-8 items-start scroll-mt-24">
                {{-- Left: Inquiry & Price Quote (RFQ) Form --}}
                <div class="lg:col-span-7 space-y-4">
                    @if(session('success'))
                        <div class="p-4 sm:p-5 rounded-2xl sm:rounded-3xl bg-emerald-50 border border-emerald-200 text-emerald-950 space-y-3">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="space-y-1">
                                    <div class="text-xs sm:text-sm font-semibold">✓ {{ session('success') }}</div>
                                    @if(session('inquiry_code'))
                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-white border border-emerald-200 text-xs font-mono font-bold text-[#1A3524]">
                                            Kode: {{ session('inquiry_code') }}
                                        </span>
                                    @endif
                                </div>
                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    @if(session('whatsapp_url'))
                                        <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener" class="btn-primary text-xs !py-2 !px-4">
                                            Lanjut ke WhatsApp Sales →
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="p-3.5 sm:p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm space-y-1">
                            @foreach($errors->all() as $err)
                                <div>• {{ $err }}</div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Dynamic AJAX Validation Error Box --}}
                    <div id="contactAjaxError" class="hidden p-3.5 sm:p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm font-medium" role="alert"></div>

                    {{-- Dynamic AJAX Confirmation Box --}}
                    <div id="contactAjaxSuccess" class="hidden p-4 sm:p-5 rounded-2xl sm:rounded-3xl bg-emerald-50 border border-emerald-200 text-emerald-950 flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-1">
                            <div class="font-bold text-xs sm:text-sm" id="contactAjaxMsg"></div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span id="contactAjaxCode" class="px-2.5 py-0.5 rounded-full bg-white border border-emerald-200 font-mono text-xs font-bold text-[#1A3524]"></span>
                                <button type="button" id="contactCopyCodeBtn" class="text-[11px] font-bold text-emerald-800 underline underline-offset-2 cursor-pointer">Salin Kode</button>
                            </div>
                        </div>
                        <a id="contactAjaxWaLink" href="#" target="_blank" rel="noopener" class="btn-primary text-xs !py-2 !px-4 shrink-0">Buka WhatsApp Sales →</a>
                    </div>

                    <form
                        id="contactInquiryForm"
                        action="{{ route('inquiry.store') }}"
                        method="POST"
                        data-products='@json($productsPayload)'
                        data-wa-number="{{ $waNumberClean }}"
                        class="bg-white rounded-2xl sm:rounded-[2rem] border border-[#E0D8C8] p-4 sm:p-8 shadow-sm space-y-4 sm:space-y-5"
                    >
                        @csrf
                        <div class="space-y-1">
                            <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.15em] text-[#9A7120]">Form Inquiry &amp; Penawaran (RFQ)</span>
                            <h2 class="font-display text-xl sm:text-3xl text-[#1A3524] leading-tight">Minta Penawaran Harga atau Hubungi Tim Sales</h2>
                        </div>

                        {{-- Inquiry Type Segmented Selector --}}
                        <div>
                            <span class="block text-xs font-bold text-[#1A3524] mb-1.5">Jenis Keperluan</span>
                            <div class="grid grid-cols-2 gap-1.5 p-1 rounded-2xl bg-[#F7F5EE] border border-[#E0D8C8]" role="radiogroup" aria-label="Jenis keperluan inquiry">
                                @foreach([
                                    'penawaran' => ['Penawaran Harga', 'Penawaran Harga'],
                                    'pertanyaan' => ['Tanya Tim Sales', 'Tanya Sales'],
                                ] as $val => [$desktopLabel, $mobileLabel])
                                    <label class="cursor-pointer">
                                        <input
                                            type="radio"
                                            name="type"
                                            value="{{ $val }}"
                                            @checked($initialType === $val)
                                            class="sr-only peer"
                                            data-inquiry-type
                                        >
                                        <span class="flex items-center justify-center text-center py-2 px-2 sm:px-3 rounded-xl text-[11px] sm:text-xs font-bold text-[#5B6B60] transition peer-checked:bg-[#1A3524] peer-checked:text-[#F7F5EE] peer-checked:shadow-xs hover:text-[#1A3524]">
                                            <span class="sm:hidden">{{ $mobileLabel }}</span>
                                            <span class="hidden sm:inline">{{ $desktopLabel }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Buyer Contact Details --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label for="inqName" class="block text-xs font-bold text-[#1A3524] mb-1">Nama Lengkap *</label>
                                <input id="inqName" name="customer_name" type="text" required value="{{ old('customer_name') }}" placeholder="Contoh: Budi Santoso" class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-sm text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                            </div>
                            <div>
                                <label for="inqContact" class="block text-xs font-bold text-[#1A3524] mb-1">No. WhatsApp / Telepon *</label>
                                <input id="inqContact" name="contact" type="text" required value="{{ old('contact') }}" placeholder="Contoh: 0812xxxxxxxx" class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-sm text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label for="inqCompany" class="block text-xs font-bold text-[#1A3524] mb-1">Perusahaan / Usaha / Kelompok Tani</label>
                                <input id="inqCompany" name="company_name" type="text" value="{{ old('company_name') }}" placeholder="Contoh: CV Agro Nusantara" class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-sm text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                            </div>
                            <div>
                                <label for="inqEmail" class="block text-xs font-bold text-[#1A3524] mb-1">Email (Opsional)</label>
                                <input id="inqEmail" name="email" type="email" value="{{ old('email') }}" placeholder="Contoh: procurement@usaha.co.id" class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-sm text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                            </div>
                        </div>

                        {{-- Product, Variant & Volume Details --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label for="inqProduct" class="block text-xs font-bold text-[#1A3524] mb-1" id="inqProductLabel">Produk yang Diminta</label>
                                <select id="inqProduct" name="product_id" class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-xs sm:text-sm font-semibold text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                                    <option value="">Semua Lini Produk / Konsultasi</option>
                                    @foreach($products as $prod)
                                        <option value="{{ $prod->id }}" @selected((string) old('product_id') === (string) $prod->id)>
                                            {{ $prod->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="inqVariantWrap">
                                <label for="inqVariant" class="block text-xs font-bold text-[#1A3524] mb-1">Kemasan / Varian (Opsional)</label>
                                <select id="inqVariant" name="product_variant_id" data-old-variant="{{ old('product_variant_id') }}" class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-xs sm:text-sm font-semibold text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                                    <option value="">Sesuai rekomendasi tim sales</option>
                                </select>
                            </div>
                        </div>

                        <div id="inqQuoteFields" class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <label for="inqQty" class="block text-xs font-bold text-[#1A3524]">
                                        Estimasi Jumlah (<span id="inqUnitLabel">karung / unit</span>)
                                    </label>
                                    <span id="inqMoqBadge" class="hidden px-2 py-0.5 rounded-full bg-[#FAF2E1] border border-[#DFC89F] text-[10px] font-bold text-[#7D5714]"></span>
                                </div>
                                <input id="inqQty" name="quantity" type="number" min="1" value="{{ old('quantity', 10) }}" class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-sm font-semibold text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                                <div id="inqMoqAlert" class="hidden mt-1.5 rounded-xl bg-amber-50 border border-amber-300 px-2.5 py-1.5 flex items-center justify-between gap-2 text-[11px] text-amber-950">
                                    <span id="inqMoqAlertMsg" class="font-medium"></span>
                                    <button type="button" id="inqMoqFixBtn" class="px-2 py-0.5 rounded-full bg-[#1A3524] text-[#DFC89F] text-[10px] font-bold shrink-0 cursor-pointer">Sesuaikan</button>
                                </div>
                            </div>
                            <div>
                                <label for="inqSector" class="block text-xs font-bold text-[#1A3524] mb-1">Sektor / Kegunaan</label>
                                <select id="inqSector" name="usage_sector" class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-sm text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                                    @foreach(['Pertanian', 'Perkebunan', 'Petshop & Cat Litter', 'Energi & Briket Biomassa', 'Perikanan & Organik', 'Peternakan', 'Distributor / Toko Tani', 'Industri & B2B', 'Lainnya'] as $sec)
                                        <option value="{{ $sec }}" @selected(old('usage_sector', 'Pertanian') === $sec)>{{ $sec }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="inqCity" id="inqCityLabel" class="block text-xs font-bold text-[#1A3524] mb-1">Alamat Lengkap</label>
                            <textarea id="inqCity" name="destination_city" rows="3" maxlength="2000" placeholder="Contoh: Jl. A. Yani Km 5 No. 12, RT 04/RW 02, Kel. Pemurus Luar, Kec. Banjarmasin Timur, Kota Banjarmasin, Kalimantan Selatan 70249 (Patokan dekat...)" class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-sm text-[#1A3524] leading-relaxed focus:bg-white focus:outline-none focus:border-[#1A3524]">{{ old('destination_city') }}</textarea>
                        </div>

                        <div>
                            <label for="inqNotes" class="block text-xs font-bold text-[#1A3524] mb-1" id="inqNotesLabel">Detail Permintaan Penawaran / Pesan</label>
                            <textarea id="inqNotes" name="notes" rows="3" placeholder="Tulis kebutuhan volume/tonase, spesifikasi kehalusan, jadwal kirim, atau pertanyaan untuk tim sales..." class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-sm text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">{{ old('notes') }}</textarea>
                        </div>

                        {{-- Live Quote Estimate Strip (Visible when variant with weight/price is selected) --}}
                        <div id="inqEstimateStrip" class="hidden items-center justify-between gap-3 py-2.5 px-3.5 sm:py-3 sm:px-4 rounded-xl sm:rounded-2xl bg-[#F7F5EE] border border-[#E0D8C8]">
                            <div>
                                <div class="text-[#5B6B60] text-[11px] sm:text-xs font-medium">Perkiraan total berat</div>
                                <div id="inqEstWeight" class="font-bold text-[#9A7120] text-sm sm:text-base">-</div>
                            </div>
                            <div class="text-right">
                                <div class="text-[#5B6B60] text-[11px] sm:text-xs font-medium">Estimasi awal (sebelum diskon grosir)</div>
                                <div id="inqEstPrice" class="font-bold text-[#1A3524] text-sm sm:text-base">-</div>
                            </div>
                        </div>

                        {{-- Single Unified Submit Button (Save to Database + Open WhatsApp) --}}
                        <div class="pt-2 border-t border-[#ECE5D8] space-y-2.5">
                            <button type="submit" id="contactSubmitWaBtn" class="btn-primary w-full text-xs sm:text-sm !py-3 sm:!py-3.5 cursor-pointer">
                                <span>Kirim &amp; Hubungi Tim Sales (WA)</span>
                                <span>→</span>
                            </button>
                            <p class="text-[11px] text-[#5B6B60] text-center leading-relaxed">
                                Otomatis tercatat di sistem dengan kode referensi resmi &amp; langsung terhubung ke WhatsApp Tim Sales.
                            </p>
                        </div>
                    </form>
                </div>

                {{-- Right: Direct Sales Contact Channels --}}
                <div class="lg:col-span-5 lg:sticky lg:top-24 space-y-3 sm:space-y-4">
                    <a href="https://wa.me/{{ $waNumberClean }}" target="_blank" rel="noopener" class="group card-lift bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 flex items-center gap-3.5 sm:gap-4 border border-[#E0D8C8] shadow-sm">
                        <span class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-[#1A3524] text-[#DFC89F] inline-flex items-center justify-center text-lg shrink-0 transition-transform duration-300 group-hover:scale-105">💬</span>
                        <div class="min-w-0 flex-1 space-y-0.5">
                            <div class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-[#5B6B60]">WhatsApp Tim Sales</div>
                            <div class="font-display text-lg sm:text-2xl text-[#1A3524] leading-tight">{{ $siteSettings['whatsapp_display'] }}</div>
                            <p class="hidden sm:block text-xs text-[#5B6B60] leading-relaxed">Respons cepat untuk negosiasi harga grosir, stok, dan jadwal pengiriman.</p>
                            <div class="text-[11px] sm:text-xs font-bold text-[#1A3524] pt-0.5 inline-flex items-center gap-1">
                                <span>Chat via WhatsApp</span>
                                <span class="inline-block transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">→</span>
                            </div>
                        </div>
                    </a>

                    <a href="mailto:{{ $siteSettings['email'] }}" class="group card-lift bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 flex items-center gap-3.5 sm:gap-4 border border-[#E0D8C8] shadow-sm">
                        <span class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-[#1A3524] text-[#DFC89F] inline-flex items-center justify-center text-lg shrink-0 transition-transform duration-300 group-hover:scale-105">✉️</span>
                        <div class="min-w-0 flex-1 space-y-0.5">
                            <div class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-[#5B6B60]">Email Resmi Penawaran</div>
                            <div class="font-display text-base sm:text-xl text-[#1A3524] break-all leading-tight">{{ $siteSettings['email'] }}</div>
                            <p class="hidden sm:block text-xs text-[#5B6B60] leading-relaxed">Untuk surat penawaran resmi B2B, dokumen COA/uji lab, dan kerja sama distribusi.</p>
                            <div class="text-[11px] sm:text-xs font-bold text-[#1A3524] pt-0.5 inline-flex items-center gap-1">
                                <span>Kirim Email</span>
                                <span class="inline-block transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">→</span>
                            </div>
                        </div>
                    </a>

                    <div class="group card-lift bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 flex items-start gap-3.5 sm:gap-4 border border-[#E0D8C8] shadow-sm">
                        <span class="w-11 h-11 sm:w-12 sm:h-12 rounded-2xl bg-[#1A3524] text-[#DFC89F] inline-flex items-center justify-center text-lg shrink-0 transition-transform duration-300 group-hover:scale-105">📍</span>
                        <div class="min-w-0 flex-1 space-y-1">
                            <div class="text-[10px] sm:text-xs font-bold uppercase tracking-wider text-[#5B6B60]">Alamat &amp; Jam Layanan</div>
                            <div class="font-semibold text-xs sm:text-sm text-[#1A3524] leading-relaxed">{{ $siteSettings['address'] }}</div>
                            <p class="text-[11px] sm:text-xs text-[#5B6B60] leading-relaxed">{{ $siteSettings['operational_hours'] }} · Pengiriman nasional &amp; siap ekspor.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Direct Product Order Shortcut Section --}}
            @if($products->isNotEmpty())
                <div class="bg-[#1A3524] text-[#F7F5EE] rounded-2xl sm:rounded-[2rem] p-4 sm:p-10 space-y-4 sm:space-y-6 shadow-xl">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4">
                        <div class="space-y-1">
                            <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.16em] text-[#DFC89F]">Pemesanan Langsung</span>
                            <h2 class="font-display text-xl sm:text-3xl text-white">Pesan Produk Sekarang</h2>
                            <p class="hidden sm:block text-sm text-[#F7F5EE]/75 max-w-xl">
                                Sudah menentukan varian kemasan? Pilih produk di bawah untuk langsung memesan di halaman produk.
                            </p>
                        </div>
                        <a href="{{ route('catalog') }}" class="hidden sm:inline-flex btn-sand text-xs sm:text-sm shrink-0">
                            Lihat Semua Produk →
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5 sm:gap-4">
                        @foreach($products as $prod)
                            @php $isActive = $prod->status === 'active'; @endphp
                            <a href="{{ route('product.show', $prod->slug) }}#pesan-produk" class="group bg-white/8 hover:bg-white/14 border border-white/15 rounded-xl sm:rounded-2xl p-3 sm:p-4 flex items-center gap-3 sm:gap-4 transition">
                                <div class="w-12 h-12 sm:w-16 sm:h-16 rounded-lg sm:rounded-xl bg-[#ECE5D8] overflow-hidden shrink-0 flex items-center justify-center">
                                    <img src="{{ $prod->main_image_url }}" alt="{{ $prod->name }}" loading="lazy" decoding="async" class="w-full h-full {{ str_ends_with($prod->main_image ?? '', '.png') ? 'object-contain p-1 sm:p-1.5' : 'object-cover' }}">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="font-display text-sm sm:text-lg text-white truncate">{{ $prod->name }}</div>
                                    <div class="text-[11px] sm:text-xs text-[#DFC89F] font-semibold mt-0.5">
                                        {{ $isActive ? 'Pesan langsung →' : 'Pre-order →' }}
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contactInquiryForm');
    if (!form) return;

    const products = JSON.parse(form.dataset.products || '[]');
    const waNumber = form.dataset.waNumber || '6282353391312';
    const productMap = Object.fromEntries(products.map((p) => [String(p.id), p]));

    const typeRadios = form.querySelectorAll('[data-inquiry-type]');
    const productSelect = document.getElementById('inqProduct');
    const variantSelect = document.getElementById('inqVariant');
    const variantWrap = document.getElementById('inqVariantWrap');
    const quoteFields = document.getElementById('inqQuoteFields');
    const qtyInput = document.getElementById('inqQty');
    const unitLabel = document.getElementById('inqUnitLabel');
    const moqBadge = document.getElementById('inqMoqBadge');
    const moqAlert = document.getElementById('inqMoqAlert');
    const moqAlertMsg = document.getElementById('inqMoqAlertMsg');
    const moqFixBtn = document.getElementById('inqMoqFixBtn');
    const cityLabel = document.getElementById('inqCityLabel');
    const cityInput = document.getElementById('inqCity');
    const notesLabel = document.getElementById('inqNotesLabel');
    const notesInput = document.getElementById('inqNotes');
    const productLabel = document.getElementById('inqProductLabel');
    const estStrip = document.getElementById('inqEstimateStrip');
    const estWeightEl = document.getElementById('inqEstWeight');
    const estPriceEl = document.getElementById('inqEstPrice');

    const getCurrentType = () => form.querySelector('[data-inquiry-type]:checked')?.value || 'penawaran';

    const getSelectedVariant = () => {
        const prod = productMap[String(productSelect?.value || '')];
        if (!prod) return null;
        return prod.variants.find((v) => String(v.id) === String(variantSelect?.value || '')) || null;
    };

    const syncMoqValidation = (autoBump = false) => {
        const type = getCurrentType();
        const variant = getSelectedVariant();
        if (type === 'pertanyaan' || !variant) {
            if (qtyInput) qtyInput.min = '1';
            moqBadge?.classList.add('hidden');
            moqAlert?.classList.add('hidden');
            return true;
        }

        const moq = Math.max(1, parseInt(variant.min_order_qty || '1', 10) || 1);
        const unit = variant.price_unit || 'unit';
        const moqLabel = variant.moq_label || `Min. ${moq} ${unit}`;

        if (qtyInput) {
            qtyInput.min = String(moq);
            const cur = parseInt(qtyInput.value || '0', 10) || 0;
            if (autoBump && cur < moq) {
                qtyInput.value = String(moq);
            }
        }
        if (moqBadge) {
            moqBadge.textContent = `MOQ: ${moqLabel}`;
            moqBadge.classList.remove('hidden');
        }

        const curQty = parseInt(qtyInput?.value || '0', 10) || 0;
        const meetsMoq = curQty >= moq;
        if (moqAlert && moqAlertMsg) {
            if (meetsMoq) {
                moqAlert.classList.add('hidden');
            } else {
                moqAlertMsg.textContent = `Di bawah MOQ (${moqLabel}).`;
                if (moqFixBtn) moqFixBtn.textContent = `Set ${moq} ${unit}`;
                moqAlert.classList.remove('hidden');
            }
        }
        return meetsMoq;
    };

    const syncEstimate = (autoBump = false) => {
        const type = getCurrentType();
        const variant = getSelectedVariant();
        syncMoqValidation(autoBump);
        const qty = Math.max(1, parseInt(qtyInput?.value || '1', 10));

        if (unitLabel) {
            unitLabel.textContent = variant?.price_unit || 'karung / unit';
        }

        if (!estStrip) return;
        if (type === 'pertanyaan' || !variant) {
            estStrip.classList.add('hidden');
            estStrip.classList.remove('flex');
            return;
        }

        estStrip.classList.remove('hidden');
        estStrip.classList.add('flex');
        const totalKg = variant.weight_kg ? Math.round(variant.weight_kg * qty) : null;
        if (estWeightEl) {
            estWeightEl.textContent = totalKg ? `${totalKg.toLocaleString('id-ID')} kg` : 'Sesuai kebutuhan';
        }
        if (estPriceEl) {
            estPriceEl.textContent = variant.price
                ? 'Rp ' + (variant.price * qty).toLocaleString('id-ID')
                : 'Penawaran khusus tim sales';
        }
    };

    const populateVariants = (preselectId = '') => {
        if (!variantSelect) return;
        const prod = productMap[String(productSelect?.value || '')];
        variantSelect.innerHTML = '';

        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = prod ? 'Semua kemasan / konsultasi dengan sales' : 'Sesuai rekomendasi tim sales';
        variantSelect.appendChild(defaultOpt);

        if (prod && Array.isArray(prod.variants)) {
            prod.variants.forEach((v) => {
                const opt = document.createElement('option');
                opt.value = String(v.id);
                const moqShort = v.min_order_qty > 1 ? ` · Min. ${v.min_order_qty} ${v.price_unit}` : '';
                opt.textContent = v.price ? `${v.name} (${v.formatted_price}${moqShort})` : `${v.name}${moqShort}`;
                if (preselectId && String(v.id) === String(preselectId)) {
                    opt.selected = true;
                }
                variantSelect.appendChild(opt);
            });
        }

        syncEstimate(true);
    };

    const syncTypeUI = () => {
        const type = getCurrentType();
        const isQuestion = type === 'pertanyaan';

        quoteFields?.classList.toggle('hidden', isQuestion);
        variantWrap?.classList.toggle('hidden', isQuestion);

        if (productLabel) {
            productLabel.textContent = isQuestion ? 'Topik / Produk Terkait (Opsional)' : 'Produk yang Diminta';
        }
        if (cityLabel) {
            cityLabel.textContent = isQuestion
                ? 'Alamat / Kota (Opsional)'
                : 'Alamat Lengkap / Kota Tujuan';
        }
        if (cityInput) {
            cityInput.placeholder = isQuestion
                ? 'Contoh: Banjarmasin, Surabaya, atau Pontianak'
                : 'Contoh: Jl. ..., Banjarmasin, Surabaya, atau Pontianak (untuk estimasi ongkir)';
        }
        if (notesLabel) {
            notesLabel.textContent = isQuestion
                ? 'Pertanyaan untuk Tim Sales'
                : 'Detail Permintaan Penawaran Harga';
        }
        if (notesInput) {
            notesInput.placeholder = isQuestion
                ? 'Tulis pertanyaan Anda seputar produk, spesifikasi lab, kerja sama distributor, atau pengiriman...'
                : 'Tulis kebutuhan volume/tonase, spesifikasi kehalusan, jadwal kirim, atau permintaan harga grosir/B2B...';
        }

        syncEstimate();
    };

    typeRadios.forEach((r) => r.addEventListener('change', syncTypeUI));
    productSelect?.addEventListener('change', () => populateVariants());
    variantSelect?.addEventListener('change', () => syncEstimate(true));
    qtyInput?.addEventListener('input', () => syncEstimate(false));
    moqFixBtn?.addEventListener('click', () => {
        const variant = getSelectedVariant();
        if (qtyInput && variant) {
            qtyInput.value = String(Math.max(1, parseInt(variant.min_order_qty || '1', 10) || 1));
            syncEstimate(false);
            qtyInput.focus();
        }
    });

    populateVariants(variantSelect?.dataset.oldVariant || '');
    syncTypeUI();

    // AJAX Submit + Open WhatsApp Sales
    const waSubmitBtn = document.getElementById('contactSubmitWaBtn');
    const ajaxErrorBox = document.getElementById('contactAjaxError');
    const ajaxBox = document.getElementById('contactAjaxSuccess');
    const ajaxMsg = document.getElementById('contactAjaxMsg');
    const ajaxCode = document.getElementById('contactAjaxCode');
    const ajaxWaLink = document.getElementById('contactAjaxWaLink');
    const copyCodeBtn = document.getElementById('contactCopyCodeBtn');

    copyCodeBtn?.addEventListener('click', async () => {
        const codeText = ajaxCode?.dataset.code || '';
        if (!codeText) return;
        try {
            await navigator.clipboard.writeText(codeText);
            copyCodeBtn.textContent = 'Tersalin ✓';
            setTimeout(() => { copyCodeBtn.textContent = 'Salin Kode'; }, 1800);
        } catch {
            // Ignore clipboard errors
        }
    });

    const buildFallbackWaUrl = () => {
        const type = getCurrentType();
        const name = (document.getElementById('inqName')?.value || '').trim();
        const company = (document.getElementById('inqCompany')?.value || '').trim();
        const prod = productMap[String(productSelect?.value || '')];
        const variant = getSelectedVariant();
        const qty = Math.max(1, parseInt(qtyInput?.value || '1', 10));
        const city = (document.getElementById('inqCity')?.value || '').trim();
        const notes = (notesInput?.value || '').trim();

        const intent = type === 'pertanyaan'
            ? 'Saya ingin menghubungi tim sales'
            : 'Saya ingin meminta penawaran harga';

        const lines = [
            `Halo Tim Sales PT Borneo Island, saya ${name}${company ? ` (${company})` : ''}.`,
            `${intent}${prod ? ` untuk ${prod.name}` : ''}.`,
        ];
        if (variant && type !== 'pertanyaan') lines.push(`Kemasan: ${variant.name}`);
        if (type !== 'pertanyaan') lines.push(`Estimasi Jumlah: ${qty} ${variant?.price_unit || 'unit'}`);
        if (city) lines.push(`Alamat / Kota Tujuan: ${city}`);
        if (notes) lines.push(`Detail: ${notes}`);

        return `https://wa.me/${waNumber}?text=${encodeURIComponent(lines.join('\n'))}`;
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        ajaxErrorBox?.classList.add('hidden');
        if (!syncMoqValidation(false)) {
            moqAlert?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            qtyInput?.focus();
            return;
        }
        if (!form.reportValidity()) return;

        const fallbackWa = buildFallbackWaUrl();
        const originalHtml = waSubmitBtn?.innerHTML || '';
        if (waSubmitBtn) {
            waSubmitBtn.disabled = true;
            waSubmitBtn.textContent = 'Menyimpan & menyiapkan WhatsApp...';
        }

        try {
            const resp = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: new FormData(form),
            });

            if (resp.ok) {
                const json = await resp.json();
                const finalWa = json.whatsapp_url || fallbackWa;
                if (ajaxMsg) ajaxMsg.textContent = '✓ ' + json.message;
                if (ajaxCode && json.inquiry_code) {
                    ajaxCode.textContent = 'Kode: ' + json.inquiry_code;
                    ajaxCode.dataset.code = json.inquiry_code;
                }
                if (ajaxWaLink) ajaxWaLink.href = finalWa;
                ajaxBox?.classList.remove('hidden');
                ajaxBox?.classList.add('flex');
                ajaxBox?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                window.open(finalWa, '_blank', 'noopener');
            } else if (resp.status === 422) {
                const errJson = await resp.json().catch(() => ({}));
                const firstErr = Object.values(errJson.errors || {}).flat()[0] || errJson.message || 'Mohon periksa kembali isian formulir Anda.';
                if (ajaxErrorBox) {
                    ajaxErrorBox.textContent = '⚠ ' + firstErr;
                    ajaxErrorBox.classList.remove('hidden');
                    ajaxErrorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                syncMoqValidation(false);
            } else {
                window.open(fallbackWa, '_blank', 'noopener');
            }
        } catch {
            window.open(fallbackWa, '_blank', 'noopener');
        } finally {
            if (waSubmitBtn) {
                waSubmitBtn.disabled = false;
                waSubmitBtn.innerHTML = originalHtml;
            }
        }
    });
});
</script>
@endpush

@extends('layouts.app')

@section('title', $product->name . ' — ' . $siteSettings['company_name'])
@section('meta_description', $product->short_description)

@section('content')
    @php
        $gallery = collect();
        if ($product->images->isNotEmpty()) {
            foreach ($product->images as $img) {
                $gallery->push(['url' => $img->url, 'caption' => $img->caption ?: $product->name, 'isPng' => str_ends_with($img->image_path, '.png')]);
            }
        } else {
            $gallery->push(['url' => $product->main_image_url, 'caption' => $product->name, 'isPng' => str_ends_with($product->main_image ?? '', '.png')]);
        }

        $defaultVariant = $product->variants->firstWhere('id', (int) ($selectedVariantId ?? 0))
            ?? $product->variants->firstWhere('is_default', true)
            ?? $product->variants->first();
        $waNumberClean = preg_replace('/\D+/', '', (string) $siteSettings['whatsapp_number']);
        $isActiveProduct = $product->status === 'active';
        $defaultMoq = $defaultVariant?->effective_min_order_qty ?? 1;
        $initialQty = max($defaultMoq, (int) old('quantity', $prefillQty ?? $defaultMoq));
        $variantsPayload = $product->variants->map(fn($v) => [
            'id' => $v->id,
            'name' => $v->name,
            'size_label' => $v->size_label,
            'grain_type' => $v->grain_type ?? 'Standar',
            'packaging_type' => $v->packaging_type ?? 'Kemasan Resmi',
            'weight_kg' => $v->weight_kg,
            'formatted_price' => $v->formatted_price,
            'price' => $v->price,
            'price_unit' => $v->price_unit,
            'min_order_qty' => $v->effective_min_order_qty,
            'min_order_kg' => $v->min_order_total_kg,
            'moq_label' => $v->formatted_moq,
            'stock_label' => $v->stock_status_label,
            'sku' => $v->sku,
        ])->values();

        $allNavSwitch = $otherProducts->prepend($product)->sortBy('sort_order')->values();
        $theme = $product->theme_config;
    @endphp

    <div style="background: {{ $theme['page_gradient'] }}; background-size: 100% 100%; background-repeat: no-repeat;">
    {{-- Top Spacer & Compact Quick Product Switcher --}}
    <section class="relative pt-24 sm:pt-32 pb-4 sm:pb-8 overflow-hidden">
        <div class="absolute inset-0 -z-10 pointer-events-none">
            <img src="{{ $theme['hero_bg'] }}" alt="" class="w-full h-full object-cover object-center opacity-35 scale-105">
            <div class="absolute inset-0" style="background: {{ $theme['hero_tint'] }};"></div>
            <div class="absolute inset-x-0 bottom-0 h-20 sm:h-28" style="background: linear-gradient(to top, {{ $theme['page_bg'] }}, transparent);"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="flex flex-wrap items-center justify-between gap-2.5 mb-3.5 sm:mb-5">
                <div class="flex items-center gap-2.5 min-w-0">
                    <a
                        href="{{ route('catalog') }}"
                        data-spa-link
                        data-spa-prefetch
                        class="inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-1.5 rounded-full bg-white/95 hover:bg-[#1A3524] text-[#1A3524] hover:text-white border border-[#E0D8C8] text-xs font-bold shadow-xs transition active:scale-95 shrink-0"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg>
                        <span>Kembali</span>
                    </a>
                    <nav class="text-[11px] sm:text-xs font-semibold text-[#5B6B60] flex items-center gap-1.5 min-w-0" aria-label="Breadcrumb">
                        <a href="{{ route('home') }}" data-spa-link class="hidden sm:inline hover:text-[#1A3524] shrink-0">Beranda</a>
                        <span class="hidden sm:inline">/</span>
                        <a href="{{ route('catalog') }}" data-spa-link class="hover:text-[#1A3524] shrink-0">Produk</a>
                        <span>/</span>
                        <span class="text-[#1A3524] truncate">{{ $product->name }}</span>
                    </nav>
                </div>
                <h2 class="hidden lg:block font-display text-xl text-[#1A3524] shrink-0">Pilih Produk Lainnya</h2>
            </div>

            {{-- Single-Row Pill Switcher on Mobile, Full 3-Col Cards on Tablet/Desktop (Zero-Refresh SPA Swap) --}}
            <div id="productSwitchStrip" class="relative flex overflow-x-auto no-scrollbar gap-2 -mx-4 px-4 pb-1 sm:mx-0 sm:px-0 sm:pb-0 sm:grid sm:grid-cols-3 sm:gap-4">
                @foreach($allNavSwitch as $item)
                    @php $isCurrent = $item->id === $product->id; @endphp
                    <a
                        href="{{ route('product.show', $item->slug) }}"
                        data-spa-link
                        @if($isCurrent) data-switch-active="1" @else data-spa-prefetch @endif
                        class="group shrink-0 flex items-center gap-2 sm:gap-4 py-1.5 pl-1.5 pr-3 sm:p-3.5 rounded-full sm:rounded-2xl border transition {{ $isCurrent ? 'bg-[#1A3524] text-[#F7F5EE] sm:bg-white sm:text-[#1A3524] border-2 border-[#1A3524] shadow-sm sm:shadow-md' : 'bg-white/85 sm:bg-white/75 border-[#E0D8C8] text-[#1A3524] hover:border-[#1A3524]/50 hover:bg-white' }}"
                    >
                        <div class="w-7 h-7 sm:w-16 sm:h-16 rounded-full sm:rounded-xl bg-[#ECE5D8] overflow-hidden shrink-0 flex items-center justify-center">
                            <img src="{{ $item->main_image_url }}" alt="{{ $item->name }}" class="w-full h-full {{ str_ends_with($item->main_image ?? '', '.png') ? 'object-contain p-0.5 sm:p-1.5' : 'object-cover' }}">
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-sans sm:font-display text-xs sm:text-base font-bold sm:font-medium truncate {{ $isCurrent ? 'text-[#F7F5EE] sm:text-[#1A3524]' : 'text-[#1A3524]' }}">{{ $item->name }}</div>
                            <div class="hidden sm:block text-[11px] text-[#5B6B60] truncate mt-0.5">
                                {{ $item->variants->pluck('size_label')->unique()->take(3)->implode(', ') ?: 'Kemasan Fleksibel' }}
                            </div>
                            <div class="hidden sm:block text-[11px] font-bold mt-1 {{ $isCurrent ? 'text-[#1A3524]' : 'text-[#5B6B60] group-hover:text-[#1A3524]' }}">
                                {{ $isCurrent ? '● Sedang dilihat' : 'Lihat detail →' }}
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Main 2-Column Product Hero & Interactive Variant Detail --}}
    <section
        id="detail-produk"
        data-product-detail
        data-product-slug="{{ $product->slug }}"
        data-product-name="{{ $product->name }}"
        data-wa-number="{{ $waNumberClean }}"
        data-variants='@json($variantsPayload)'
        class="pb-10 sm:pb-18"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-10 lg:gap-12 items-start">
                {{-- Left: Interactive Photo Gallery --}}
                <div class="lg:col-span-6 space-y-2.5 sm:space-y-4 lg:sticky lg:top-24">
                    <div class="relative aspect-[4/3] rounded-2xl sm:rounded-[2rem] border border-[#E0D8C8] overflow-hidden group shadow-md" style="background: {{ $theme['card_stage_bg'] }};">
                        <img
                            id="mainGalleryImg"
                            src="{{ $gallery->first()['url'] }}"
                            alt="{{ $gallery->first()['caption'] }}"
                            class="w-full h-full {{ $gallery->first()['isPng'] ? 'object-contain p-5 sm:p-8' : 'object-cover' }} transition-all duration-300"
                        >
                        <div class="absolute top-3 left-3 sm:top-4 sm:left-4">
                            <span class="px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-full text-[11px] sm:text-xs font-bold shadow-sm" style="background-color: {{ $theme['accent_badge_bg'] }}; color: {{ $theme['accent_badge_text'] }};">
                                {{ $theme['icon'] }} {{ $product->badge_text ?: $product->status_label }}
                            </span>
                        </div>
                        <div class="absolute inset-x-3 bottom-3 sm:inset-x-4 sm:bottom-4 flex items-center justify-between gap-2">
                            <span id="mainGalleryCaption" class="px-3 py-1 rounded-full bg-white/90 backdrop-blur text-[11px] sm:text-xs font-semibold text-[#1A3524] shadow-sm truncate max-w-[68%]">
                                {{ $gallery->first()['caption'] }}
                            </span>
                            <button type="button" id="openLightboxBtn" class="shrink-0 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-full bg-[#1A3524]/90 text-white text-[11px] sm:text-xs font-semibold hover:bg-[#1A3524] transition cursor-pointer">
                                Perbesar ⤢
                            </button>
                        </div>
                    </div>

                    {{-- Thumbnails --}}
                    @if($gallery->count() > 1)
                        <div class="flex overflow-x-auto no-scrollbar gap-2 sm:grid sm:grid-cols-5 sm:gap-3">
                            @foreach($gallery as $gIdx => $g)
                                <button
                                    type="button"
                                    data-gallery-thumb
                                    data-img-url="{{ $g['url'] }}"
                                    data-img-caption="{{ $g['caption'] }}"
                                    data-img-png="{{ $g['isPng'] ? '1' : '0' }}"
                                    class="w-15 h-15 sm:w-auto sm:h-auto shrink-0 aspect-square rounded-xl sm:rounded-2xl overflow-hidden bg-[#ECE5D8]/70 border-2 transition cursor-pointer {{ $gIdx === 0 ? 'border-[#1A3524] ring-2 ring-[#1A3524]/15' : 'border-transparent hover:border-[#1A3524]/40' }}"
                                >
                                    <img src="{{ $g['url'] }}" alt="{{ $g['caption'] }}" class="w-full h-full {{ $g['isPng'] ? 'object-contain p-1 sm:p-1.5' : 'object-cover' }}">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Right: Product Info, Inline Direct Order Card & Spec Table --}}
                <div class="lg:col-span-6 space-y-5 sm:space-y-6">
                    <div class="space-y-1.5 sm:space-y-3">
                        <div class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.14em] text-[#9A7120]">{{ $product->category }}</div>
                        <h1 class="font-display text-2xl sm:text-5xl text-[#1A3524] leading-[1.1] sm:leading-[1.08]">{{ $product->name }}</h1>
                        <p class="text-xs sm:text-base text-[#45564B] leading-relaxed">{{ $product->short_description }}</p>
                    </div>

                    {{-- Direct Order Card (Relocated Right Into Product Hero) --}}
                    <div id="pesan-produk" class="scroll-mt-24 space-y-3">
                        @if(session('success'))
                            <div class="p-3.5 sm:p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 space-y-2.5">
                                <div class="text-xs sm:text-sm font-semibold">✓ {{ session('success') }}</div>
                                <div class="flex flex-wrap items-center gap-2">
                                    @if(session('inquiry_code'))
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-white border border-emerald-200 text-xs font-mono font-bold text-[#1A3524]">
                                            Kode: {{ session('inquiry_code') }}
                                        </span>
                                    @endif
                                    @if(session('tracking_url'))
                                        <a href="{{ session('tracking_url') }}" class="btn-outline text-[11px] sm:text-xs !py-1.5 !px-3.5">
                                            📍 Lacak Pesanan →
                                        </a>
                                    @endif
                                    @if(session('whatsapp_url'))
                                        <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener" class="btn-primary text-[11px] sm:text-xs !py-1.5 !px-3.5">
                                            Buka WhatsApp →
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="p-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm space-y-1">
                                @foreach($errors->all() as $err)
                                    <div>• {{ $err }}</div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Dynamic AJAX Validation Error Box --}}
                        <div id="orderAjaxError" class="hidden p-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm font-medium" role="alert"></div>

                        {{-- Dynamic AJAX Confirmation Box --}}
                        <div id="orderAjaxSuccess" class="hidden p-3.5 sm:p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 flex-col gap-2.5">
                            <div class="space-y-1">
                                <div class="font-bold text-xs sm:text-sm" id="orderAjaxMsg"></div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span id="orderAjaxCode" class="px-2.5 py-0.5 rounded-full bg-white border border-emerald-200 font-mono text-xs font-bold text-[#1A3524]"></span>
                                    <button type="button" id="orderCopyCodeBtn" class="text-[11px] font-bold text-emerald-800 underline underline-offset-2 cursor-pointer">Salin Kode</button>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <a id="orderAjaxTrackLink" href="{{ route('tracking.index') }}" class="btn-outline text-[11px] sm:text-xs !py-1.5 !px-3.5">📍 Lacak Pesanan →</a>
                                <a id="orderAjaxWaLink" href="#" target="_blank" rel="noopener" class="btn-primary text-[11px] sm:text-xs !py-1.5 !px-3.5">Buka WhatsApp →</a>
                            </div>
                        </div>

                        <form id="productOrderForm" action="{{ route('inquiry.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="type" value="pesanan">
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div class="bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-6 shadow-sm space-y-3.5 sm:space-y-4">
                                {{-- Compact Card Header --}}
                                <div class="flex items-start justify-between gap-2 pb-3 border-b border-[#ECE5D8]">
                                    <div class="min-w-0">
                                        <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[#9A7120]">Pemesanan Langsung</span>
                                        <h2 class="font-display text-lg sm:text-2xl text-[#1A3524] leading-snug mt-0.5">
                                            {{ $isActiveProduct ? 'Pesan Produk Ini' : 'Pre-Order Produk Ini' }}
                                        </h2>
                                    </div>
                                    <div class="text-right shrink-0 space-y-0.5">
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] sm:text-[11px] font-bold {{ $isActiveProduct ? 'bg-[#1A3524] text-[#DFC89F]' : 'bg-[#DFC89F] text-[#1A3524]' }}">
                                            {{ $isActiveProduct ? 'Siap Kirim' : 'Pre-Order' }}
                                        </span>
                                        @if($defaultVariant?->sku)
                                            <div id="pdSku" class="text-[10px] font-mono text-[#5B6B60]">{{ $defaultVariant->sku }}</div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Variant & Quantity --}}
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                    <div class="sm:col-span-7">
                                        <label for="orderVariant" class="block text-xs font-bold text-[#1A3524] mb-1">Kemasan / Varian</label>
                                        @if($product->variants->isNotEmpty())
                                            <select id="orderVariant" name="product_variant_id" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-xs sm:text-sm font-semibold text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                                                @foreach($product->variants as $v)
                                                    <option value="{{ $v->id }}" @selected(old('product_variant_id', $defaultVariant?->id) == $v->id)>
                                                        {{ $v->size_label }}{{ $v->grain_type ? ' · ' . $v->grain_type : '' }}{{ $v->price ? ' (' . $v->formatted_price . ')' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="flex items-center justify-between gap-2 mt-1 text-[10.5px] sm:text-[11px]">
                                                <span id="pdVariantMeta" class="text-[#5B6B60] truncate">{{ $defaultVariant?->packaging_type }} · {{ $defaultVariant?->formatted_moq }}</span>
                                                <span id="pdStock" class="font-semibold text-[#28603C] shrink-0">● {{ $defaultVariant?->stock_status_label }}</span>
                                            </div>
                                        @else
                                            <input type="text" value="Standar / Sesuai Kebutuhan" disabled class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-xs sm:text-sm font-semibold text-[#5B6B60]">
                                        @endif
                                    </div>
                                    <div class="sm:col-span-5">
                                        <label for="orderQty" class="block text-xs font-bold text-[#1A3524] mb-1">Jumlah (<span id="orderUnitLabel">{{ $defaultVariant?->price_unit ?? 'unit' }}</span>)</label>
                                        <div id="orderQtyWrap" class="flex items-center rounded-xl bg-[#F7F5EE]/70 border border-[#E0D8C8] overflow-hidden focus-within:bg-white focus-within:border-[#1A3524] transition">
                                            <button type="button" id="orderQtyMinus" aria-label="Kurangi jumlah" class="w-10 h-[40px] flex items-center justify-center text-base font-bold text-[#1A3524] hover:bg-[#ECE5D8] transition cursor-pointer disabled:opacity-35 disabled:cursor-not-allowed">−</button>
                                            <input id="orderQty" name="quantity" type="number" min="{{ $defaultMoq }}" value="{{ $initialQty }}" class="w-full text-center py-2 bg-transparent text-sm font-bold text-[#1A3524] focus:outline-none">
                                            <button type="button" id="orderQtyPlus" aria-label="Tambah jumlah" class="w-10 h-[40px] flex items-center justify-center text-base font-bold text-[#1A3524] hover:bg-[#ECE5D8] transition cursor-pointer">+</button>
                                        </div>
                                    </div>
                                </div>

                                {{-- Minimum Order Quantity (MOQ) Policy Strip & Quick-Qty Presets --}}
                                @if($product->variants->isNotEmpty())
                                    <div id="orderMoqBar" class="rounded-xl bg-[#FAF6EC] border border-[#E6D7B7] px-3 py-2.5 space-y-2">
                                        <div class="flex flex-wrap items-center justify-between gap-2 text-[11px]">
                                            <div class="flex items-center gap-1.5 text-[#1A3524] min-w-0">
                                                <span class="px-1.5 py-0.5 rounded bg-[#1A3524] text-[#DFC89F] text-[9.5px] font-bold tracking-wider uppercase shrink-0">MOQ</span>
                                                <span id="orderMoqText" class="font-bold text-[#1A3524] truncate">{{ $defaultVariant?->formatted_moq }}</span>
                                            </div>
                                            <span id="orderMoqStatus" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100/80 text-emerald-900 text-[10px] font-bold shrink-0">
                                                ✓ Memenuhi MOQ
                                            </span>
                                        </div>

                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="text-[10px] text-[#5B6B60] font-medium">Pilih cepat:</span>
                                            <div id="orderMoqPresets" class="flex flex-wrap items-center gap-1.5"></div>
                                        </div>

                                        <div id="orderMoqAlert" class="hidden rounded-lg bg-amber-50 border border-amber-300/90 px-2.5 py-2 flex flex-wrap items-center justify-between gap-2 text-[11px] text-amber-950">
                                            <span id="orderMoqAlertMsg" class="font-medium leading-snug"></span>
                                            <button type="button" id="orderMoqFixBtn" class="px-2.5 py-1 rounded-full bg-[#1A3524] hover:bg-[#13281B] text-[#DFC89F] text-[10.5px] font-bold transition cursor-pointer shrink-0">
                                                Sesuaikan MOQ
                                            </button>
                                        </div>
                                    </div>
                                @endif

                                {{-- Essential Buyer Details --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label for="orderName" class="block text-xs font-bold text-[#1A3524] mb-1">Nama Lengkap *</label>
                                        <input id="orderName" name="customer_name" type="text" required value="{{ old('customer_name') }}" placeholder="Contoh: Budi Santoso" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-sm text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                                    </div>
                                    <div>
                                        <label for="orderContact" class="block text-xs font-bold text-[#1A3524] mb-1">No. WhatsApp / Telepon *</label>
                                        <input id="orderContact" name="contact" type="text" required value="{{ old('contact') }}" placeholder="Contoh: 0812xxxxxxxx" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-sm text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                                    </div>
                                </div>

                                {{-- Address + 1-Click GPS --}}
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <label for="orderCity" class="block text-xs font-bold text-[#1A3524]">Kota / Alamat Tujuan</label>
                                        <button
                                            type="button"
                                            id="orderDetectLocationBtn"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#1A3524] hover:bg-[#13281B] text-[#DFC89F] text-[10.5px] sm:text-[11px] font-bold transition active:scale-95 cursor-pointer"
                                        >
                                            <span aria-hidden="true">📍</span>
                                            <span id="orderDetectLocationLabel">Lacak Lokasi Saya</span>
                                        </button>
                                    </div>
                                    <textarea id="orderCity" name="destination_city" rows="2" maxlength="2000" placeholder="Tulis alamat lengkap pengiriman atau klik Lacak Lokasi Saya..." class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-xs sm:text-sm text-[#1A3524] leading-relaxed focus:bg-white focus:outline-none focus:border-[#1A3524]">{{ old('destination_city') }}</textarea>
                                    <input id="orderDestLat" name="destination_lat" type="hidden" value="{{ old('destination_lat') }}">
                                    <input id="orderDestLng" name="destination_lng" type="hidden" value="{{ old('destination_lng') }}">
                                    <p id="orderLocationStatus" class="hidden text-[11px] font-semibold text-emerald-800"></p>
                                </div>

                                {{-- Collapsible Optional Details (Keeps Hero Card Compact on Both Mobile & Desktop) --}}
                                <button
                                    type="button"
                                    data-mobile-toggle="orderOptionalFields"
                                    data-label-closed="+ Tambah perusahaan, kegunaan & catatan (opsional)"
                                    data-label-open="− Sembunyikan kolom opsional"
                                    aria-expanded="false"
                                    class="w-full py-2 px-3 rounded-xl bg-[#F7F5EE] hover:bg-[#ECE5D8]/70 border border-dashed border-[#CBBFA8] text-[11px] font-bold text-[#1A3524] flex items-center justify-center gap-1.5 transition cursor-pointer"
                                >
                                    <span data-toggle-label>+ Tambah perusahaan, kegunaan &amp; catatan (opsional)</span>
                                    <svg class="w-3.5 h-3.5 mobile-toggle-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/></svg>
                                </button>

                                <div id="orderOptionalFields" class="hidden space-y-3">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label for="orderCompany" class="block text-xs font-bold text-[#1A3524] mb-1">Perusahaan / Kelompok Tani</label>
                                            <input id="orderCompany" name="company_name" type="text" value="{{ old('company_name') }}" placeholder="Contoh: Kelompok Tani Makmur" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-xs sm:text-sm text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                                        </div>
                                        <div>
                                            <label for="orderEmail" class="block text-xs font-bold text-[#1A3524] mb-1">Email</label>
                                            <input id="orderEmail" name="email" type="email" value="{{ old('email') }}" placeholder="Contoh: nama@email.com" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-xs sm:text-sm text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="orderSector" class="block text-xs font-bold text-[#1A3524] mb-1">Kegunaan</label>
                                        <select id="orderSector" name="usage_sector" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-xs sm:text-sm text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">
                                            @foreach(['Pertanian', 'Perkebunan', 'Petshop & Cat Litter', 'Energi & Briket Biomassa', 'Perikanan & Organik', 'Peternakan', 'Toko & Kelompok Tani', 'Produk Olahan', 'Bahan Bangunan', 'Lainnya'] as $sec)
                                                <option value="{{ $sec }}" @selected(old('usage_sector', 'Pertanian') === $sec)>{{ $sec }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label for="orderNotes" class="block text-xs font-bold text-[#1A3524] mb-1">Catatan Pesanan</label>
                                        <textarea id="orderNotes" name="notes" rows="2" placeholder="Jadwal pengiriman atau catatan tambahan..." class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE]/70 border border-[#E0D8C8] text-xs sm:text-sm text-[#1A3524] focus:bg-white focus:outline-none focus:border-[#1A3524]">{{ old('notes') }}</textarea>
                                    </div>
                                </div>

                                {{-- Total & Order Action Buttons --}}
                                <div class="pt-3 border-t border-[#ECE5D8] space-y-2.5">
                                    <div class="flex items-center justify-between gap-3 py-2.5 px-3.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8]">
                                        <div>
                                            <div class="text-[#5B6B60] text-[10.5px] sm:text-xs font-medium">Total berat</div>
                                            <div id="orderTotalWeight" class="font-bold text-[#9A7120] text-sm sm:text-base">-</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-[#5B6B60] text-[10.5px] sm:text-xs font-medium">Estimasi harga</div>
                                            <div id="orderEstPrice" class="font-bold text-[#1A3524] text-sm sm:text-lg">-</div>
                                        </div>
                                    </div>

                                    <button type="submit" id="orderSaveAndWaBtn" class="btn-primary w-full text-xs sm:text-sm !py-3 sm:!py-3.5 !px-5 cursor-pointer">
                                        <span>Pesan via WhatsApp</span>
                                        <span>→</span>
                                    </button>

                                    <p class="text-[11px] text-[#5B6B60] text-center leading-relaxed">
                                        Pesanan otomatis tercatat di sistem dengan kode lacak &amp; langsung dilanjutkan ke WhatsApp.
                                    </p>
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- Crisp Editorial Spec Table (Top 4 Visible on Mobile + Expandable Rest) --}}
                    @php
                        $allSpecRows = collect(array_filter([
                            ['Komposisi', $product->composition],
                            ['Bentuk / Varian', $product->grain_options],
                            ['Kadar Air', $product->moisture_content],
                            ['Grade', $product->grade],
                            ['Warna', $product->color],
                            ['Kemasan', $product->variants->pluck('size_label')->unique()->implode(', ')],
                            ['Minimal Order', $product->min_order],
                            ['Asal', $product->origin],
                        ], fn ($row) => filled($row[1])));

                        foreach ($product->specifications ?? [] as $sp) {
                            if (!empty($sp['label']) && !empty($sp['value'])) {
                                $allSpecRows->push([$sp['label'], $sp['value']]);
                            }
                        }

                        $primarySpecs = $allSpecRows->take(4);
                        $extraSpecs = $allSpecRows->slice(4);
                    @endphp

                    <div class="pt-1 sm:pt-2">
                        <h2 class="font-display text-xl sm:text-2xl text-[#1A3524] mb-2.5 sm:mb-3">Spesifikasi & Kandungan</h2>
                        <div class="border-t-2 border-[#1A3524] divide-y divide-[#E0D8C8] text-xs sm:text-sm">
                            @foreach($primarySpecs as [$label, $val])
                                <div class="py-2.5 sm:py-3 grid grid-cols-12 gap-2.5 sm:gap-3">
                                    <div class="col-span-5 sm:col-span-4 font-bold text-[#1A3524]">{{ $label }}</div>
                                    <div class="col-span-7 sm:col-span-8 text-[#45564B]">{{ $val }}</div>
                                </div>
                            @endforeach
                        </div>

                        @if($extraSpecs->isNotEmpty() || $product->description)
                            <div id="pdMoreSpecs" class="hidden sm:block">
                                @if($extraSpecs->isNotEmpty())
                                    <div class="border-t border-[#E0D8C8] divide-y divide-[#E0D8C8] text-xs sm:text-sm">
                                        @foreach($extraSpecs as [$label, $val])
                                            <div class="py-2.5 sm:py-3 grid grid-cols-12 gap-2.5 sm:gap-3">
                                                <div class="col-span-5 sm:col-span-4 font-bold text-[#1A3524]">{{ $label }}</div>
                                                <div class="col-span-7 sm:col-span-8 text-[#45564B]">{{ $val }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @if($product->description)
                                    <div class="text-xs sm:text-sm text-[#45564B] leading-relaxed space-y-2.5 pt-3 sm:pt-4">
                                        @foreach(preg_split("/\r\n|\n|\r/", trim($product->description)) as $para)
                                            @if(filled($para))
                                                <p>{{ $para }}</p>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <button
                                type="button"
                                data-mobile-toggle="pdMoreSpecs"
                                data-label-closed="Lihat spesifikasi & deskripsi lengkap"
                                data-label-open="Tutup detail spesifikasi"
                                aria-expanded="false"
                                class="sm:hidden mt-3 w-full py-2.5 px-4 rounded-xl bg-white/80 border border-[#E0D8C8] text-xs font-bold text-[#1A3524] flex items-center justify-center gap-1.5 cursor-pointer"
                            >
                                <span data-toggle-label>Lihat spesifikasi &amp; deskripsi lengkap</span>
                                <svg class="w-3.5 h-3.5 mobile-toggle-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/></svg>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Keunggulan 2x2 Compact Grid on Mobile, 4-Column Editorial Band on Desktop --}}
    @if(!empty($product->advantages))
        <section class="py-12 sm:py-20" style="background: linear-gradient(to bottom, {{ $theme['page_bg'] }} 0%, {{ $theme['stone_bg'] }} 14%, {{ $theme['stone_bg'] }} 86%, {{ $theme['page_bg'] }} 100%);">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <h2 class="reveal font-display text-2xl sm:text-4xl text-[#1A3524] mb-5 sm:mb-10">Keunggulan Produk</h2>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-7">
                    @foreach($product->advantages as $i => $adv)
                        <div class="reveal delay-{{ min($i + 1, 4) }} bg-white/90 rounded-2xl p-3.5 border border-[#E0D8C8] sm:bg-transparent sm:rounded-none sm:border-0 sm:border-t-2 sm:border-[#1A3524] sm:p-0 sm:pt-5 space-y-1 sm:space-y-2">
                            <h3 class="font-sans font-bold text-xs sm:text-base text-[#1A3524] leading-snug">{{ $adv['title'] }}</h3>
                            <p class="text-[11px] sm:text-sm text-[#45564B] leading-relaxed">{{ $adv['description'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Bukti Mutu & Penggunaan Side-by-Side (Swipeable Applications on Mobile) --}}
    <section class="py-10 sm:py-22" style="background-color: {{ $theme['page_bg'] }};">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 sm:gap-10">
                {{-- Penggunaan (Shown First on Mobile via order, Right on Desktop) --}}
                <div class="lg:col-span-7 lg:order-2 reveal-right space-y-3.5 sm:space-y-5">
                    <div class="flex items-end justify-between gap-2">
                        <h2 class="font-display text-2xl sm:text-4xl text-[#1A3524]">Aplikasi &amp; Penggunaan</h2>
                        <span class="sm:hidden text-[11px] font-semibold text-[#5B6B60] shrink-0">Geser →</span>
                    </div>
                    <div class="flex overflow-x-auto snap-x snap-mandatory no-scrollbar gap-2.5 -mx-4 px-4 pb-1 sm:mx-0 sm:px-0 sm:pb-0 sm:grid sm:grid-cols-2 sm:gap-4">
                        @foreach($product->applications ?? [] as $app)
                            <div class="snap-start shrink-0 w-[76%] sm:w-auto bg-white rounded-2xl border border-[#E0D8C8] p-4 sm:p-5 hover:border-[#1A3524]/50 transition space-y-1 sm:space-y-1.5">
                                <h3 class="font-sans font-bold text-sm sm:text-base text-[#1A3524]">{{ $app['sector'] }}</h3>
                                <p class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed">{{ $app['description'] }}</p>
                                @if(!empty($app['note']))
                                    <p class="text-[10px] sm:text-[11px] text-[#9A7120] pt-0.5">{{ $app['note'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Bukti Mutu --}}
                <div class="lg:col-span-5 lg:order-1 reveal-left space-y-3.5 sm:space-y-5">
                    <h2 class="font-display text-2xl sm:text-4xl text-[#1A3524]">Bukti Mutu &amp; Kualitas</h2>
                    <div class="bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-7">
                        <div class="pb-3 sm:pb-5 space-y-1">
                            <h3 class="font-sans font-bold text-xs sm:text-sm text-[#1A3524]">Hasil Uji Laboratorium</h3>
                            <p class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed">{{ $product->lab_test_info ?: 'Tersedia atas permintaan resmi kepada tim sales.' }}</p>
                        </div>

                        <div id="pdQualityMore" class="hidden sm:block border-t border-[#ECE5D8] divide-y divide-[#ECE5D8]">
                            <div class="py-3 sm:py-5 space-y-1">
                                <h3 class="font-sans font-bold text-xs sm:text-sm text-[#1A3524]">Sertifikasi &amp; Kontrol Mutu</h3>
                                <p class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed">{{ $product->certification_info ?: 'Standar kontrol mutu Grade A PT Borneo Island.' }}</p>
                            </div>
                            <div class="pt-3 sm:pt-5 space-y-1">
                                <h3 class="font-sans font-bold text-xs sm:text-sm text-[#1A3524]">Masa Simpan</h3>
                                <p class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed">{{ $product->shelf_life ?: 'Simpan di tempat kering dan tertutup rapat.' }}</p>
                            </div>
                        </div>

                        <button
                            type="button"
                            data-mobile-toggle="pdQualityMore"
                            data-label-closed="Lihat sertifikasi & masa simpan"
                            data-label-open="Ringkas bukti mutu"
                            aria-expanded="false"
                            class="sm:hidden mt-2 w-full py-2 px-3 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-bold text-[#1A3524] flex items-center justify-center gap-1.5 cursor-pointer"
                        >
                            <span data-toggle-label>Lihat sertifikasi &amp; masa simpan</span>
                            <svg class="w-3.5 h-3.5 mobile-toggle-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PRIMARY PLACEMENT: INLINE VIDEO TUTORIAL PEMAKAIAN + 4 LANGKAH (NO POPUP + FULLSCREEN) --}}
    @php
        $pdVideoItem = [[
            'id' => $product->id,
            'title' => $product->video_title ?: 'Tutorial Pemakaian ' . $product->name,
            'subtitle' => $product->video_description ?: 'Ikuti langkah praktis pemakaian ' . $product->name . '.',
            'category' => 'Tutorial Produk',
            'duration_label' => '4 Langkah',
            'video_file_url' => $product->video_file_url ?? ($allVideos->first()?->video_file_url ?? ''),
            'embed_url' => $product->video_embed_url ?? ($allVideos->first()?->embed_url ?? ''),
            'thumbnail_url' => $product->video_thumbnail_url,
            'steps' => array_values($product->usage_steps ?? []),
        ]];
    @endphp
    <section
        id="panduan-pemakaian"
        data-inline-video-theater
        data-inline-videos='@json($pdVideoItem)'
        data-iv-step-active-class="bg-white/18 ring-1 ring-[#DFC89F]/55"
        class="relative py-10 sm:py-24 text-[#F7F5EE] overflow-hidden"
        style="background-color: {{ $theme['deep_bg'] }};"
    >
        <div class="absolute inset-0 -z-0 pointer-events-none">
            <img src="{{ $theme['band_bg'] }}" alt="" loading="lazy" decoding="async" class="w-full h-full object-cover object-center opacity-25">
            <div class="absolute inset-0" style="background: {{ $theme['deep_overlay'] }};"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-8 space-y-6 sm:space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-10 items-center">
                <div class="lg:col-span-5 reveal-left space-y-2.5 sm:space-y-5">
                    <span class="inline-block text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#DFC89F]">Video Tutorial &amp; Panduan</span>
                    <h2 class="font-display text-2xl sm:text-4xl text-white leading-tight">
                        {{ $product->video_title ?: 'Tutorial Pemakaian ' . $product->name }}
                    </h2>
                    <p class="text-xs sm:text-base text-[#F7F5EE]/80 leading-relaxed line-clamp-3 sm:line-clamp-none">
                        {{ $product->video_description ?: 'Ikuti langkah praktis penebaran dan pengapuran agar manfaat kalsium karbonat alami bekerja maksimal bagi lahan Anda.' }}
                    </p>
                    <button
                        type="button"
                        data-iv-play-trigger
                        data-iv-label-play="▶ Putar Video Tutorial"
                        data-iv-label-stop="⏹ Kembali ke Sampul"
                        class="hidden sm:inline-flex btn-sand text-sm cursor-pointer"
                    >
                        ▶ Putar Video Tutorial
                    </button>
                </div>

                <div class="lg:col-span-7 reveal-right">
                    <div
                        data-iv-stage
                        class="home-video-stage group relative w-full min-h-[228px] sm:min-h-0 aspect-[16/10] sm:aspect-video rounded-2xl sm:rounded-3xl overflow-hidden border border-white/20 shadow-2xl bg-[#0D1E14]"
                    >
                        {{-- Always-Accessible Fullscreen Toggle --}}
                        <button
                            type="button"
                            data-iv-fs-btn
                            aria-label="Perbesar video layar penuh"
                            class="absolute top-2.5 right-2.5 sm:top-4 sm:right-4 z-30 inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-full bg-black/55 hover:bg-[#DFC89F] text-white hover:text-[#13281B] backdrop-blur-md border border-white/20 text-[10px] sm:text-xs font-bold transition cursor-pointer"
                        >
                            <svg data-iv-fs-expand class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
                            <svg data-iv-fs-exit class="hidden w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 4v5H4M15 4v5h5M9 20v-5H4M15 20v-5h5"/></svg>
                            <span data-iv-fs-label>Full</span>
                        </button>

                        {{-- Cover Preview (Click to Play Directly Inline — No Popup) --}}
                        <div
                            data-iv-cover
                            role="button"
                            tabindex="0"
                            aria-label="Putar tutorial pemakaian langsung di sini"
                            class="relative w-full h-full text-left cursor-pointer select-none"
                        >
                            <img data-iv-thumb src="{{ $product->video_thumbnail_url }}" alt="Thumbnail video tutorial" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#13281B]/85 via-[#13281B]/30 to-transparent"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="w-14 h-14 sm:w-20 sm:h-20 rounded-full bg-[#DFC89F] text-[#13281B] flex items-center justify-center shadow-2xl group-hover:scale-110 transition">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 ml-0.5 sm:ml-1 fill-current" viewBox="0 0 24 24"><path d="M8 5.14v14l11-7-11-7z"/></svg>
                                </span>
                            </div>
                            <div class="absolute bottom-3 left-3 right-3 sm:bottom-5 sm:left-5 sm:right-5 flex items-center justify-between text-[11px] sm:text-xs text-white/90">
                                <span class="font-semibold truncate">Ketuk untuk putar langsung di sini</span>
                                <span class="shrink-0 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full bg-white/15 backdrop-blur">4 Langkah</span>
                            </div>
                        </div>

                        {{-- Inline Player Container --}}
                        <div data-iv-player class="hidden absolute inset-0 z-20 w-full h-full bg-[#0D1E14]"></div>
                    </div>
                </div>
            </div>

            {{-- 4 Numbered Usage Steps (Clickable to Jump Inline Video Step) --}}
            @if(!empty($product->usage_steps))
                <div class="rounded-2xl bg-white/8 border border-white/15 divide-y divide-white/10 sm:bg-transparent sm:border-0 sm:divide-y-0 sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-5 pt-0 sm:pt-4">
                    @foreach($product->usage_steps as $i => $step)
                        <div data-iv-step-row="{{ $i }}" class="reveal delay-{{ min($i + 1, 4) }} flex items-start gap-3 p-3.5 sm:block sm:bg-white/8 sm:border sm:border-white/15 sm:rounded-3xl sm:p-6 sm:space-y-3 cursor-pointer hover:bg-white/14 transition">
                            <span class="inline-flex items-center justify-center w-7 h-7 sm:w-10 sm:h-10 rounded-full bg-[#DFC89F] text-[#13281B] font-bold text-xs sm:text-sm shrink-0 mt-0.5 sm:mt-0">
                                {{ $step['step'] }}
                            </span>
                            <div class="min-w-0">
                                <h3 class="font-display text-base sm:text-xl text-white leading-snug">{{ $step['title'] }}</h3>
                                <p class="text-[11px] sm:text-sm text-[#F7F5EE]/75 leading-relaxed mt-0.5">{{ $step['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Contextual Calculator or Derivatives Section --}}
    @if($product->slug === 'bubuk-cangkang-kerang')
        <section class="py-8 sm:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                @include('partials.dosage-calculator', ['calcId' => 'productDetailCalc', 'calcProductSlug' => $product->slug])
            </div>
        </section>
    @elseif($product->slug === 'bonggol-jagung-kering')
        <section class="py-8 sm:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div class="bg-white rounded-2xl sm:rounded-[2rem] border border-[#E0D8C8] p-4 sm:p-10 space-y-5 sm:space-y-7 shadow-md">
                    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-3 sm:gap-4 border-b border-[#ECE5D8] pb-4 sm:pb-6">
                        <div class="space-y-1.5 sm:space-y-2 max-w-2xl">
                            <span class="inline-flex items-center gap-1.5 text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] px-2.5 sm:px-3 py-1 rounded-full bg-[#F2E5C9] text-[#5C3B14]">
                                🌽 Potensi Pengolahan Bahan Baku
                            </span>
                            <h2 class="font-display text-xl sm:text-4xl text-[#1A3524] leading-tight">
                                Dapat Diolah Menjadi 3 Produk Bernilai Tinggi
                            </h2>
                            <p class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed">
                                Produk yang kami jual adalah bahan baku <strong class="text-[#1A3524]">Bonggol Jagung Kering Alami</strong> siap olah menjadi 3 produk turunan berikut:
                            </p>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <a href="#pesan-produk" class="btn-primary text-xs sm:text-sm !py-2.5 sm:!py-3 !px-4 sm:!px-6 shrink-0">
                                Pesan Bahan Baku →
                            </a>
                            <span class="md:hidden text-[11px] font-semibold text-[#5B6B60]">Geser →</span>
                        </div>
                    </div>

                    <div class="flex overflow-x-auto snap-x snap-mandatory no-scrollbar gap-3 -mx-4 px-4 pb-1 md:mx-0 md:px-0 md:pb-0 md:grid md:grid-cols-3 md:gap-6">
                        {{-- Potensi Olahan 1: Bubuk Bonggol Jagung --}}
                        <article class="snap-start shrink-0 w-[80%] sm:w-[60%] md:w-auto group rounded-2xl sm:rounded-3xl bg-[#FAF5E8] border border-[#E6D6B5] overflow-hidden flex flex-col justify-between card-lift">
                            <div>
                                <div class="relative aspect-[16/10] sm:aspect-[4/3] overflow-hidden bg-[#F2E5C9]">
                                    <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/bonggol-jagung-utama.jpg') }}" alt="Contoh Olahan Bubuk Bonggol Jagung" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    <span class="absolute top-2.5 left-2.5 sm:top-3 sm:left-3 px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full text-[10px] sm:text-[11px] font-bold bg-[#5C3B14] text-[#F7DFAC] shadow-sm">
                                        Potensi Olahan 01
                                    </span>
                                </div>
                                <div class="p-4 sm:p-5 space-y-1.5 sm:space-y-2">
                                    <h3 class="font-display text-lg sm:text-2xl text-[#1A3524]">Bubuk Bonggol Jagung</h3>
                                    <p class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed">
                                        Digiling halus/sedang menghasilkan bubuk kaya selulosa untuk <strong class="text-[#1A3524]">pakan ternak, media jamur tiram, kompos, &amp; absorben industri</strong>.
                                    </p>
                                </div>
                            </div>
                            <div class="px-4 sm:px-5 pb-4 sm:pb-5 pt-1">
                                <span class="inline-block text-[10px] sm:text-[11px] font-bold text-[#9A6619]">Peternakan · Media Jamur · Industri</span>
                            </div>
                        </article>

                        {{-- Potensi Olahan 2: Briket Bonggol Jagung --}}
                        <article class="snap-start shrink-0 w-[80%] sm:w-[60%] md:w-auto group rounded-2xl sm:rounded-3xl bg-[#FAF5E8] border border-[#E6D6B5] overflow-hidden flex flex-col justify-between card-lift">
                            <div>
                                <div class="relative aspect-[16/10] sm:aspect-[4/3] overflow-hidden bg-[#F2E5C9]">
                                    <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/bonggol-jagung-briket.jpg') }}" alt="Contoh Olahan Briket Bonggol Jagung" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    <span class="absolute top-2.5 left-2.5 sm:top-3 sm:left-3 px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full text-[10px] sm:text-[11px] font-bold bg-[#5C3B14] text-[#F7DFAC] shadow-sm">
                                        Potensi Olahan 02
                                    </span>
                                </div>
                                <div class="p-4 sm:p-5 space-y-1.5 sm:space-y-2">
                                    <h3 class="font-display text-lg sm:text-2xl text-[#1A3524]">Briket Bonggol Jagung</h3>
                                    <p class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed">
                                        Melalui pengarangan &amp; pencetakan padat menjadi <strong class="text-[#1A3524]">briket energi biomassa berbara stabil dan minim asap</strong> untuk BBQ hingga industri.
                                    </p>
                                </div>
                            </div>
                            <div class="px-4 sm:px-5 pb-4 sm:pb-5 pt-1">
                                <span class="inline-block text-[10px] sm:text-[11px] font-bold text-[#9A6619]">Energi Biomassa · Kuliner BBQ · Ekspor</span>
                            </div>
                        </article>

                        {{-- Potensi Olahan 3: Cat Litter Bonggol Jagung --}}
                        <article class="snap-start shrink-0 w-[80%] sm:w-[60%] md:w-auto group rounded-2xl sm:rounded-3xl bg-[#FAF5E8] border border-[#E6D6B5] overflow-hidden flex flex-col justify-between card-lift">
                            <div>
                                <div class="relative aspect-[16/10] sm:aspect-[4/3] overflow-hidden bg-[#F2E5C9]">
                                    <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/bonggol-jagung-catlitter.jpg') }}" alt="Contoh Olahan Cat Litter Bonggol Jagung" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                    <span class="absolute top-2.5 left-2.5 sm:top-3 sm:left-3 px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full text-[10px] sm:text-[11px] font-bold bg-[#5C3B14] text-[#F7DFAC] shadow-sm">
                                        Potensi Olahan 03
                                    </span>
                                </div>
                                <div class="p-4 sm:p-5 space-y-1.5 sm:space-y-2">
                                    <h3 class="font-display text-lg sm:text-2xl text-[#1A3524]">Cat Litter (Pasir Kucing)</h3>
                                    <p class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed">
                                        Struktur berpori alami ideal diproses menjadi <strong class="text-[#1A3524]">cat litter 100% organik &amp; biodegradable</strong> yang cepat serap bau &amp; minim debu.
                                    </p>
                                </div>
                            </div>
                            <div class="px-4 sm:px-5 pb-4 sm:pb-5 pt-1">
                                <span class="inline-block text-[10px] sm:text-[11px] font-bold text-[#9A6619]">Pet Care · Petshop · Brand OEM</span>
                            </div>
                        </article>
                    </div>

                    <div class="rounded-xl sm:rounded-2xl bg-[#FAF5E8] border border-[#E6D6B5] px-4 py-3 text-[11px] sm:text-xs text-[#5C3B14] flex items-start sm:items-center gap-2">
                        <span class="font-bold shrink-0">ℹ Info:</span>
                        <span>Dijual dalam bentuk <strong>bahan baku Bonggol Jagung Kering</strong> (1 kg – Jumbo Bag / curah) untuk kebutuhan pengolahan Anda.</span>
                    </div>
                </div>
            </div>
        </section>
    @else
        <section class="py-8 sm:py-14">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div class="bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 sm:gap-5 shadow-sm">
                    <div class="space-y-1 sm:space-y-1.5 max-w-2xl">
                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] text-[#9A7120]">Spesifikasi Khusus &amp; Partai Besar</span>
                        <h3 class="font-display text-xl sm:text-3xl text-[#1A3524]">Butuh Kehalusan Mesh atau Kemasan Custom?</h3>
                        <p class="text-xs sm:text-sm text-[#5B6B60]">Melayani penyesuaian mesh bubuk daun pisang kering, sampel 1 kg, hingga pasokan rutin industri.</p>
                    </div>
                    <a href="#pesan-produk" class="btn-primary text-xs sm:text-sm !py-2.5 sm:!py-3 shrink-0">Pesan Sampel &amp; Custom →</a>
                </div>
            </div>
        </section>
    @endif

    {{-- Product Reviews Preview (Swipeable on Mobile) --}}
    @if($product->reviews->isNotEmpty())
        <section class="pb-6 sm:pb-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-4 sm:space-y-6">
                <div class="flex items-end justify-between gap-3">
                    <div>
                        <span class="text-[10px] sm:text-xs font-bold uppercase tracking-[0.14em] text-[#9A7120]">Pengalaman Pembeli</span>
                        <h2 class="font-display text-xl sm:text-3xl text-[#1A3524] mt-0.5">Ulasan Pembeli</h2>
                    </div>
                    <a href="{{ route('reviews.index') }}" class="text-[11px] sm:text-xs font-bold text-[#1A3524] underline underline-offset-4 shrink-0">Semua Ulasan →</a>
                </div>
                <div class="flex overflow-x-auto snap-x snap-mandatory no-scrollbar gap-3 -mx-4 px-4 pb-1 md:mx-0 md:px-0 md:grid md:grid-cols-3 md:gap-5">
                    @foreach($product->reviews->take(3) as $rev)
                        <div class="snap-start shrink-0 w-[82%] sm:w-[60%] md:w-auto bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-6 space-y-2.5 sm:space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[#C99D44] text-xs sm:text-sm">{{ str_repeat('★', $rev->rating) }}</span>
                                <span class="text-[10px] sm:text-[11px] font-semibold px-2 py-0.5 rounded-full bg-[#ECE5D8] text-[#1A3524] truncate">{{ $rev->sector }}</span>
                            </div>
                            <p class="text-xs sm:text-sm text-[#1A2E21] leading-relaxed line-clamp-4 sm:line-clamp-none">“{{ $rev->comment }}”</p>
                            <div class="pt-2.5 sm:pt-3 border-t border-[#ECE5D8] text-xs">
                                <div class="font-bold text-[#1A3524]">{{ $rev->customer_name }}</div>
                                <div class="text-[11px] text-[#5B6B60] truncate">{{ $rev->business_or_city }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.cta-banner')
    </div>

    {{-- Simple Image Lightbox Modal --}}
    <div id="imageLightbox" class="hidden fixed inset-0 z-[75] bg-black/90 backdrop-blur-sm flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <button type="button" id="closeLightboxBtn" class="absolute top-4 right-4 sm:top-5 sm:right-5 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/15 hover:bg-white text-white hover:text-[#1A3524] flex items-center justify-center text-lg sm:text-xl transition cursor-pointer">✕</button>
        <div class="max-w-4xl w-full text-center space-y-3">
            <img id="lightboxImg" src="" alt="" class="max-h-[80vh] mx-auto rounded-2xl object-contain bg-white/5">
            <p id="lightboxCaption" class="text-xs sm:text-sm text-white/85 font-medium"></p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 0. Auto-scroll top horizontal product pill strip so active product glides cleanly into view on mobile
    const switchStrip = document.getElementById('productSwitchStrip');
    const activeSwitchPill = switchStrip?.querySelector('[data-switch-active="1"]');
    if (switchStrip && activeSwitchPill && switchStrip.scrollWidth > switchStrip.clientWidth) {
        const prevLeft = Number(window.__prevProductSwitchScrollLeft);
        if (Number.isFinite(prevLeft) && prevLeft >= 0) {
            switchStrip.scrollLeft = prevLeft;
            delete window.__prevProductSwitchScrollLeft;
        }
        requestAnimationFrame(() => {
            const maxScroll = Math.max(0, switchStrip.scrollWidth - switchStrip.clientWidth);
            const targetLeft = activeSwitchPill.offsetLeft - (switchStrip.clientWidth - activeSwitchPill.offsetWidth) / 2;
            switchStrip.scrollTo({
                left: Math.max(0, Math.min(targetLeft, maxScroll)),
                behavior: 'smooth',
            });
        });
    }

    // 1. Interactive Gallery Switcher + Lightbox
    const mainImg = document.getElementById('mainGalleryImg');
    const mainCaption = document.getElementById('mainGalleryCaption');
    const thumbs = document.querySelectorAll('[data-gallery-thumb]');
    const lightbox = document.getElementById('imageLightbox');
    const lbImg = document.getElementById('lightboxImg');
    const lbCaption = document.getElementById('lightboxCaption');

    thumbs.forEach((btn) => {
        btn.addEventListener('click', () => {
            const url = btn.dataset.imgUrl;
            const cap = btn.dataset.imgCaption;
            const isPng = btn.dataset.imgPng === '1';

            mainImg.style.opacity = '0.3';
            setTimeout(() => {
                mainImg.src = url;
                mainImg.alt = cap;
                mainImg.className = `w-full h-full ${isPng ? 'object-contain p-5 sm:p-8' : 'object-cover'} transition-all duration-300`;
                mainImg.style.opacity = '1';
                if (mainCaption) mainCaption.textContent = cap;
            }, 120);

            thumbs.forEach((t) => {
                t.className = t === btn
                    ? 'w-15 h-15 sm:w-auto sm:h-auto shrink-0 aspect-square rounded-xl sm:rounded-2xl overflow-hidden bg-[#ECE5D8]/70 border-2 transition cursor-pointer border-[#1A3524] ring-2 ring-[#1A3524]/15'
                    : 'w-15 h-15 sm:w-auto sm:h-auto shrink-0 aspect-square rounded-xl sm:rounded-2xl overflow-hidden bg-[#ECE5D8]/70 border-2 transition cursor-pointer border-transparent hover:border-[#1A3524]/40';
            });
        });
    });

    document.getElementById('openLightboxBtn')?.addEventListener('click', () => {
        lbImg.src = mainImg.src;
        lbCaption.textContent = mainCaption?.textContent || '';
        lightbox.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    });

    const closeLb = () => {
        lightbox?.classList.add('hidden');
        document.body.style.overflow = '';
    };
    document.getElementById('closeLightboxBtn')?.addEventListener('click', closeLb);
    lightbox?.addEventListener('click', (e) => { if (e.target === lightbox) closeLb(); });

    // 2. Interactive Variant Switcher + Direct Order Form Sync
    const root = document.querySelector('[data-product-detail]');
    const orderForm = document.getElementById('productOrderForm');

    if (root) {
        const variants = JSON.parse(root.dataset.variants || '[]');
        const map = Object.fromEntries(variants.map((v) => [String(v.id), v]));
        const productName = root.dataset.productName || 'Produk';
        const waNumber = root.dataset.waNumber || '6282353391312';

        const vBtns = root.querySelectorAll('[data-pd-variant]');
        const skuEl = document.getElementById('pdSku');
        const nameEl = document.getElementById('pdVariantName');
        const metaEl = document.getElementById('pdVariantMeta');
        const priceEl = document.getElementById('pdPrice');
        const stockEl = document.getElementById('pdStock');

        const orderVariantEl = document.getElementById('orderVariant');
        const orderUnitLabel = document.getElementById('orderUnitLabel');
        const orderQtyWrap = document.getElementById('orderQtyWrap');
        const orderQtyEl = document.getElementById('orderQty');
        const orderQtyMinus = document.getElementById('orderQtyMinus');
        const orderQtyPlus = document.getElementById('orderQtyPlus');
        const orderMoqText = document.getElementById('orderMoqText');
        const orderMoqStatus = document.getElementById('orderMoqStatus');
        const orderMoqPresets = document.getElementById('orderMoqPresets');
        const orderMoqAlert = document.getElementById('orderMoqAlert');
        const orderMoqAlertMsg = document.getElementById('orderMoqAlertMsg');
        const orderMoqFixBtn = document.getElementById('orderMoqFixBtn');
        const orderNameEl = document.getElementById('orderName');
        const orderCompanyEl = document.getElementById('orderCompany');
        const orderSectorEl = document.getElementById('orderSector');
        const orderCityEl = document.getElementById('orderCity');
        const orderNotesEl = document.getElementById('orderNotes');

        const weightEl = document.getElementById('orderTotalWeight');
        const estPriceEl = document.getElementById('orderEstPrice');
        let lastVariantMoq = null;

        const getSelectedVariant = () => {
            if (orderVariantEl && orderVariantEl.value && map[String(orderVariantEl.value)]) {
                return map[String(orderVariantEl.value)];
            }
            return variants[0] || null;
        };

        const getCurrentMoq = () => {
            const v = getSelectedVariant();
            return Math.max(1, parseInt(v?.min_order_qty || '1', 10) || 1);
        };

        const renderMoqPresets = (v) => {
            if (!orderMoqPresets || !v) return;
            const moq = Math.max(1, parseInt(v.min_order_qty || '1', 10) || 1);
            const unit = v.price_unit || 'unit';
            const values = Array.from(new Set([moq, moq * 2, moq * 5]));
            const curQty = parseInt(orderQtyEl?.value || '0', 10) || 0;

            orderMoqPresets.innerHTML = '';
            values.forEach((val, idx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                const isSelected = curQty === val;
                btn.className = isSelected
                    ? 'px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-[#1A3524] text-[#DFC89F] border border-[#1A3524] transition cursor-pointer'
                    : 'px-2.5 py-0.5 rounded-full text-[10.5px] font-semibold bg-white text-[#1A3524] border border-[#DFC89F] hover:border-[#1A3524] transition cursor-pointer';
                btn.textContent = idx === 0 ? `MOQ (${val})` : `${val} ${unit}`;
                btn.addEventListener('click', () => {
                    if (orderQtyEl) {
                        orderQtyEl.value = String(val);
                        buildOrderMessage();
                    }
                });
                orderMoqPresets.appendChild(btn);
            });
        };

        const syncMoqGuard = () => {
            const v = getSelectedVariant();
            const moq = getCurrentMoq();
            const unit = v?.price_unit || 'unit';
            const rawQty = parseInt(orderQtyEl?.value || '0', 10);
            const qty = Number.isFinite(rawQty) ? rawQty : 0;
            const meetsMoq = qty >= moq;

            if (orderQtyMinus) {
                orderQtyMinus.disabled = qty <= moq;
            }
            if (orderQtyWrap) {
                orderQtyWrap.classList.toggle('border-amber-500', !meetsMoq);
                orderQtyWrap.classList.toggle('border-[#E0D8C8]', meetsMoq);
            }
            if (orderMoqStatus) {
                if (meetsMoq) {
                    orderMoqStatus.textContent = '✓ Memenuhi MOQ';
                    orderMoqStatus.className = 'inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100/80 text-emerald-900 text-[10px] font-bold shrink-0';
                } else {
                    orderMoqStatus.textContent = `⚠ Min. ${moq} ${unit}`;
                    orderMoqStatus.className = 'inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-bold shrink-0';
                }
            }
            if (orderMoqAlert && orderMoqAlertMsg) {
                if (meetsMoq) {
                    orderMoqAlert.classList.add('hidden');
                } else {
                    const moqLabel = v?.moq_label || `Min. ${moq} ${unit}`;
                    orderMoqAlertMsg.textContent = `Jumlah di bawah batas minimum (${moqLabel}).`;
                    if (orderMoqFixBtn) orderMoqFixBtn.textContent = `Set ke ${moq} ${unit}`;
                    orderMoqAlert.classList.remove('hidden');
                }
            }
            if (v) renderMoqPresets(v);
            return meetsMoq;
        };

        const applyVariantUI = (variantId, syncSelect = true, adjustQtyToMoq = true) => {
            const v = map[String(variantId)];
            if (!v) return;
            const moq = Math.max(1, parseInt(v.min_order_qty || '1', 10) || 1);
            const moqLabel = v.moq_label || `Min. ${moq} ${v.price_unit || 'unit'}`;

            vBtns.forEach((b) => {
                b.className = String(b.dataset.pdVariant) === String(v.id)
                    ? 'text-left p-2.5 sm:p-3 rounded-xl sm:rounded-2xl border transition cursor-pointer border-2 border-[#1A3524] bg-[#1A3524] text-[#F7F5EE] shadow-sm'
                    : 'text-left p-2.5 sm:p-3 rounded-xl sm:rounded-2xl border transition cursor-pointer border-[#E0D8C8] bg-[#F7F5EE] text-[#1A3524] hover:border-[#1A3524]';
            });

            if (skuEl) skuEl.textContent = v.sku || '';
            if (nameEl) nameEl.textContent = v.name;
            if (metaEl) metaEl.textContent = `${v.packaging_type} · ${moqLabel}`;
            if (priceEl) priceEl.textContent = v.formatted_price;
            if (stockEl) stockEl.textContent = '● ' + v.stock_label;
            if (orderUnitLabel) orderUnitLabel.textContent = v.price_unit || 'unit';
            if (orderMoqText) orderMoqText.textContent = moqLabel;

            if (orderQtyEl) {
                orderQtyEl.min = String(moq);
                const curQty = parseInt(orderQtyEl.value || '0', 10) || 0;
                if (adjustQtyToMoq && (curQty < moq || (lastVariantMoq !== null && curQty === lastVariantMoq))) {
                    orderQtyEl.value = String(moq);
                }
            }
            lastVariantMoq = moq;

            if (syncSelect && orderVariantEl && String(orderVariantEl.value) !== String(v.id)) {
                orderVariantEl.value = String(v.id);
            }
        };

        const buildOrderMessage = () => {
            const variant = getSelectedVariant();
            const moq = getCurrentMoq();
            const rawQty = parseInt(orderQtyEl?.value || String(moq), 10);
            const qty = Math.max(1, Number.isFinite(rawQty) ? rawQty : moq);
            const name = (orderNameEl?.value || '').trim() || '[nama Anda]';
            const company = (orderCompanyEl?.value || '').trim();
            const city = (orderCityEl?.value || '').trim() || '[kota tujuan]';
            const notes = (orderNotesEl?.value || '').trim();
            const unit = variant?.price_unit || 'unit';

            syncMoqGuard();

            const totalKg = variant && variant.weight_kg ? Math.round(variant.weight_kg * qty) : null;
            if (weightEl) {
                weightEl.textContent = totalKg ? `${totalKg.toLocaleString('id-ID')} kg` : 'Sesuai pesanan';
            }

            let estPriceLine = null;
            if (estPriceEl) {
                if (variant && variant.price) {
                    const formattedTotal = 'Rp ' + (variant.price * qty).toLocaleString('id-ID');
                    estPriceEl.textContent = formattedTotal;
                    estPriceLine = `Estimasi Total: ${formattedTotal}`;
                } else {
                    estPriceEl.textContent = 'Konfirmasi via WA';
                }
            }

            const lines = [
                `Halo PT Borneo Island, saya ${name}${company ? ` (${company})` : ''}.`,
                `Saya ingin memesan ${productName}.`,
                `Kemasan: ${variant ? variant.name : 'Sesuai kebutuhan'}`,
                `Jumlah: ${qty} ${unit}${totalKg ? ` (Perkiraan: ${totalKg.toLocaleString('id-ID')} kg)` : ''}`,
            ];
            if (estPriceLine) lines.push(estPriceLine);
            if (orderSectorEl?.value) lines.push(`Kegunaan: ${orderSectorEl.value}`);
            lines.push(`Kirim ke: ${city}`);
            if (notes) lines.push(`Catatan: ${notes}`);

            return lines.join('\n');
        };

        vBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                applyVariantUI(btn.dataset.pdVariant, true, true);
                buildOrderMessage();
            });
        });

        orderVariantEl?.addEventListener('change', () => {
            applyVariantUI(orderVariantEl.value, false, true);
            buildOrderMessage();
        });

        orderQtyMinus?.addEventListener('click', () => {
            const moq = getCurrentMoq();
            const cur = parseInt(orderQtyEl.value || String(moq), 10) || moq;
            orderQtyEl.value = String(Math.max(moq, cur - 1));
            buildOrderMessage();
        });

        orderQtyPlus?.addEventListener('click', () => {
            const moq = getCurrentMoq();
            const cur = parseInt(orderQtyEl.value || String(moq), 10) || 0;
            orderQtyEl.value = String(Math.max(moq, cur + 1));
            buildOrderMessage();
        });

        orderMoqFixBtn?.addEventListener('click', () => {
            if (orderQtyEl) {
                orderQtyEl.value = String(getCurrentMoq());
                buildOrderMessage();
                orderQtyEl.focus();
            }
        });

        [orderQtyEl, orderNameEl, orderCompanyEl, orderSectorEl, orderCityEl, orderNotesEl].forEach((el) => {
            el?.addEventListener('input', buildOrderMessage);
            el?.addEventListener('change', buildOrderMessage);
        });

        // Allow Dosage Calculator on this same page to apply directly into the Order Form (respecting MOQ)
        const detailCalc = document.getElementById('productDetailCalc');
        if (detailCalc && orderForm) {
            const calcCta = detailCalc.querySelector('[data-out-cta]');
            calcCta?.addEventListener('click', (e) => {
                e.preventDefault();
                const url = new URL(calcCta.href, window.location.origin);
                const qtyParam = parseInt(url.searchParams.get('qty') || '1', 10);
                const kgParam = parseInt(url.searchParams.get('pack_kg') || '0', 10);
                let targetMoq = getCurrentMoq();
                if (kgParam > 0 && variants.length > 0) {
                    const matched = variants.find((v) => Math.round(v.weight_kg) === kgParam);
                    if (matched) {
                        applyVariantUI(matched.id, true, false);
                        targetMoq = Math.max(1, parseInt(matched.min_order_qty || '1', 10) || 1);
                    }
                }
                if (orderQtyEl && qtyParam > 0) {
                    orderQtyEl.value = String(Math.max(targetMoq, qtyParam));
                }
                buildOrderMessage();
                document.getElementById('pesan-produk')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                setTimeout(() => orderNameEl?.focus(), 450);
            });
        }

        // Initial render
        if (orderVariantEl?.value) {
            applyVariantUI(orderVariantEl.value, false, true);
        }
        buildOrderMessage();

        // 1-Click GPS Buyer Location Detector (Zero-weight Native Geolocation + Nominatim Reverse Geocode)
        const detectLocBtn = document.getElementById('orderDetectLocationBtn');
        const detectLocLabel = document.getElementById('orderDetectLocationLabel');
        const destLatEl = document.getElementById('orderDestLat');
        const destLngEl = document.getElementById('orderDestLng');
        const locStatusEl = document.getElementById('orderLocationStatus');

        detectLocBtn?.addEventListener('click', () => {
            if (!('geolocation' in navigator)) {
                if (locStatusEl) {
                    locStatusEl.textContent = 'Browser tidak mendukung deteksi GPS. Silakan ketik alamat manual.';
                    locStatusEl.className = 'text-[11px] font-semibold text-amber-700';
                }
                return;
            }

            detectLocBtn.disabled = true;
            if (detectLocLabel) detectLocLabel.textContent = 'Mendeteksi lokasi...';
            if (locStatusEl) {
                locStatusEl.textContent = 'Mengambil koordinat GPS Anda...';
                locStatusEl.className = 'text-[11px] font-medium text-[#5B6B60]';
            }

            navigator.geolocation.getCurrentPosition(
                async (pos) => {
                    const lat = pos.coords.latitude.toFixed(6);
                    const lng = pos.coords.longitude.toFixed(6);
                    if (destLatEl) destLatEl.value = lat;
                    if (destLngEl) destLngEl.value = lng;

                    let readableAddress = `Koordinat (${lat}, ${lng})`;
                    try {
                        const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&accept-language=id`, {
                            headers: { 'Accept': 'application/json' },
                        });
                        if (res.ok) {
                            const data = await res.json();
                            const addr = data.address || {};
                            const parts = [
                                addr.road || addr.suburb || addr.village,
                                addr.city || addr.town || addr.county || addr.municipality,
                                addr.state,
                            ].filter(Boolean);
                            if (parts.length > 0) {
                                readableAddress = parts.join(', ');
                            } else if (data.display_name) {
                                readableAddress = data.display_name.split(',').slice(0, 3).join(',').trim();
                            }
                        }
                    } catch {
                        // Keep coordinate fallback if reverse geocode is unreachable
                    }

                    if (orderCityEl) {
                        orderCityEl.value = readableAddress;
                        buildOrderMessage();
                    }
                    if (locStatusEl) {
                        locStatusEl.textContent = `✓ Lokasi terdeteksi (${lat}, ${lng}) — titik tujuan otomatis aktif di peta lacak.`;
                        locStatusEl.className = 'text-[11px] font-semibold text-emerald-800';
                    }
                    if (detectLocLabel) detectLocLabel.textContent = 'Lokasi Terdeteksi ✓';
                    detectLocBtn.disabled = false;
                },
                (err) => {
                    const msg = err.code === 1
                        ? 'Izin lokasi ditolak. Izinkan akses lokasi di browser atau ketik kota tujuan secara manual.'
                        : 'Gagal membaca GPS. Pastikan lokasi/GPS aktif atau ketik alamat tujuan secara manual.';
                    if (locStatusEl) {
                        locStatusEl.textContent = msg;
                        locStatusEl.className = 'text-[11px] font-semibold text-amber-700';
                    }
                    if (detectLocLabel) detectLocLabel.textContent = 'Lacak Lokasi Saya';
                    detectLocBtn.disabled = false;
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
            );
        });

        // Save order via AJAX + Show Order Code & Tracking Link + Open WhatsApp
        const saveAndWaBtn = document.getElementById('orderSaveAndWaBtn');
        const ajaxErrorBox = document.getElementById('orderAjaxError');
        const ajaxBox = document.getElementById('orderAjaxSuccess');
        const ajaxMsg = document.getElementById('orderAjaxMsg');
        const ajaxCode = document.getElementById('orderAjaxCode');
        const ajaxTrackLink = document.getElementById('orderAjaxTrackLink');
        const ajaxLink = document.getElementById('orderAjaxWaLink');
        const copyCodeBtn = document.getElementById('orderCopyCodeBtn');

        copyCodeBtn?.addEventListener('click', async () => {
            const codeText = ajaxCode?.dataset.code || '';
            if (!codeText) return;
            try {
                await navigator.clipboard.writeText(codeText);
                copyCodeBtn.textContent = 'Tersalin ✓';
                setTimeout(() => { copyCodeBtn.textContent = 'Salin Kode'; }, 1800);
            } catch {
                // Ignore clipboard denial
            }
        });

        orderForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            ajaxErrorBox?.classList.add('hidden');

            if (!syncMoqGuard()) {
                orderMoqAlert?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                orderQtyEl?.focus();
                return;
            }
            if (!orderForm.reportValidity()) {
                return;
            }

            const messageText = buildOrderMessage();
            const fallbackWa = `https://wa.me/${waNumber}?text=${encodeURIComponent(messageText)}`;
            const originalHtml = saveAndWaBtn?.innerHTML || '';
            if (saveAndWaBtn) {
                saveAndWaBtn.disabled = true;
                saveAndWaBtn.textContent = 'Menyimpan & menyiapkan WhatsApp...';
            }

            try {
                const resp = await fetch(orderForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: new FormData(orderForm),
                });

                if (resp.ok) {
                    const json = await resp.json();
                    const finalWa = json.whatsapp_url || fallbackWa;
                    if (ajaxMsg) ajaxMsg.textContent = '✓ ' + json.message;
                    if (ajaxCode && json.inquiry_code) {
                        ajaxCode.textContent = 'Kode: ' + json.inquiry_code;
                        ajaxCode.dataset.code = json.inquiry_code;
                        try {
                            const recentKey = 'borneo_recent_track_codes_v1';
                            const prev = JSON.parse(localStorage.getItem(recentKey) || '[]');
                            const next = [json.inquiry_code, ...(Array.isArray(prev) ? prev : []).filter((c) => c !== json.inquiry_code)].slice(0, 5);
                            localStorage.setItem(recentKey, JSON.stringify(next));
                        } catch {
                            // ignore storage errors
                        }
                    }
                    if (ajaxTrackLink && json.tracking_url) ajaxTrackLink.href = json.tracking_url;
                    if (ajaxLink) ajaxLink.href = finalWa;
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
                    syncMoqGuard();
                } else {
                    window.open(fallbackWa, '_blank', 'noopener');
                }
            } catch (err) {
                window.open(fallbackWa, '_blank', 'noopener');
            } finally {
                if (saveAndWaBtn) {
                    saveAndWaBtn.disabled = false;
                    saveAndWaBtn.innerHTML = originalHtml;
                }
            }
        });
    }
});
</script>
@endpush

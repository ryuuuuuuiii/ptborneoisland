@extends('layouts.app')

@section('title', 'Produk — ' . $siteSettings['company_name'])

@section('content')
    {{-- Catalog Header Banner with 3-Product Atmospheric Backdrop Mosaic --}}
    <section class="relative pt-24 pb-8 sm:pt-36 sm:pb-18 bg-[#1A3524] text-[#F7F5EE] overflow-hidden">
        <div class="absolute inset-0 pointer-events-none">
            <div class="grid grid-cols-3 h-full w-full opacity-30">
                <img src="{{ \App\Models\Product::resolveAssetUrl('images/site/hero-shells-bg.jpg') }}" alt="" decoding="async" class="w-full h-full object-cover">
                <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/bonggol-jagung-kering.jpg') }}" alt="" decoding="async" class="w-full h-full object-cover">
                <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/daun-pisang-bubuk.jpg') }}" alt="" decoding="async" class="w-full h-full object-cover">
            </div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#13281B]/95 via-[#1A3524]/88 to-[#13281B]/82"></div>
        </div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-5 sm:h-7 hero-fade-to-cream z-10" aria-hidden="true"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5">
                <div class="max-w-3xl space-y-2 sm:space-y-4">
                    <span class="inline-block text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#DFC89F]">Produk Pilihan Nusantara</span>
                    <h1 class="font-display text-2xl sm:text-5xl lg:text-6xl text-white leading-[1.1] sm:leading-[1.08]">
                        Produk Bahan Baku Alami {{ $siteSettings['company_name'] }}
                    </h1>
                    <p class="text-xs sm:text-base text-[#F7F5EE]/80 leading-relaxed">
                        Jelajahi 3 lini produk bahan baku alami lengkap dengan foto, pilihan ukuran kemasan (1 kg hingga Jumbo Bag), spesifikasi teknis, dan estimasi pemakaian.
                    </p>
                    @if($search || $status !== 'all' || $sector)
                        <div class="pt-2 flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-3 py-1 rounded-full bg-white/15 text-[#DFC89F] font-semibold">
                                Filter aktif: {{ trim(implode(' · ', array_filter([$search, $sector]))) }}
                            </span>
                            <a href="{{ route('catalog') }}" class="px-3 py-1 rounded-full bg-[#DFC89F] text-[#1A3524] font-bold hover:bg-white transition">
                                Tampilkan Semua ✕
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Tombol Lacak Pesanan --}}
                <div class="shrink-0">
                    <a href="{{ route('tracking.index') }}" class="btn-sand text-xs sm:text-sm !py-2.5 !px-5">
                        <span>📍 Lacak Pesanan</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Interactive Product Showcase Cards with Individual Product-Matched Nuances --}}
    <section class="pt-4 pb-8 sm:pt-10 sm:pb-20 mood-atmosphere-home">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-5 sm:space-y-10">
            @forelse($products as $idx => $product)
                @php
                    $isActive = $product->status === 'active';
                    $pTheme = $product->theme_config;
                    $defaultVariant = $product->variants->firstWhere('is_default', true) ?? $product->variants->first();
                    $variantsPayload = $product->variants->map(fn($v) => [
                        'id' => $v->id,
                        'name' => $v->name,
                        'size_label' => $v->size_label,
                        'grain_type' => $v->grain_type ?? 'Standar',
                        'packaging_type' => $v->packaging_type ?? 'Kemasan Resmi',
                        'weight_kg' => $v->weight_kg,
                        'formatted_price' => $v->formatted_price,
                        'price_unit' => $v->price_unit,
                        'min_order_qty' => $v->effective_min_order_qty,
                        'min_order_kg' => $v->min_order_total_kg,
                        'moq_label' => $v->formatted_moq,
                        'stock_label' => $v->stock_status_label,
                        'sku' => $v->sku,
                    ])->values();
                @endphp

                <article
                    data-catalog-card
                    data-product-url="{{ route('product.show', $product->slug) }}"
                    data-variants='@json($variantsPayload)'
                    class="reveal bg-white rounded-2xl sm:rounded-[2rem] border {{ $isActive ? 'border-[#1A3524]/25 shadow-md' : 'border-[#E0D8C8]' }} overflow-hidden"
                >
                    <div class="grid grid-cols-1 lg:grid-cols-12">
                        {{-- Product Image Column --}}
                        <div class="lg:col-span-5 p-3.5 sm:p-8 flex flex-col justify-between relative overflow-hidden" style="background: {{ $pTheme['card_stage_bg'] }};">
                            <img src="{{ $pTheme['hero_bg'] }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-15 pointer-events-none">
                            <div class="flex items-center justify-between gap-2 relative z-10">
                                <span class="px-2.5 sm:px-3.5 py-1 rounded-full text-[11px] sm:text-xs font-bold shadow-sm" style="background-color: {{ $pTheme['accent_badge_bg'] }}; color: {{ $pTheme['accent_badge_text'] }};">
                                    {{ $pTheme['icon'] }} {{ $product->badge_text ?: $product->status_label }}
                                </span>
                                <span class="text-[10px] sm:text-xs font-semibold text-[#5B6B60] bg-white/80 backdrop-blur px-2.5 py-1 rounded-full">Produk #{{ $idx + 1 }}</span>
                            </div>

                            <a href="{{ route('product.show', $product->slug) }}" class="relative z-10 block my-3 sm:my-5 aspect-[16/10] sm:aspect-[4/3] rounded-xl sm:rounded-2xl overflow-hidden flex items-center justify-center">
                                <img
                                    src="{{ $product->main_image_url }}"
                                    alt="{{ $product->name }}"
                                    class="w-full h-full {{ str_ends_with($product->main_image ?? '', '.png') ? 'object-contain p-2 sm:p-4 drop-shadow-xl' : 'object-cover rounded-xl sm:rounded-2xl' }} hover:scale-105 transition duration-500"
                                >
                            </a>

                            {{-- Quick Gallery Mini-Thumbs (Tablet/Desktop) --}}
                            @if($product->images->count() > 1)
                                <div class="hidden sm:flex items-center gap-2 overflow-x-auto no-scrollbar">
                                    @foreach($product->images->take(4) as $img)
                                        <div class="w-14 h-14 rounded-xl bg-white border border-[#E0D8C8] overflow-hidden shrink-0">
                                            <img src="{{ $img->url }}" alt="{{ $img->caption }}" class="w-full h-full object-cover">
                                        </div>
                                    @endforeach
                                    @if($product->images->count() > 4)
                                        <a href="{{ route('product.show', $product->slug) }}" class="w-14 h-14 rounded-xl bg-[#1A3524] text-[#DFC89F] text-xs font-bold flex items-center justify-center shrink-0">
                                            +{{ $product->images->count() - 4 }}
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>

                        {{-- Product Info & Interactive Variant Switcher Column --}}
                        <div class="lg:col-span-7 p-4 sm:p-9 flex flex-col justify-between gap-4 sm:gap-6">
                            <div class="space-y-3 sm:space-y-4">
                                <div>
                                    <div class="text-[10px] sm:text-xs font-bold uppercase tracking-[0.14em] text-[#9A7120]">{{ $product->category }}</div>
                                    <h2 class="font-display text-xl sm:text-4xl text-[#1A3524] mt-0.5 sm:mt-1 leading-snug">
                                        <a href="{{ route('product.show', $product->slug) }}" class="hover:underline">{{ $product->name }}</a>
                                    </h2>
                                    @if($product->tagline)
                                        <p class="hidden sm:block text-xs sm:text-sm font-semibold text-[#5B6B60] mt-1">{{ $product->tagline }}</p>
                                    @endif
                                </div>

                                <p class="text-xs sm:text-base text-[#45564B] leading-relaxed line-clamp-2 sm:line-clamp-none">
                                    {{ $product->short_description }}
                                </p>

                                {{-- Compact Inline Spec Chips on Mobile --}}
                                <div class="flex flex-wrap gap-1.5 sm:hidden text-[11px] font-semibold text-[#1A3524]">
                                    <span class="px-2.5 py-1 rounded-full bg-[#F7F5EE] border border-[#E0D8C8]">{{ \Illuminate\Support\Str::before($product->grade ?? 'Grade A', ':') }}</span>
                                    <span class="px-2.5 py-1 rounded-full bg-[#F7F5EE] border border-[#E0D8C8]">Kadar air: {{ \Illuminate\Support\Str::limit($product->moisture_content ?? 'Rendah', 16) }}</span>
                                </div>

                                {{-- Full 4-Box Specs on Tablet/Desktop --}}
                                <div class="hidden sm:grid sm:grid-cols-4 gap-2.5 text-xs">
                                    <div class="p-3 rounded-2xl bg-[#F7F5EE] border border-[#ECE5D8]">
                                        <div class="text-[#5B6B60]">Komposisi</div>
                                        <div class="font-bold text-[#1A3524] mt-0.5 truncate">{{ $product->composition ?? '100% Alami' }}</div>
                                    </div>
                                    <div class="p-3 rounded-2xl bg-[#F7F5EE] border border-[#ECE5D8]">
                                        <div class="text-[#5B6B60]">Kadar Air</div>
                                        <div class="font-bold text-[#1A3524] mt-0.5">{{ $product->moisture_content ?? 'Terkontrol' }}</div>
                                    </div>
                                    <div class="p-3 rounded-2xl bg-[#F7F5EE] border border-[#ECE5D8]">
                                        <div class="text-[#5B6B60]">Grade</div>
                                        <div class="font-bold text-[#1A3524] mt-0.5 truncate">{{ \Illuminate\Support\Str::before($product->grade ?? 'Grade A', ':') }}</div>
                                    </div>
                                    <div class="p-3 rounded-2xl bg-[#F7F5EE] border border-[#ECE5D8]">
                                        <div class="text-[#5B6B60]">Asal</div>
                                        <div class="font-bold text-[#1A3524] mt-0.5 truncate">{{ $product->origin ?? 'Indonesia' }}</div>
                                    </div>
                                </div>

                                {{-- Interactive Variant Selector --}}
                                @if($product->variants->isNotEmpty())
                                    <div class="pt-1 sm:pt-2 space-y-2.5 sm:space-y-3">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-[#1A3524]">Pilih Kemasan:</span>
                                            <span data-v-sku class="text-[10px] sm:text-[11px] font-mono text-[#5B6B60]">{{ $defaultVariant?->sku }}</span>
                                        </div>

                                        <div class="flex overflow-x-auto no-scrollbar gap-1.5 pb-0.5 sm:flex-wrap sm:gap-2">
                                            @foreach($product->variants as $v)
                                                @php $selected = $defaultVariant && $v->id === $defaultVariant->id; @endphp
                                                <button
                                                    type="button"
                                                    data-select-variant="{{ $v->id }}"
                                                    class="shrink-0 px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-xl text-[11px] sm:text-xs font-semibold border transition cursor-pointer {{ $selected ? 'bg-[#1A3524] text-[#F7F5EE] border-[#1A3524] shadow-sm' : 'bg-[#F7F5EE] text-[#1A3524] border-[#E0D8C8] hover:border-[#1A3524]' }}"
                                                >
                                                    {{ $v->size_label }}
                                                    @if($v->grain_type && str_contains(strtolower($v->grain_type), 'halus') && !str_contains(strtolower($v->grain_type), 'kasar') && !str_contains(strtolower($v->grain_type), 'sedang'))
                                                        · Halus
                                                    @elseif($v->grain_type && str_contains(strtolower($v->grain_type), 'kasar') && !str_contains(strtolower($v->grain_type), 'halus'))
                                                        · Kasar
                                                    @endif
                                                </button>
                                            @endforeach
                                        </div>

                                        {{-- Selected Variant Summary Box --}}
                                        <div class="rounded-xl sm:rounded-2xl bg-[#F7F5EE] border border-[#E0D8C8] p-3 sm:p-4 flex items-center justify-between gap-2.5">
                                            <div class="min-w-0 space-y-1">
                                                <div data-v-name class="text-xs sm:text-sm font-bold text-[#1A3524] truncate">{{ $defaultVariant?->name }}</div>
                                                <div class="text-[11px] sm:text-xs text-[#5B6B60] truncate">
                                                    <span data-v-grain>{{ $defaultVariant?->grain_type }}</span> ·
                                                    <span data-v-pack>{{ $defaultVariant?->packaging_type }}</span>
                                                </div>
                                                <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#FAF2E1] border border-[#DFC89F] text-[10px] sm:text-[11px] font-bold text-[#7D5714]">
                                                    <span>MOQ:</span>
                                                    <span data-v-moq>{{ $defaultVariant?->formatted_moq }}</span>
                                                </div>
                                            </div>
                                            <div class="text-right shrink-0">
                                                <div data-v-price class="text-sm sm:text-base font-bold text-[#1A3524]">{{ $defaultVariant?->formatted_price }}</div>
                                                <div data-v-stock class="text-[10px] sm:text-[11px] font-semibold text-[#28603C]">● {{ $defaultVariant?->stock_status_label }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            {{-- Action Buttons --}}
                            <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2 sm:gap-3 pt-2 border-t border-[#ECE5D8]">
                                <a data-v-order-link href="{{ route('product.show', $product->slug) }}{{ $defaultVariant ? '?varian=' . $defaultVariant->id . '&qty=' . $defaultVariant->effective_min_order_qty : '' }}#pesan-produk" class="btn-primary text-xs sm:text-sm !py-2.5 sm:!py-3 !px-3 sm:!px-6">
                                    <span>{{ $isActive ? 'Pesan Varian' : 'Pre-Order' }}</span>
                                    <span>→</span>
                                </a>
                                <a href="{{ route('product.show', $product->slug) }}" class="btn-outline text-xs sm:text-sm !py-2.5 sm:!py-3 !px-3 sm:!px-6">
                                    <span class="sm:hidden">Detail Produk</span>
                                    <span class="hidden sm:inline">Spesifikasi &amp; Cara Pakai</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-8 sm:p-12 text-center space-y-3 sm:space-y-4">
                    <h3 class="font-display text-xl sm:text-2xl text-[#1A3524]">Produk tidak ditemukan</h3>
                    <p class="text-xs sm:text-sm text-[#5B6B60]">Coba gunakan kata kunci lain atau reset filter pencarian Anda.</p>
                    <a href="{{ route('catalog') }}" class="btn-primary text-xs sm:text-sm">Tampilkan Semua Produk</a>
                </div>
            @endforelse
        </div>
    </section>

    {{-- 3-Product Line Comparison Guide (Swipeable Strip on Mobile) --}}
    <section class="py-10 sm:py-20 section-stone-blend">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="reveal flex items-end justify-between md:block md:text-center max-w-2xl md:mx-auto mb-5 sm:mb-10 gap-3">
                <div class="space-y-1 sm:space-y-2">
                    <span class="text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#9A7120]">Ringkasan 3 Lini Produk</span>
                    <h2 class="font-display text-2xl sm:text-4xl text-[#1A3524]">Perbandingan Bahan Baku</h2>
                </div>
                <span class="md:hidden text-[11px] font-semibold text-[#5B6B60] shrink-0">Geser →</span>
            </div>

            <div class="flex overflow-x-auto md:overflow-visible snap-x snap-mandatory no-scrollbar gap-3 -mx-4 px-4 pt-1 pb-3 md:mx-0 md:px-0 md:py-1 md:grid md:grid-cols-3 md:gap-6">
                <a href="{{ route('product.show', 'bubuk-cangkang-kerang') }}" class="group reveal snap-start shrink-0 w-[78%] sm:w-[60%] md:w-auto card-lift bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-6 space-y-3 sm:space-y-4 block">
                    <div class="aspect-[16/10] rounded-xl sm:rounded-2xl overflow-hidden bg-[#F7F5EE]">
                        <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/bubuk-halus-macro.jpg') }}" alt="Bubuk Cangkang Kerang Alami" loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                    </div>
                    <div class="space-y-1.5 sm:space-y-2">
                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-[#9A7120]">Halus 10–50 µm · Kasar 50–100 µm</span>
                        <h3 class="font-display text-lg sm:text-2xl text-[#1A3524]">Bubuk Cangkang Kerang</h3>
                        <p class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed line-clamp-3 sm:line-clamp-none">Kaya kalsium karbonat (CaCO₃) alami, kadar air maks. 2%. Ideal untuk pengapuran tanah masam, perkebunan, peternakan, dan industri.</p>
                        <div class="text-[11px] sm:text-xs font-bold text-[#1A3524] pt-1 inline-flex items-center gap-1">
                            <span>Kemasan: 1 kg – Jumbo Bag</span>
                            <span class="inline-block transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">→</span>
                        </div>
                    </div>
                </a>

                <a href="{{ route('product.show', 'bonggol-jagung-kering') }}" class="group reveal delay-1 snap-start shrink-0 w-[78%] sm:w-[60%] md:w-auto card-lift bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-6 space-y-3 sm:space-y-4 block">
                    <div class="aspect-[16/10] rounded-xl sm:rounded-2xl overflow-hidden bg-[#F7F5EE]">
                        <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/bonggol-jagung-kering.jpg') }}" alt="Bonggol Jagung Kering Alami" loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                    </div>
                    <div class="space-y-1.5 sm:space-y-2">
                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-[#9A7120]">Bahan Baku Siap Olah</span>
                        <h3 class="font-display text-lg sm:text-2xl text-[#1A3524]">Bonggol Jagung Kering</h3>
                        <p class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed line-clamp-3 sm:line-clamp-none">Bahan baku bonggol jagung kering alami pilihan — dapat diolah menjadi Bubuk Bonggol Jagung, Briket Biomassa, maupun Cat Litter organik.</p>
                        <div class="text-[11px] sm:text-xs font-bold text-[#1A3524] pt-1 inline-flex items-center gap-1">
                            <span>Kemasan: 1 kg – Jumbo</span>
                            <span class="inline-block transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">→</span>
                        </div>
                    </div>
                </a>

                <a href="{{ route('product.show', 'bubuk-daun-pisang-kering') }}" class="group reveal delay-2 snap-start shrink-0 w-[78%] sm:w-[60%] md:w-auto card-lift card-lift-dark bg-[#1A3524] text-[#F7F5EE] rounded-2xl sm:rounded-3xl border border-[#1A3524] p-4 sm:p-6 space-y-3 sm:space-y-4 block">
                    <div class="aspect-[16/10] rounded-xl sm:rounded-2xl overflow-hidden bg-[#13281B]">
                        <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/daun-pisang-bubuk.jpg') }}" alt="Bubuk Daun Pisang Kering Alami" loading="lazy" decoding="async" class="w-full h-full object-cover opacity-95 transition-transform duration-500 ease-out group-hover:scale-105">
                    </div>
                    <div class="space-y-1.5 sm:space-y-2">
                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-[#DFC89F]">100% Daun Pisang Pilihan</span>
                        <h3 class="font-display text-lg sm:text-2xl text-white">Bubuk Daun Pisang Kering</h3>
                        <p class="text-xs sm:text-sm text-[#F7F5EE]/80 leading-relaxed line-clamp-3 sm:line-clamp-none">Kering higienis &amp; kaya serat/tanin alami untuk campuran pupuk organik, budidaya perikanan, pakan ternak, hingga formulasi bio-material.</p>
                        <div class="text-[11px] sm:text-xs font-bold text-[#DFC89F] pt-1 inline-flex items-center gap-1">
                            <span>Kemasan: 1 kg – Custom</span>
                            <span class="inline-block transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true">→</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

    {{-- Interactive Dosage Calculator --}}
    <section class="py-8 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            @include('partials.dosage-calculator', ['calcId' => 'catalogCalc'])
        </div>
    </section>

    {{-- Inline 3-Video Tutorial Theater (No Popup + Dynamic Quick Summary + Fullscreen) --}}
    @if($videos->isNotEmpty())
        @php
            $catalogVideos = $videos->take(3)->values();
            $fallbackCatalogSteps = $products->first()?->usage_steps ?? [];
            $catalogVideoItems = $catalogVideos->map(function ($vid) use ($fallbackCatalogSteps) {
                $slug = $vid->product?->slug ?? '';
                $summaryTitle = match ($slug) {
                    'bubuk-cangkang-kerang' => '4 Langkah Pengapuran Lahan',
                    'bonggol-jagung-kering' => '4 Langkah Olah Bonggol Jagung',
                    'bubuk-daun-pisang-kering' => '4 Langkah Aplikasi Daun Pisang',
                    default => '4 Langkah ' . ($vid->product?->name ?? $vid->category),
                };
                $shortLabel = match ($slug) {
                    'bubuk-cangkang-kerang' => 'Cangkang Kerang',
                    'bonggol-jagung-kering' => 'Bonggol Jagung',
                    'bubuk-daun-pisang-kering' => 'Daun Pisang',
                    default => \Illuminate\Support\Str::limit($vid->category ?: $vid->title, 16, ''),
                };
                $steps = !empty($vid->product?->usage_steps) ? $vid->product->usage_steps : $fallbackCatalogSteps;

                return [
                    'id' => $vid->id,
                    'title' => $vid->title,
                    'short_label' => $shortLabel,
                    'subtitle' => $vid->subtitle ?: $vid->description,
                    'category' => $vid->category,
                    'duration_label' => $vid->duration_label ?: 'Tutorial',
                    'video_file_url' => $vid->video_file_url ?? '',
                    'embed_url' => $vid->embed_url ?? '',
                    'thumbnail_url' => $vid->thumbnail_url,
                    'product_url' => $vid->product ? route('product.show', $vid->product->slug) : route('catalog'),
                    'summary_title' => $summaryTitle,
                    'steps' => array_values($steps),
                ];
            })->values();
            $mainCatalogVideo = $catalogVideoItems->first();
        @endphp
        <section class="pb-8 sm:pb-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div
                    data-inline-video-theater
                    data-inline-videos='@json($catalogVideoItems)'
                    data-iv-selector-theme="dark"
                    class="bg-[#1A3524] text-[#F7F5EE] rounded-2xl sm:rounded-[2rem] p-4 sm:p-8 lg:p-10 space-y-5 sm:space-y-7 shadow-xl"
                >
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 sm:gap-4">
                        <div>
                            <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.16em] text-[#DFC89F]">Video Panduan Pemakaian</span>
                            <h2 class="font-display text-xl sm:text-3xl text-white mt-0.5 sm:mt-1">Tonton Tutorial Pemakaian</h2>
                        </div>
                        <p class="hidden sm:block text-xs sm:text-sm text-[#F7F5EE]/75 max-w-md">
                            Pilih salah satu dari 3 video produk di bawah untuk memutar langsung di tempat atau perbesar layar penuh.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-7 items-start">
                        {{-- Left: Inline Video Stage + 3 Switchable Mini-Tiles --}}
                        <div class="lg:col-span-7 space-y-3 sm:space-y-4">
                            <div
                                data-iv-stage
                                class="home-video-stage group relative w-full min-h-[228px] sm:min-h-0 aspect-[16/10] sm:aspect-video rounded-2xl sm:rounded-[1.5rem] overflow-hidden shadow-2xl border border-white/15 bg-[#0D1E14]"
                            >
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

                                <div
                                    data-iv-cover
                                    role="button"
                                    tabindex="0"
                                    aria-label="Putar video tutorial langsung di sini"
                                    class="relative w-full h-full text-left cursor-pointer select-none"
                                >
                                    <img data-iv-thumb src="{{ $mainCatalogVideo['thumbnail_url'] }}" alt="{{ $mainCatalogVideo['title'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#0D1E14]/92 via-[#13281B]/35 to-[#0D1E14]/20"></div>

                                    <div class="absolute top-2.5 left-2.5 sm:top-4 sm:left-4 pr-20 sm:pr-28 flex items-center gap-1.5 sm:gap-2">
                                        <span data-iv-cat class="px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-[#DFC89F] text-[#13281B] text-[10px] sm:text-[11px] font-bold truncate">
                                            {{ $mainCatalogVideo['category'] }}
                                        </span>
                                        <span data-iv-dur class="px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full bg-black/50 backdrop-blur text-white text-[10px] sm:text-[11px] font-semibold shrink-0">
                                            {{ $mainCatalogVideo['duration_label'] }}
                                        </span>
                                    </div>

                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <span class="w-14 h-14 sm:w-20 sm:h-20 rounded-full bg-[#DFC89F] text-[#13281B] flex items-center justify-center shadow-2xl transition-transform duration-300 group-hover:scale-110">
                                            <svg class="w-6 h-6 sm:w-8 sm:h-8 ml-0.5 sm:ml-1 fill-current" viewBox="0 0 24 24"><path d="M8 5.14v14l11-7-11-7z"/></svg>
                                        </span>
                                    </div>

                                    <div class="absolute inset-x-0 bottom-0 p-3.5 sm:p-6 text-white">
                                        <h3 data-iv-title class="font-display text-base sm:text-2xl leading-snug line-clamp-2">{{ $mainCatalogVideo['title'] }}</h3>
                                        <p data-iv-sub class="hidden sm:block text-xs sm:text-sm text-white/80 mt-1 line-clamp-2">{{ $mainCatalogVideo['subtitle'] }}</p>
                                    </div>
                                </div>

                                <div data-iv-player class="hidden absolute inset-0 z-20 w-full h-full bg-[#0D1E14]"></div>
                            </div>

                            {{-- 3 Compact Video Selector Cards --}}
                            <div class="grid grid-cols-3 gap-1.5 sm:gap-3" role="tablist" aria-label="Pilih 3 video tutorial produk">
                                @foreach($catalogVideoItems as $vIdx => $vid)
                                    @php $isFirst = $vIdx === 0; @endphp
                                    <button
                                        type="button"
                                        role="tab"
                                        aria-selected="{{ $isFirst ? 'true' : 'false' }}"
                                        data-iv-card="{{ $vIdx }}"
                                        class="flex flex-col gap-1.5 sm:gap-2 p-1.5 sm:p-3 rounded-xl sm:rounded-2xl border transition-all duration-300 text-center sm:text-left cursor-pointer group {{ $isFirst ? 'bg-[#DFC89F] border-[#DFC89F] text-[#13281B] shadow-md' : 'bg-white/8 hover:bg-white/14 border-white/15 text-white' }}"
                                    >
                                        <div class="relative aspect-[16/10] sm:aspect-[16/9] w-full rounded-lg sm:rounded-xl overflow-hidden bg-black/40">
                                            <img src="{{ $vid['thumbnail_url'] }}" alt="{{ $vid['title'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500">
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                                            <span data-iv-card-badge class="absolute top-1 left-1 sm:top-2 sm:left-2 px-1.5 sm:px-2 py-0.5 rounded-full text-[8.5px] sm:text-[9.5px] font-bold leading-none {{ $isFirst ? 'bg-[#1A3524] text-[#DFC89F]' : 'bg-black/55 text-white backdrop-blur-xs' }}">
                                                {{ $isFirst ? '▶ Aktif' : '0' . ($vIdx + 1) }}
                                            </span>
                                            <span class="hidden sm:inline-block absolute bottom-1.5 right-2 px-1.5 py-0.5 rounded bg-black/60 text-[9.5px] font-semibold text-white">
                                                {{ $vid['duration_label'] }}
                                            </span>
                                        </div>
                                        <div class="min-w-0 px-0.5 sm:space-y-0.5">
                                            <div data-iv-card-short class="sm:hidden text-[10px] font-bold leading-tight truncate {{ $isFirst ? 'text-[#13281B]' : 'text-white' }}">
                                                {{ $vid['short_label'] }}
                                            </div>
                                            <div data-iv-card-cat class="hidden sm:block text-[10px] font-bold uppercase tracking-wider truncate {{ $isFirst ? 'text-[#13281B]/75' : 'text-[#DFC89F]' }}">
                                                {{ $vid['category'] }}
                                            </div>
                                            <div data-iv-card-title class="hidden sm:block text-xs font-bold line-clamp-2 leading-snug {{ $isFirst ? 'text-[#13281B]' : 'text-white' }}">
                                                {{ $vid['title'] }}
                                            </div>
                                        </div>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Right: Dynamic Quick Summary Panel --}}
                        <div data-iv-summary-card class="lg:col-span-5 bg-white text-[#1A2E21] rounded-2xl sm:rounded-[1.5rem] border border-[#E0D8C8] p-4 sm:p-6 space-y-3.5 sm:space-y-4 shadow-md">
                            <div class="flex items-start justify-between gap-2 pb-2.5 border-b border-[#ECE5D8]">
                                <div class="min-w-0">
                                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] text-[#9A7120]">Ringkasan Cepat</span>
                                    <h3 data-iv-summary-title class="font-display text-lg sm:text-2xl text-[#1A3524] mt-0.5 leading-snug">{{ $mainCatalogVideo['summary_title'] }}</h3>
                                </div>
                                <span data-iv-summary-badge class="shrink-0 px-2.5 py-1 rounded-full bg-[#F7F5EE] border border-[#E0D8C8] text-[10px] font-bold text-[#1A3524]">
                                    {{ $mainCatalogVideo['category'] }}
                                </span>
                            </div>

                            <div data-iv-summary-steps class="space-y-2 sm:space-y-2.5">
                                @foreach($mainCatalogVideo['steps'] as $sIdx => $step)
                                    <div data-iv-step-row="{{ $sIdx }}" class="flex items-start gap-3 p-2 -mx-2 rounded-xl transition-colors duration-200 border-b border-[#ECE5D8] last:border-0 cursor-pointer hover:bg-[#F7F5EE]">
                                        <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#1A3524] text-[#DFC89F] font-bold text-[11px] sm:text-xs flex items-center justify-center shrink-0 mt-0.5">
                                            {{ $step['step'] }}
                                        </span>
                                        <div class="min-w-0">
                                            <h4 class="font-sans font-bold text-xs sm:text-sm text-[#1A3524]">{{ $step['title'] }}</h4>
                                            <p class="text-[11px] sm:text-xs text-[#5B6B60] leading-relaxed mt-0.5">{{ $step['description'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="pt-1 flex items-center justify-between gap-2">
                                <a data-iv-summary-link href="{{ $mainCatalogVideo['product_url'] }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#1A3524] hover:text-[#9A7120] transition">
                                    <span>Detail Produk</span>
                                    <span aria-hidden="true">→</span>
                                </a>
                                <button type="button" data-iv-play-trigger data-iv-label-play="▶ Putar di Sini" data-iv-label-stop="⏹ Kembali ke Sampul" class="px-3 py-1.5 rounded-full bg-[#1A3524] hover:bg-[#13281B] text-[#DFC89F] text-[11px] font-bold transition cursor-pointer">
                                    ▶ Putar di Sini
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @include('partials.cta-banner')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-catalog-card]').forEach((card) => {
        const variants = JSON.parse(card.dataset.variants || '[]');
        const productUrl = card.dataset.productUrl;
        const map = Object.fromEntries(variants.map((v) => [String(v.id), v]));

        const buttons = card.querySelectorAll('[data-select-variant]');
        const vName = card.querySelector('[data-v-name]');
        const vGrain = card.querySelector('[data-v-grain]');
        const vPack = card.querySelector('[data-v-pack]');
        const vMoq = card.querySelector('[data-v-moq]');
        const vPrice = card.querySelector('[data-v-price]');
        const vStock = card.querySelector('[data-v-stock]');
        const vSku = card.querySelector('[data-v-sku]');
        const orderLink = card.querySelector('[data-v-order-link]');

        buttons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const v = map[btn.dataset.selectVariant];
                if (!v) return;
                buttons.forEach((b) => {
                    if (b === btn) {
                        b.className = 'shrink-0 px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-xl text-[11px] sm:text-xs font-semibold border transition cursor-pointer bg-[#1A3524] text-[#F7F5EE] border-[#1A3524] shadow-sm';
                    } else {
                        b.className = 'shrink-0 px-3 sm:px-3.5 py-1.5 sm:py-2 rounded-xl text-[11px] sm:text-xs font-semibold border transition cursor-pointer bg-[#F7F5EE] text-[#1A3524] border-[#E0D8C8] hover:border-[#1A3524]';
                    }
                });
                if (vName) vName.textContent = v.name;
                if (vGrain) vGrain.textContent = v.grain_type;
                if (vPack) vPack.textContent = v.packaging_type;
                if (vMoq) vMoq.textContent = v.moq_label || `Min. ${v.min_order_qty || 1} ${v.price_unit || 'unit'}`;
                if (vPrice) vPrice.textContent = v.formatted_price;
                if (vStock) vStock.textContent = '● ' + v.stock_label;
                if (vSku) vSku.textContent = v.sku || '';
                if (orderLink && productUrl) orderLink.href = `${productUrl}?varian=${v.id}&qty=${v.min_order_qty || 1}#pesan-produk`;
            });
        });
    });
});
</script>
@endpush

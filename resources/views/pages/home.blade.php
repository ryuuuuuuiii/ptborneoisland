@extends('layouts.app')

@section('title', $siteSettings['company_name'] . ' — Profil Perusahaan & Pengenalan Produk Bahan Baku Alami')

@section('content')
    {{-- 1. HERO: PENGENALAN PERUSAHAAN & NUANSA PANTAI + 3 BAHAN BAKU ALAMI --}}
    <section id="heroMoodSection" data-parallax-stage class="relative isolate overflow-hidden pt-24 pb-6 sm:pt-32 sm:pb-14 lg:min-h-[82vh] flex items-center">
        {{-- Layered Coastal Beach Background: Pasir Pantai + Kerang + Bonggol Jagung Kering + Daun Pisang Kering --}}
        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            {{-- Base Layer: Sunlit Coastal Beach Sand & Seashells --}}
            <img
                src="{{ \App\Models\Product::resolveAssetUrl('images/site/hero-shells-bg.jpg') }}"
                alt=""
                fetchpriority="high"
                decoding="async"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-90 scale-[1.02]"
            >

            {{-- Softly Feathered Dried Banana Leaf Layer (Top-Right Coastal Foliage Blend) --}}
            <img
                src="{{ \App\Models\Product::resolveAssetUrl('images/products/daun-pisang-bubuk.jpg') }}"
                alt=""
                decoding="async"
                class="absolute inset-0 w-full h-full object-cover object-right-top opacity-55"
                style="-webkit-mask-image: radial-gradient(ellipse 56% 62% at 94% 16%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.45) 48%, transparent 74%); mask-image: radial-gradient(ellipse 56% 62% at 94% 16%, rgba(0,0,0,0.95) 18%, rgba(0,0,0,0.45) 48%, transparent 74%);"
            >

            {{-- Softly Feathered Dried Corncobs Layer (Bottom-Right Warm Harvest Blend) --}}
            <img
                src="{{ \App\Models\Product::resolveAssetUrl('images/products/bonggol-jagung-kering.jpg') }}"
                alt=""
                decoding="async"
                class="absolute inset-0 w-full h-full object-cover object-right-bottom opacity-60"
                style="-webkit-mask-image: radial-gradient(ellipse 54% 58% at 88% 92%, rgba(0,0,0,0.95) 20%, rgba(0,0,0,0.45) 48%, transparent 74%); mask-image: radial-gradient(ellipse 54% 58% at 88% 92%, rgba(0,0,0,0.95) 20%, rgba(0,0,0,0.45) 48%, transparent 74%);"
            >

            {{-- Dynamic Subtle Mood Tint Overlays when Switching the 3 Product Pills --}}
            <div data-mood-bg="shell" class="hero-mood-bg is-active">
                <div class="absolute inset-0" style="background: linear-gradient(96deg, rgba(247,245,238,0.88) 0%, rgba(247,245,238,0.74) 38%, rgba(236,243,240,0.28) 68%, rgba(212,232,226,0.16) 100%);"></div>
            </div>
            <div data-mood-bg="corncob" class="hero-mood-bg">
                <div class="absolute inset-0" style="background: linear-gradient(96deg, rgba(250,245,232,0.88) 0%, rgba(247,236,208,0.72) 38%, rgba(238,214,160,0.28) 68%, rgba(218,175,92,0.18) 100%);"></div>
            </div>
            <div data-mood-bg="banana" class="hero-mood-bg">
                <div class="absolute inset-0" style="background: linear-gradient(96deg, rgba(243,246,238,0.88) 0%, rgba(232,240,222,0.72) 38%, rgba(196,216,174,0.28) 68%, rgba(140,174,112,0.18) 100%);"></div>
            </div>

            {{-- Subtle Coastal Horizon Light & Smooth Bottom Fade into Section 2 --}}
            <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-[#F7F5EE]/55 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 h-28 sm:h-36 bg-gradient-to-t from-[#F7F5EE] via-[#F7F5EE]/70 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-8 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-10 lg:gap-8 items-center">
                {{-- Hero Copy --}}
                <div class="lg:col-span-7 space-y-4 sm:space-y-6">
                    <div class="reveal inline-flex items-center gap-2 px-3 sm:px-4 py-1 sm:py-1.5 rounded-full bg-[#1A3524]/8 border border-[#1A3524]/15 text-[#1A3524] text-[10px] sm:text-xs font-bold uppercase tracking-[0.12em]">
                        <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-[#C99D44]"></span>
                        {{ $siteSettings['hero_eyebrow'] }}
                    </div>

                    <h1 class="reveal delay-1 font-display text-[1.9rem] sm:text-5xl lg:text-6xl xl:text-[4.15rem] leading-[1.08] sm:leading-[1.06] text-[#1A3524] font-medium">
                        {{ $siteSettings['hero_title'] }}
                    </h1>

                    <p class="reveal delay-2 text-[13.5px] sm:text-lg text-[#45564B] leading-relaxed max-w-2xl line-clamp-3 sm:line-clamp-none">
                        {{ $siteSettings['hero_subtitle'] }}
                    </p>

                    <div class="reveal delay-3 grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3.5 pt-0.5 sm:pt-1">
                        <a href="{{ route('catalog') }}" class="btn-primary text-xs sm:text-base !px-4 sm:!px-7 !py-3 sm:!py-3.5">
                            <span>Lihat Produk</span>
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </a>
                        <a href="#profil-perusahaan" class="btn-outline text-xs sm:text-base !px-3.5 sm:!px-6 !py-3 sm:!py-3.5">
                            <span>Profil Usaha</span>
                        </a>
                        @if($featuredVideos->isNotEmpty())
                            <button
                                type="button"
                                id="heroPlayInlineVideoBtn"
                                class="col-span-2 sm:col-span-1 inline-flex items-center justify-center sm:justify-start gap-2 text-xs sm:text-sm font-bold text-[#1A3524] hover:text-[#9A7120] py-1.5 sm:px-2 sm:py-2 transition cursor-pointer"
                            >
                                <span class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-[#DFC89F] text-[#1A3524] flex items-center justify-center shadow-sm text-xs">▶</span>
                                <span>Tonton Tutorial Pemakaian</span>
                            </button>
                        @endif
                    </div>

                    {{-- Quick Highlight Strip (Hidden on Mobile) --}}
                    <div class="reveal delay-4 hidden md:grid grid-cols-3 gap-5 border-t border-[#1A3524]/15 pt-6 max-w-xl text-left">
                        <div>
                            <div class="font-display text-3xl font-semibold text-[#1A3524]">3 Lini</div>
                            <div class="text-xs text-[#5B6B60] font-medium leading-tight">Bahan Alami</div>
                        </div>
                        <div>
                            <div class="font-display text-3xl font-semibold text-[#1A3524]">100%</div>
                            <div class="text-xs text-[#5B6B60] font-medium leading-tight">Tanpa Kimia</div>
                        </div>
                        <div>
                            <div class="font-display text-3xl font-semibold text-[#1A3524]">{{ $siteSettings['production_capacity_ton'] }} Ton</div>
                            <div class="text-xs text-[#5B6B60] font-medium leading-tight">Kapasitas/Bln</div>
                        </div>
                    </div>
                </div>

                {{-- Hero Interactive 3-Product Auto & Click-to-Switch Visual Stage (Hidden on Mobile) --}}
                <div class="lg:col-span-5 relative hidden md:flex flex-col items-center justify-center py-6 lg:py-4">
                    <div
                        id="heroVisualCycleStage"
                        role="button"
                        tabindex="0"
                        title="Klik untuk mengganti produk"
                        aria-label="Klik untuk melihat produk unggulan berikutnya"
                        class="relative w-full max-w-[360px] sm:max-w-[460px] mx-auto pt-1 pb-1 sm:pt-12 sm:pb-11 min-h-[195px] sm:min-h-[410px] flex items-center justify-center cursor-pointer select-none focus:outline-none"
                    >
                        {{-- Soft Dynamic Glow Backdrop (Zero-Blur Radial Gradient for 60fps GPU) --}}
                        <div id="heroMoodGlow" class="absolute -inset-6 rounded-full -z-10 pointer-events-none transition-opacity duration-700" style="background: radial-gradient(circle, var(--hero-glow-color, rgba(223, 200, 159, 0.52)) 0%, transparent 70%);"></div>

                        {{-- Floating Badge Top-Left (Desktop/Tablet) --}}
                        <div data-parallax-depth="8" class="hidden sm:flex items-center gap-3 absolute left-0 top-0 z-30 bg-white/95 backdrop-blur-md border border-[#E0D8C8] rounded-2xl px-4 py-2.5 shadow-[0_12px_30px_-8px_rgba(19,40,27,0.16)] whitespace-nowrap transition-transform duration-300 ease-out will-change-transform">
                            <span id="heroBadgeIcon" class="w-8 h-8 rounded-full bg-[#1A3524] text-[#DFC89F] flex items-center justify-center text-xs font-bold shrink-0">A</span>
                            <div class="leading-tight">
                                <div id="heroBadgeTitle" class="text-xs font-bold text-[#1A3524]">Grade A · Bersih</div>
                                <div id="heroBadgeSub" class="text-[11px] text-[#5B6B60] mt-0.5">Kadar air maks. 2% · siap tebar</div>
                            </div>
                        </div>

                        {{-- Visual 1: Trio Kemasan Cangkang Kerang --}}
                        <div data-mood-visual="shell" class="hero-mood-visual relative z-10 flex items-end justify-center w-full">
                            <div data-parallax-depth="-10" class="relative z-10 shrink-0 -mr-6 sm:-mr-10 lg:-mr-9 xl:-mr-11 mb-2 transition-transform duration-300 ease-out">
                                <img
                                    src="{{ \App\Models\Product::resolveAssetUrl('images/products/cangkang-kerang-kemasan-1kg.png') }}"
                                    alt="Kemasan Bubuk Cangkang Kerang 1 kg"
                                    width="185"
                                    height="249"
                                    decoding="async"
                                    class="w-20 sm:w-36 lg:w-32 xl:w-40 h-auto drop-shadow-2xl opacity-95 -rotate-6 animate-float-slow-alt select-none"
                                >
                            </div>
                            <div data-parallax-depth="14" class="relative z-20 shrink-0 transition-transform duration-300 ease-out">
                                <img
                                    src="{{ \App\Models\Product::resolveAssetUrl('images/products/cangkang-kerang-kemasan-1kg.png') }}"
                                    alt="Kemasan Utama Bubuk Cangkang Kerang PT Borneo Island"
                                    width="185"
                                    height="249"
                                    fetchpriority="high"
                                    decoding="async"
                                    class="w-32 sm:w-56 lg:w-52 xl:w-60 h-auto drop-shadow-[0_28px_35px_rgba(19,40,27,0.34)] animate-float-slow select-none"
                                >
                            </div>
                            <div data-parallax-depth="-8" class="relative z-10 shrink-0 -ml-6 sm:-ml-10 lg:-ml-9 xl:-ml-11 mb-2 transition-transform duration-300 ease-out">
                                <img
                                    src="{{ \App\Models\Product::resolveAssetUrl('images/products/cangkang-kerang-kemasan-1kg.png') }}"
                                    alt="Kemasan Varian Bubuk Cangkang Kerang"
                                    width="185"
                                    height="249"
                                    decoding="async"
                                    class="w-20 sm:w-36 lg:w-32 xl:w-40 h-auto drop-shadow-2xl opacity-95 rotate-6 animate-float-slow-alt select-none"
                                >
                            </div>
                        </div>

                        {{-- Visual 2: Editorial Bonggol Jagung Kering --}}
                        <div data-mood-visual="corncob" class="hero-mood-visual is-hidden z-10 flex items-center justify-center w-full px-2 sm:px-3">
                            <div class="group relative block w-full max-w-[300px] sm:max-w-[380px] rounded-2xl sm:rounded-[2rem] overflow-hidden border-2 sm:border-4 border-white shadow-[0_20px_35px_-12px_rgba(72,46,16,0.32)] animate-float-slow">
                                <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/bonggol-jagung-kering.jpg') }}" alt="Bonggol Jagung Kering Alami PT Borneo Island" loading="lazy" decoding="async" class="w-full aspect-[16/10] sm:aspect-[4/3] object-cover group-hover:scale-105 transition duration-500">
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#2B2014]/90 via-[#2B2014]/45 to-transparent p-3 sm:p-4 text-white">
                                    <div class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-[#F7DFAC]">Siap Diolah: Bubuk · Briket · Cat Litter</div>
                                    <div class="font-display text-sm sm:text-lg leading-tight">Bonggol Jagung Kering Alami</div>
                                </div>
                            </div>
                        </div>

                        {{-- Visual 3: Editorial Bubuk Daun Pisang Kering --}}
                        <div data-mood-visual="banana" class="hero-mood-visual is-hidden z-10 flex items-center justify-center w-full px-2 sm:px-3">
                            <div class="group relative block w-full max-w-[300px] sm:max-w-[380px] rounded-2xl sm:rounded-[2rem] overflow-hidden border-2 sm:border-4 border-white shadow-[0_20px_35px_-12px_rgba(22,46,31,0.32)] animate-float-slow">
                                <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/daun-pisang-bubuk.jpg') }}" alt="Bubuk Daun Pisang Kering Alami" loading="lazy" decoding="async" class="w-full aspect-[16/10] sm:aspect-[4/3] object-cover group-hover:scale-105 transition duration-500">
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#162E1F]/90 via-[#162E1F]/45 to-transparent p-3 sm:p-4 text-white">
                                    <div class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-[#DCE7C3]">100% Daun Pisang Pilihan</div>
                                    <div class="font-display text-sm sm:text-lg leading-tight">Bubuk Daun Pisang Kering</div>
                                </div>
                            </div>
                        </div>

                        {{-- Floating Badge Bottom-Right (Desktop/Tablet) --}}
                        <div data-parallax-depth="-10" class="hidden sm:flex items-center gap-3 absolute right-0 bottom-0 z-30 bg-[#1A3524] text-[#F7F5EE] border border-white/15 rounded-2xl px-4 py-2.5 shadow-[0_16px_32px_-8px_rgba(19,40,27,0.38)] whitespace-nowrap transition-transform duration-300 ease-out will-change-transform">
                            <span class="w-8 h-8 rounded-xl bg-[#DFC89F]/15 border border-[#DFC89F]/25 text-[#DFC89F] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m20 7-8-4-8 4m16 0-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </span>
                            <div class="leading-tight">
                                <div id="heroBottomEyebrow" class="text-[10px] uppercase tracking-[0.12em] text-[#DFC89F] font-bold">Pilihan Kemasan</div>
                                <div id="heroBottomText" class="text-xs font-semibold text-[#F7F5EE] mt-0.5">1 kg · 25 kg · 50 kg · Jumbo Bag</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. PENGENALAN 3 PRODUK (3-COL DESKTOP STAGE + MOBILE 3D DEPTH SWIPE CAROUSEL) --}}
    <section id="pengenalan-produk" class="py-10 sm:py-12 lg:py-14 section-product-stage scroll-mt-20 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="flex items-end justify-between gap-4 mb-4 sm:mb-8">
                <div class="reveal max-w-2xl space-y-1 sm:space-y-2">
                    <span class="inline-block text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#9A7120]">Produk Unggulan</span>
                    <h2 class="font-display text-2xl sm:text-4xl lg:text-5xl text-[#1A3524] leading-tight">
                        Lini Produk Bahan Baku Alami
                    </h2>
                    <p class="hidden sm:block text-sm sm:text-base text-[#5B6B60]">
                        <span class="lg:hidden">Geser ke samping untuk menelusuri 3 lini produk bahan baku alami kami beserta pilihan kemasan dan harganya.</span>
                        <span class="hidden lg:inline">Tiga lini bahan baku alami Grade A siap pasok dari kemasan 1 kg hingga partai besar industri.</span>
                    </p>
                </div>
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <div class="hidden sm:flex lg:hidden items-center gap-2">
                        <button type="button" id="productDepthPrev" aria-label="Produk sebelumnya" class="w-10 h-10 rounded-full bg-white border border-[#E0D8C8] hover:bg-[#1A3524] hover:text-white text-[#1A3524] flex items-center justify-center transition cursor-pointer shadow-xs">←</button>
                        <button type="button" id="productDepthNext" aria-label="Produk berikutnya" class="w-10 h-10 rounded-full bg-[#1A3524] hover:bg-[#13281B] text-white flex items-center justify-center transition cursor-pointer shadow-xs">→</button>
                    </div>
                    <a href="{{ route('catalog') }}" class="text-xs sm:text-sm font-bold text-[#1A3524] sm:btn-outline sm:!py-2 sm:!px-4 shrink-0 underline underline-offset-4 sm:no-underline">
                        <span class="sm:hidden">Semua →</span>
                        <span class="hidden sm:inline">Semua Produk →</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Full-Bleed Horizontal Scroll Track with 3D Receding Depth --}}
        <div class="relative">
            <div id="productDepthTrack" class="product-depth-track no-scrollbar" aria-label="Daftar produk dapat digeser ke samping">
                @foreach($products as $idx => $product)
                    @php
                        $uniqueSizes = $product->variants->pluck('size_label')->unique()->values();
                        $isActive = $product->status === 'active';
                        $pTheme = $product->theme_config;
                    @endphp
                    <article
                        data-depth-card
                        data-depth-index="{{ $idx }}"
                        class="product-depth-card group bg-white rounded-2xl sm:rounded-[1.75rem] border border-[#E0D8C8] overflow-hidden flex flex-col select-none {{ $idx === 0 ? 'is-centered' : '' }}"
                    >
                        {{-- Product Image Stage --}}
                        <a href="{{ route('product.show', $product->slug) }}" draggable="false" class="relative block w-full aspect-[16/10] sm:aspect-[4/3] overflow-hidden shrink-0" style="background: {{ $pTheme['card_stage_bg'] }};">
                            <img
                                src="{{ $product->main_image_url }}"
                                alt="{{ $product->name }}"
                                draggable="false"
                                loading="eager"
                                decoding="async"
                                class="w-full h-full {{ str_ends_with($product->main_image ?? '', '.png') ? 'object-contain p-3.5 sm:p-7 group-hover:scale-105' : 'object-cover group-hover:scale-105' }} transition-transform duration-500"
                            >
                            <div class="absolute top-2.5 left-2.5 sm:top-3.5 sm:left-3.5">
                                <span class="px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-full text-[10px] sm:text-[11px] font-bold shadow-sm" style="background-color: {{ $pTheme['accent_badge_bg'] }}; color: {{ $pTheme['accent_badge_text'] }};">
                                    {{ $pTheme['icon'] }} {{ $product->badge_text ?: $product->status_label }}
                                </span>
                            </div>
                            @if($isActive && $product->variants->count() > 0)
                                <span class="absolute bottom-2 right-2 sm:bottom-3 sm:right-3 px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[10px] sm:text-[11px] font-bold bg-white/95 text-[#1A3524] shadow-xs">
                                    {{ $product->variants->count() }} Varian
                                </span>
                            @endif
                        </a>

                        {{-- Product Info --}}
                        <div class="p-3.5 sm:p-6 flex-1 flex flex-col justify-between gap-2.5 sm:gap-4">
                            <div class="space-y-1.5 sm:space-y-2">
                                <div class="text-[9.5px] sm:text-[11px] font-bold uppercase tracking-[0.12em] text-[#9A7120] truncate">{{ $product->category }}</div>
                                <h3 class="font-display text-base sm:text-2xl text-[#1A3524] leading-snug">
                                    <a href="{{ route('product.show', $product->slug) }}" draggable="false" class="hover:underline">{{ $product->name }}</a>
                                </h3>
                                <p class="text-[11px] sm:text-sm text-[#5B6B60] leading-snug sm:leading-relaxed line-clamp-2 sm:line-clamp-3">
                                    {{ $product->short_description }}
                                </p>

                                @if($uniqueSizes->isNotEmpty())
                                    <div class="pt-0.5 sm:pt-1 flex flex-wrap gap-1 sm:gap-1.5">
                                        @foreach($uniqueSizes->take(3) as $size)
                                            <span class="px-2 py-0.5 sm:px-2.5 rounded-full text-[9.5px] sm:text-[11px] font-semibold bg-[#F7F5EE] border border-[#E0D8C8] text-[#1A3524]">
                                                {{ $size }}
                                            </span>
                                        @endforeach
                                        @if($uniqueSizes->count() > 3)
                                            <span class="sm:hidden px-2 py-0.5 rounded-full text-[9.5px] font-semibold bg-[#ECE5D8]/80 text-[#5B6B60]">
                                                +{{ $uniqueSizes->count() - 3 }}
                                            </span>
                                            <span class="hidden sm:inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#F7F5EE] border border-[#E0D8C8] text-[#1A3524]">
                                                {{ $uniqueSizes->get(3) }}
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <div class="pt-2.5 sm:pt-3 border-t border-[#ECE5D8] space-y-2 sm:space-y-2.5">
                                <div class="space-y-1">
                                    <div class="flex items-baseline justify-between gap-2">
                                        <span class="text-[10.5px] sm:text-xs text-[#5B6B60]">Harga mulai</span>
                                        @if($product->starting_price)
                                            <span class="font-bold text-xs sm:text-base text-[#1A3524]">Rp {{ number_format($product->starting_price, 0, ',', '.') }}</span>
                                        @else
                                            <span class="font-semibold text-xs sm:text-sm text-[#9A7120]">{{ $isActive ? 'Hubungi Sales' : 'Pre-Order' }}</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center justify-between gap-2 text-[10px] sm:text-[11px]">
                                        <span class="text-[#5B6B60]">Min. Order (MOQ)</span>
                                        <span class="font-bold text-[#9A7120] truncate">{{ $product->lowest_moq_label }}</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-1.5 sm:gap-2">
                                    <a href="{{ route('product.show', $product->slug) }}" draggable="false" class="btn-outline !py-1.5 sm:!py-2 !px-2.5 sm:!px-3 text-[11px] sm:text-xs">
                                        Detail
                                    </a>
                                    <a href="{{ route('product.show', $product->slug) }}#pesan-produk" draggable="false" class="btn-primary !py-1.5 sm:!py-2 !px-2.5 sm:!px-3 text-[11px] sm:text-xs">
                                        {{ $isActive ? 'Pesan' : 'Pre-Order' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Minimal Dot Indicators (Mobile & Tablet Swipe) --}}
            <div class="lg:hidden max-w-7xl mx-auto px-4 sm:px-8 mt-1 flex items-center justify-center">
                <div class="flex items-center justify-center gap-1.5" id="productDepthDots" role="tablist" aria-label="Indikator produk">
                    @foreach($products as $idx => $product)
                        <button
                            type="button"
                            data-depth-dot="{{ $idx }}"
                            aria-label="Lihat {{ $product->name }}"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            class="h-2 rounded-full transition-all duration-300 cursor-pointer {{ $idx === 0 ? 'w-6 bg-[#1A3524]' : 'w-2 bg-[#1A3524]/25 hover:bg-[#1A3524]/50' }}"
                        ></button>
                    @endforeach
                </div>
            </div>

            {{-- Desktop Rich Brand Guarantee & Comparison Strip --}}
            <div class="hidden lg:block max-w-7xl mx-auto px-8 mt-6">
                <div class="bg-[#1A3524] text-[#F7F5EE] rounded-2xl px-7 py-4.5 shadow-lg flex items-center justify-between gap-6">
                    <div class="grid grid-cols-3 gap-6 flex-1 divide-x divide-white/15">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full bg-[#DFC89F]/15 border border-[#DFC89F]/30 text-[#DFC89F] flex items-center justify-center text-sm shrink-0">✦</span>
                            <div class="leading-tight">
                                <div class="text-xs font-bold text-white">100% Alami Grade A</div>
                                <div class="text-[11px] text-[#F7F5EE]/70 mt-0.5">Tanpa bahan kimia tambahan</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 pl-6">
                            <span class="w-9 h-9 rounded-full bg-[#DFC89F]/15 border border-[#DFC89F]/30 text-[#DFC89F] flex items-center justify-center text-sm shrink-0">📦</span>
                            <div class="leading-tight">
                                <div class="text-xs font-bold text-white">1 kg hingga Jumbo Bag</div>
                                <div class="text-[11px] text-[#F7F5EE]/70 mt-0.5">Siap eceran, grosir &amp; custom B2B</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 pl-6">
                            <span class="w-9 h-9 rounded-full bg-[#DFC89F]/15 border border-[#DFC89F]/30 text-[#DFC89F] flex items-center justify-center text-sm shrink-0">🚚</span>
                            <div class="leading-tight">
                                <div class="text-xs font-bold text-white">Kirim Seluruh Indonesia</div>
                                <div class="text-[11px] text-[#F7F5EE]/70 mt-0.5">Tersedia sampel uji &amp; pasokan rutin</div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('catalog') }}#kalkulator-dosis" class="btn-sand !py-2.5 !px-5 text-xs shrink-0">
                        <span>Bandingkan &amp; Hitung Dosis</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. PROFIL PERUSAHAAN & KAPASITAS PRODUKSI --}}
    <section id="profil-perusahaan" class="py-10 sm:py-12 lg:py-14 mood-atmosphere-home scroll-mt-20 cv-auto-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-6 sm:space-y-12">
            {{-- Kapasitas Produksi Card (2x2 Compact Grid on Mobile) --}}
            <div id="kapasitas" class="reveal-scale bg-[#1A3524] text-[#F7F5EE] rounded-3xl sm:rounded-[2.25rem] p-5 sm:p-12 lg:p-14 shadow-xl scroll-mt-24">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-2 sm:gap-4 pb-4 sm:pb-8 border-b border-white/15">
                    <div>
                        <span class="text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#DFC89F]">Skala & Kesiapan Pasokan</span>
                        <h2 class="font-display text-2xl sm:text-5xl text-white mt-0.5 sm:mt-1">Kapasitas Produksi</h2>
                    </div>
                    <p class="text-xs sm:text-sm text-[#F7F5EE]/75 max-w-md line-clamp-2 sm:line-clamp-none">{{ $siteSettings['production_capacity_note'] }}</p>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-5 pt-4 sm:pt-8">
                    <div class="p-3.5 sm:p-6 rounded-2xl bg-white/7 border border-white/12 space-y-1 sm:space-y-2">
                        <div class="text-[10px] sm:text-xs uppercase tracking-wider text-[#DFC89F] font-bold">Kapasitas / Bulan</div>
                        <div class="font-display text-2xl sm:text-5xl text-white leading-none">
                            <span data-counter="{{ (int) $siteSettings['production_capacity_ton'] }}">0</span> ton
                        </div>
                        <div class="text-[11px] sm:text-xs text-[#F7F5EE]/70 leading-snug line-clamp-2">Rutin domestik &amp; siap ekspor</div>
                    </div>
                    <div class="p-3.5 sm:p-6 rounded-2xl bg-white/7 border border-white/12 space-y-1 sm:space-y-2">
                        <div class="text-[10px] sm:text-xs uppercase tracking-wider text-[#DFC89F] font-bold">Minimal Order</div>
                        <div class="font-display text-2xl sm:text-5xl text-white leading-none">{{ $siteSettings['min_order_display'] }}</div>
                        <div class="text-[11px] sm:text-xs text-[#F7F5EE]/70 leading-snug line-clamp-2">{{ $siteSettings['min_order_note'] }}</div>
                    </div>
                    <div class="p-3.5 sm:p-6 rounded-2xl bg-white/7 border border-white/12 space-y-1 sm:space-y-2">
                        <div class="text-[10px] sm:text-xs uppercase tracking-wider text-[#DFC89F] font-bold">Lini Produk</div>
                        <div class="font-display text-xl sm:text-4xl text-white leading-tight sm:pt-1">{{ $siteSettings['grain_variants_display'] }}</div>
                        <div class="text-[11px] sm:text-xs text-[#F7F5EE]/70 leading-snug line-clamp-2">{{ $siteSettings['grain_variants_note'] }}</div>
                    </div>
                    <div class="p-3.5 sm:p-6 rounded-2xl bg-white/7 border border-white/12 space-y-1 sm:space-y-2">
                        <div class="text-[10px] sm:text-xs uppercase tracking-wider text-[#DFC89F] font-bold">Kemasan</div>
                        <div class="font-display text-xl sm:text-4xl text-white leading-tight sm:pt-1">{{ $siteSettings['packaging_range_display'] }}</div>
                        <div class="text-[11px] sm:text-xs text-[#F7F5EE]/70 leading-snug line-clamp-2">{{ $siteSettings['packaging_range_note'] }}</div>
                    </div>
                </div>
            </div>

            {{-- Tentang Kami & Identitas Usaha --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-10 lg:gap-14 items-center">
                {{-- Left: Narrative + Facility Photo --}}
                <div class="lg:col-span-6 reveal-left space-y-4 sm:space-y-6">
                    <div class="space-y-2 sm:space-y-3">
                        <div class="flex items-center gap-2.5 sm:gap-3">
                            <span class="w-6 sm:w-8 h-0.5 bg-[#9A7120]"></span>
                            <span class="text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#9A7120]">Profil Perusahaan</span>
                        </div>
                        <h2 class="font-display text-2xl sm:text-4xl lg:text-[2.85rem] leading-[1.12] text-[#1A3524]">
                            {{ $siteSettings['about_title'] }}
                        </h2>
                        <p class="text-xs sm:text-base text-[#45564B] leading-relaxed">
                            {{ $siteSettings['about_description'] }}
                        </p>
                    </div>

                    <div class="aspect-[16/9] sm:aspect-[16/10] rounded-2xl sm:rounded-[2rem] overflow-hidden border border-[#E0D8C8] shadow-md bg-[#ECE5D8]">
                        <img
                            src="{{ \App\Models\Product::resolveAssetUrl($siteSettings['facility_image'], 'images/site/facility.jpg') }}"
                            alt="Fasilitas Pengolahan & Kontrol Mutu {{ $siteSettings['company_name'] }}"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                        >
                    </div>
                </div>

                {{-- Right: Company Identity Metadata Card --}}
                <div class="lg:col-span-6 reveal-right space-y-3.5 sm:space-y-6">
                    <div class="bg-white rounded-2xl sm:rounded-[2rem] border border-[#E0D8C8] p-4 sm:p-9 shadow-sm">
                        <div class="pb-3 sm:pb-4 border-b border-[#ECE5D8] flex items-center justify-between gap-2.5">
                            <div class="min-w-0">
                                <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] text-[#5B6B60]">Nama Usaha</div>
                                <div class="font-display text-lg sm:text-2xl text-[#1A3524] mt-0.5 truncate">{{ $siteSettings['company_name'] }}</div>
                            </div>
                            <span class="px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-full bg-[#1A3524] text-[#DFC89F] text-[10px] sm:text-[11px] font-bold shrink-0">
                                {{ $siteSettings['brand_motto'] }}
                            </span>
                        </div>

                        <div class="py-3 sm:py-4 grid grid-cols-2 gap-3 sm:gap-4 border-b border-[#ECE5D8]">
                            <div>
                                <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] text-[#5B6B60]">Asal</div>
                                <div class="text-sm sm:text-base font-bold text-[#1A3524] mt-0.5">{{ $siteSettings['origin_country'] }}</div>
                            </div>
                            <div>
                                <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] text-[#5B6B60]">Berdiri</div>
                                <div class="text-sm sm:text-base font-bold text-[#1A3524] mt-0.5">{{ $siteSettings['founded_year'] }}</div>
                            </div>
                        </div>

                        {{-- Expandable on Mobile, Always Open on Tablet/Desktop --}}
                        <div id="profileMoreDetails" class="hidden sm:block divide-y divide-[#ECE5D8]">
                            <div class="py-3 sm:py-4">
                                <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] text-[#5B6B60]">Bidang Usaha</div>
                                <div class="text-sm sm:text-base font-bold text-[#1A3524] mt-0.5">{{ $siteSettings['business_field'] }}</div>
                            </div>
                            <div class="py-3 sm:py-4">
                                <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] text-[#5B6B60]">Produk Utama</div>
                                <div class="text-sm sm:text-base font-bold text-[#1A3524] mt-0.5">{{ $siteSettings['main_product_summary'] }}</div>
                            </div>
                            <div class="pt-3 sm:pt-4">
                                <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] text-[#5B6B60]">Alamat Operasional</div>
                                <div class="text-xs sm:text-base font-semibold text-[#1A3524] mt-0.5 leading-relaxed">{{ $siteSettings['address'] }}</div>
                            </div>
                        </div>

                        <button
                            type="button"
                            data-mobile-toggle="profileMoreDetails"
                            data-label-closed="Lihat bidang usaha & alamat lengkap"
                            data-label-open="Tutup detail profil"
                            aria-expanded="false"
                            class="sm:hidden mt-3 w-full py-2 px-3 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-bold text-[#1A3524] flex items-center justify-center gap-1.5 cursor-pointer"
                        >
                            <span data-toggle-label>Lihat bidang usaha &amp; alamat lengkap</span>
                            <svg class="w-3.5 h-3.5 mobile-toggle-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/></svg>
                        </button>
                    </div>

                    @php
                        $trustMarqueeItems = [
                            '100% Alami Tanpa Kimia',
                            'Mutu Grade A',
                            'Asli Indonesia',
                            'Siap Kirim Nasional & Ekspor',
                        ];
                    @endphp
                    <div class="relative bg-white rounded-2xl border border-[#E0D8C8] shadow-xs overflow-hidden py-3" aria-label="Jaminan mutu PT Borneo Island">
                        {{-- Soft Edge Fades Inside Card --}}
                        <div class="pointer-events-none absolute inset-y-0 left-0 w-8 sm:w-12 bg-gradient-to-r from-white via-white/85 to-transparent z-10" aria-hidden="true"></div>
                        <div class="pointer-events-none absolute inset-y-0 right-0 w-8 sm:w-12 bg-gradient-to-l from-white via-white/85 to-transparent z-10" aria-hidden="true"></div>

                        <div class="trust-marquee-track">
                            @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                                <div class="trust-marquee-group" @if($loopCopy === 1) aria-hidden="true" @endif>
                                    @foreach($trustMarqueeItems as $item)
                                        <span class="inline-flex items-center gap-1.5 text-xs sm:text-[13px] font-bold text-[#1A3524] whitespace-nowrap">
                                            <span class="w-4.5 h-4.5 rounded-full bg-[#1A3524] text-[#DFC89F] inline-flex items-center justify-center text-[10px] shrink-0">✓</span>
                                            <span>{{ $item }}</span>
                                        </span>
                                        <span class="text-[#C99D44]/60 text-xs select-none" aria-hidden="true">✦</span>
                                    @endforeach
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. TIM PRODUSEN & DEVELOPER (2-TAB 3D DEPTH HORIZONTAL CAROUSEL + INLINE EXPAND DETAIL) --}}
    @php
        $teamGroups = [
            'produsen' => [
                'label' => 'Produsen',
                'initial_index' => 0,
                'summary_eyebrow' => 'Tim Produksi · Kalimantan Selatan',
                'summary_title' => 'Dikelola Langsung dari Sortir Hingga Pengiriman',
                'summary_text' => 'Seluruh lini bahan baku alami PT Borneo Island—Bubuk Cangkang Kerang, Bonggol Jagung Kering, dan Bubuk Daun Pisang Kering—diolah langsung oleh tim kami dengan sortir bahan murni, pengeringan kadar air rendah, serta pengemasan higienis siap kirim ke seluruh Indonesia.',
                'summary_badges' => ['Sortir Grade A', 'Kadar Air ≤ 2%', 'Kapasitas 100 Ton/Bln'],
                'members' => [
                    [
                        'name' => 'Muhammad Rifki',
                        'role' => 'Leader · Kepala Produksi & Mutu',
                        'task' => 'Memimpin tim produksi, menjaga standar Grade A, dan koordinasi pemasok.',
                        'bio' => 'Leader dan penanggung jawab utama operasional produksi PT Borneo Island untuk memastikan seluruh lini bahan baku memenuhi standar mutu dan kapasitas pasok.',
                        'responsibilities' => [
                            'Memimpin operasional & standar kualitas 3 lini bahan baku alami',
                            'Koordinasi pemasok pesisir & hasil panen lokal Nusantara',
                            'Pengawasan kapasitas produksi hingga 100 ton/bulan',
                        ],
                        'focus' => 'Leader & Standar Mutu',
                        'location' => 'Kalimantan Selatan',
                        'photo' => 'images/team/produsen-3.svg',
                    ],
                    [
                        'name' => 'Hafifatun Nida',
                        'role' => 'Sortir & Pengolahan',
                        'task' => 'Menjaga pencucian, pengeringan kadar air rendah, dan kehalusan giling.',
                        'bio' => 'Memimpin tahap penyortiran dan pengeringan terkontrol agar setiap bahan baku bersih, tidak menggumpal, dan bebas jamur.',
                        'responsibilities' => [
                            'Sortir bahan baku murni bebas kotoran & kontaminan',
                            'Kontrol pengeringan kadar air rendah (maks. 2%)',
                            'Pengayakan kehalusan halus 10–50 µm & kasar 50–100 µm',
                        ],
                        'focus' => 'Kontrol Mutu Grade A',
                        'location' => 'Kalimantan Selatan',
                        'photo' => 'images/team/produsen-2.svg',
                    ],
                    [
                        'name' => 'Vera Sapitri',
                        'role' => 'Penjualan & Layanan Mitra',
                        'task' => 'Melayani pemesanan langsung, konsultasi kemasan, dan grosir B2B.',
                        'bio' => 'Membantu petani, toko tani, UMKM, dan pabrik memilih ukuran kemasan yang pas serta menyiapkan sampel hingga penawaran resmi.',
                        'responsibilities' => [
                            'Layanan konsultasi & pemesanan langsung via WhatsApp',
                            'Penyiapan sampel uji 1 kg & dokumen penawaran B2B',
                            'Pendampingan kerja sama distributor & kelompok tani',
                        ],
                        'focus' => 'Sales & Kemitraan',
                        'location' => 'Kalimantan Selatan',
                        'photo' => 'images/team/produsen-4.svg',
                    ],
                    [
                        'name' => 'Sipa Para Dila',
                        'role' => 'Quality Control & Administrasi',
                        'task' => 'Memeriksa mutu akhir produk, pencatatan stok, dan administrasi pesanan.',
                        'bio' => 'Memastikan setiap batch bahan baku melewati pengecekan akhir kebersihan & kadar air sekaligus mengelola pencatatan stok, nota, serta dokumen pengiriman.',
                        'responsibilities' => [
                            'Pengecekan kualitas akhir (QC) & keseragaman tiap batch produksi',
                            'Pencatatan stok gudang, administrasi pesanan, & invoice resmi',
                            'Penyiapan dokumen mutu & kelengkapan pengiriman mitra B2B',
                        ],
                        'focus' => 'Quality Control & Admin',
                        'location' => 'Kalimantan Selatan',
                        'photo' => 'images/team/produsen-5.svg',
                    ],
                    [
                        'name' => 'Dwi Shinta Fitriani',
                        'role' => 'Pengemasan & Logistik',
                        'task' => 'Menangani kemasan 1 kg hingga Jumbo Bag & pengiriman seluruh Indonesia.',
                        'bio' => 'Memastikan setiap pesanan dikemas kedap lembap secara rapi dan dikirim tepat waktu dari eceran hingga partai besar.',
                        'responsibilities' => [
                            'Pengemasan pouch 1 kg, karung 25–50 kg, & Jumbo Bag',
                            'Penyiapan kemasan custom / private label mitra B2B',
                            'Koordinasi ekspedisi darat & laut ke seluruh Indonesia',
                        ],
                        'focus' => 'Kemasan & Distribusi',
                        'location' => 'Banjarmasin, Kalsel',
                        'photo' => 'images/team/produsen-6.svg',
                    ],
                ],
            ],
            'developer' => [
                'label' => 'Developer',
                'initial_index' => 0,
                'summary_eyebrow' => 'Tim Digital · Pengembangan Website',
                'summary_title' => 'Katalog Interaktif untuk Kemudahan Pemesanan',
                'summary_text' => 'Website katalog resmi PT Borneo Island dirancang agar petani, UMKM, toko tani, hingga mitra industri dapat melihat spesifikasi 3 lini produk, menghitung kebutuhan dosis, bertanya ke Asisten AI, dan memesan langsung via WhatsApp dengan nyaman di HP maupun desktop.',
                'summary_badges' => ['Ringan di HP & Desktop', 'Kalkulator & Asisten AI', 'Pemesanan Langsung WA'],
                'members' => [
                    [
                        'name' => 'Muhammad Faisal',
                        'role' => 'Lead Web Developer',
                        'task' => 'Merancang arsitektur website, backend Laravel, dan fitur pemesanan.',
                        'bio' => 'Mengembangkan fondasi sistem katalog, pemesanan terhubung WhatsApp, serta manajemen data produk agar cepat dan andal.',
                        'responsibilities' => [
                            'Arsitektur aplikasi web & database katalog produk/varian',
                            'Alur pemesanan langsung & integrasi pesan WhatsApp otomatis',
                            'Keamanan sistem, performa halaman, & pengujian otomatis',
                        ],
                        'focus' => 'Full-Stack Architecture',
                        'location' => 'Laravel · PHP · SQLite',
                        'photo' => 'images/team/muhammad-faisal.png',
                    ],
                    [
                        'name' => 'Siti Aisyah',
                        'role' => 'UI/UX & Frontend',
                        'task' => 'Mendesain antarmuka, katalog interaktif, dan tampilan mobile ringkas.',
                        'bio' => 'Merancang identitas visual organik PT Borneo Island agar terasa modern, hangat, dan mudah dipahami di layar HP maupun desktop.',
                        'responsibilities' => [
                            'Desain sistem visual, tipografi, & nuansa 3 produk alami',
                            'Optimasi tata letak responsif & navigasi ringkas di HP',
                            'Interaksi carousel 3D, galeri produk, & animasi halus',
                        ],
                        'focus' => 'Desain & Pengalaman Pengguna',
                        'location' => 'Tailwind · CSS · JS',
                        'photo' => 'images/team/dev-4.svg',
                    ],
                    [
                        'name' => 'Noor Azizatun Afifah',
                        'role' => 'AI & Integrasi Sistem',
                        'task' => 'Mengembangkan Asisten AI, kalkulator dosis, dan panel admin.',
                        'bio' => 'Membangun fitur cerdas untuk membantu calon pembeli menghitung kebutuhan pengapuran dan bertanya seputar produk kapan saja.',
                        'responsibilities' => [
                            'Integrasi Asisten AI berbasis konteks katalog produk resmi',
                            'Kalkulator kebutuhan dosis pengapuran sawah & kebun',
                            'Dashboard admin untuk kelola produk, ulasan, & pesanan',
                        ],
                        'focus' => 'AI & Fitur Interaktif',
                        'location' => 'Groq AI · Admin CMS',
                        'photo' => 'images/team/dev-5.svg',
                    ],
                    [
                        'name' => 'Nor Ain',
                        'role' => 'Konten & Quality Assurance',
                        'task' => 'Mengelola data katalog produk, uji tampilan HP, dan kelancaran alur.',
                        'bio' => 'Memastikan informasi spesifikasi 3 lini produk tersaji akurat serta seluruh fitur berjalan lancar di berbagai ukuran layar.',
                        'responsibilities' => [
                            'Kurasi informasi spesifikasi, varian kemasan, & video panduan',
                            'Pengujian tampilan responsif lintas perangkat HP & desktop',
                            'Validasi alur pemesanan, ulasan, serta konsistensi konten',
                        ],
                        'focus' => 'Konten & Pengujian Web',
                        'location' => 'QA · Katalog Digital',
                        'photo' => 'images/team/dev-2.svg',
                    ],
                ],
            ],
        ];
    @endphp
    <section id="tim-kami" class="py-10 sm:py-12 lg:py-14 section-stone-blend scroll-mt-20 overflow-hidden cv-auto-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-3 sm:mb-6">
                <div class="reveal space-y-1 sm:space-y-2">
                    <span class="inline-block text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#9A7120]">Di Balik PT Borneo Island</span>
                    <h2 class="font-display text-2xl sm:text-4xl lg:text-5xl text-[#1A3524] leading-tight">
                        Tim Produsen &amp; Developer
                    </h2>
                    <p class="hidden sm:block text-sm text-[#5B6B60] max-w-xl">
                        Pilih tab di samping untuk mengenal pihak yang memproduksi bahan baku alami sekaligus pengembang website ini.
                    </p>
                </div>

                {{-- 2-Part Tab Switcher: Produsen | Developer --}}
                <div class="flex items-center justify-between sm:justify-end gap-2.5 sm:gap-3">
                    <div class="inline-flex items-center p-1 rounded-full bg-white border border-[#E0D8C8] shadow-xs" role="tablist" aria-label="Pilih tim">
                        <button
                            type="button"
                            role="tab"
                            aria-selected="true"
                            data-team-tab="produsen"
                            class="px-4 sm:px-5 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-bold transition-all duration-300 cursor-pointer bg-[#1A3524] text-[#F7F5EE] shadow-xs"
                        >
                            Produsen
                        </button>
                        <button
                            type="button"
                            role="tab"
                            aria-selected="false"
                            data-team-tab="developer"
                            class="px-4 sm:px-5 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-bold transition-all duration-300 cursor-pointer text-[#5B6B60] hover:text-[#1A3524]"
                        >
                            Developer
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- 4-Col Interactive Desktop Stage + Mobile 3D Depth Swipeable Panels --}}
        @foreach($teamGroups as $groupKey => $group)
            @php
                $initIdx = min($group['initial_index'] ?? 0, max(0, count($group['members']) - 1));
                $initialMember = $group['members'][$initIdx];
            @endphp
            <div data-team-panel="{{ $groupKey }}" data-team-initial="{{ $initIdx }}" data-team-members='@json($group["members"])' class="{{ $groupKey === 'produsen' ? 'team-panel-enter' : 'hidden' }}">
                <div data-team-track="{{ $groupKey }}" data-member-count="{{ count($group['members']) }}" style="--team-cols: {{ count($group['members']) }};" class="team-depth-track no-scrollbar" aria-label="Daftar {{ $group['label'] }} dapat digeser ke samping">
                    @foreach($group['members'] as $mIdx => $person)
                        <article
                            data-team-card
                            data-team-index="{{ $mIdx }}"
                            class="team-depth-card cursor-pointer {{ $mIdx === $initIdx ? 'is-centered' : '' }}"
                        >
                            <div class="team-card-inner">
                                {{-- Cutout Portrait without Background --}}
                                <div class="team-portrait-wrap select-none" data-team-portrait>
                                    <img
                                        src="{{ \App\Models\Product::resolveAssetUrl($person['photo']) }}"
                                        alt="{{ $person['name'] }} — {{ $person['role'] }}"
                                        loading="lazy"
                                        decoding="async"
                                        class="team-cutout-img h-full w-auto max-w-full object-contain object-bottom pointer-events-none"
                                    >
                                </div>

                                {{-- Floating Card: Slides from BELOW -> RIGHT SIDE on Click (Mobile) / Highlights Active (Desktop) --}}
                                <div class="team-nameplate bg-white/98 rounded-xl sm:rounded-2xl border border-[#E0D8C8] px-3 py-2.5 sm:px-4 sm:py-3" data-team-plate>
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex-1 min-w-0">
                                            <h3 class="font-display text-[15px] sm:text-lg text-[#1A3524] leading-snug">
                                                {{ $person['name'] }}
                                            </h3>
                                            <div class="team-role-text text-[11px] sm:text-xs font-bold text-[#9A7120] mt-0.5">
                                                {{ $person['role'] }}
                                            </div>
                                        </div>
                                        <button
                                            type="button"
                                            data-team-close
                                            aria-label="Tutup detail {{ $person['name'] }}"
                                            class="team-close-btn w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#F7F5EE] hover:bg-[#1A3524] text-[#1A3524] hover:text-white border border-[#E0D8C8] items-center justify-center text-xs font-bold shrink-0 transition cursor-pointer"
                                        >
                                            ✕
                                        </button>
                                    </div>

                                    {{-- Concise Summary (Visible When Collapsed) --}}
                                    <p class="team-summary-task text-[10.5px] sm:text-[11.5px] text-[#5B6B60] leading-snug pt-1 line-clamp-2">
                                        {{ $person['task'] }}
                                    </p>
                                    <div class="team-tap-hint text-[10px] font-semibold text-[#1A3524]/55 pt-1.5">
                                        Ketuk untuk info lengkap
                                    </div>

                                    {{-- Full Detailed Info (Compact on Mobile so Portrait & Card Balance 1:1) --}}
                                    <div class="team-extra-detail pt-1.5 sm:pt-3 mt-1.5 sm:mt-2.5 border-t border-[#ECE5D8] space-y-1.5 sm:space-y-3">
                                        <p class="hidden sm:block text-xs text-[#45564B] leading-relaxed">
                                            {{ $person['bio'] }}
                                        </p>

                                        <div class="space-y-1">
                                            <div class="text-[9.5px] sm:text-[10px] font-bold uppercase tracking-[0.12em] text-[#9A7120]">Tugas Utama</div>
                                            <ul class="space-y-1 text-[10.5px] sm:text-xs text-[#1A2E21]">
                                                @foreach($person['responsibilities'] as $resp)
                                                    <li class="flex items-start gap-1.5 leading-snug">
                                                        <span class="text-[#1A3524] font-bold shrink-0">•</span>
                                                        <span>{{ $resp }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-1 pt-0.5 sm:pt-1">
                                            <span class="px-2 py-0.5 rounded-full bg-[#F7F5EE] border border-[#E0D8C8] text-[9.5px] sm:text-[11px] font-semibold text-[#1A3524]">
                                                ✦ {{ $person['focus'] }}
                                            </span>
                                            <span class="hidden sm:inline-block px-2 py-0.5 rounded-full bg-[#ECE5D8]/75 text-[11px] font-medium text-[#5B6B60]">
                                                {{ $person['location'] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Desktop 2-Column Rich Editorial Spotlight + Team Commitment Panel --}}
                <div class="hidden lg:grid lg:grid-cols-12 gap-6 max-w-7xl mx-auto px-8 mt-6 items-stretch">
                    {{-- Left: Dynamic Active Member Spotlight Card --}}
                    <div data-team-spotlight class="lg:col-span-7 bg-white rounded-3xl border border-[#E0D8C8] p-7 shadow-sm flex flex-col justify-between gap-5">
                        <div class="space-y-4">
                            <div class="flex items-start justify-between gap-4 pb-4 border-b border-[#ECE5D8]">
                                <div>
                                    <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.14em] text-[#9A7120]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#9A7120]"></span>
                                        <span data-sp-counter>Anggota {{ $initIdx + 1 }} dari {{ count($group['members']) }}</span>
                                    </div>
                                    <h3 data-sp-name class="font-display text-2xl text-[#1A3524] mt-1 leading-tight">
                                        {{ $initialMember['name'] }}
                                    </h3>
                                    <div data-sp-role class="text-sm font-bold text-[#9A7120] mt-0.5">
                                        {{ $initialMember['role'] }}
                                    </div>
                                </div>

                                <div class="flex flex-wrap justify-end gap-1.5 shrink-0 max-w-[230px]">
                                    <span data-sp-focus class="px-3 py-1 rounded-full bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-semibold text-[#1A3524]">
                                        ✦ {{ $initialMember['focus'] }}
                                    </span>
                                    <span data-sp-location class="px-3 py-1 rounded-full bg-[#ECE5D8]/80 text-xs font-medium text-[#5B6B60]">
                                        {{ $initialMember['location'] }}
                                    </span>
                                </div>
                            </div>

                            <p data-sp-bio class="text-sm text-[#45564B] leading-relaxed">
                                {{ $initialMember['bio'] }}
                            </p>

                            <div class="space-y-2">
                                <div class="text-[10.5px] font-bold uppercase tracking-[0.14em] text-[#9A7120]">Tanggung Jawab Utama</div>
                                <ul data-sp-responsibilities class="grid grid-cols-1 gap-2">
                                    @foreach($initialMember['responsibilities'] as $resp)
                                        <li class="flex items-center gap-2.5 text-xs text-[#1A2E21] bg-[#F7F5EE]/85 border border-[#ECE5D8] rounded-xl px-3.5 py-2">
                                            <span class="w-5 h-5 rounded-full bg-[#1A3524] text-[#DFC89F] flex items-center justify-center text-[10px] font-bold shrink-0">✓</span>
                                            <span>{{ $resp }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="text-[11px] text-[#5B6B60] flex items-center justify-between pt-2 border-t border-[#ECE5D8]">
                            <span>Klik profil anggota di atas untuk melihat detail lainnya</span>
                            <span class="font-semibold text-[#1A3524]">Tim {{ $group['label'] }}</span>
                        </div>
                    </div>

                    {{-- Right: Deep Forest Team Summary Card --}}
                    <div class="lg:col-span-5 relative overflow-hidden bg-[#1A3524] text-[#F7F5EE] rounded-3xl p-7 shadow-lg flex flex-col justify-between gap-6">
                        <div class="pointer-events-none absolute -top-20 -right-20 w-64 h-64 rounded-full" style="background: radial-gradient(circle, rgba(223, 200, 159, 0.22) 0%, transparent 70%);"></div>
                        <div class="relative z-10 space-y-3">
                            <span class="inline-block text-[11px] font-bold uppercase tracking-[0.16em] text-[#DFC89F]">
                                {{ $group['summary_eyebrow'] }}
                            </span>
                            <h3 class="font-display text-2xl text-white leading-snug">
                                {{ $group['summary_title'] }}
                            </h3>
                            <p class="text-sm text-[#F7F5EE]/80 leading-relaxed">
                                {{ $group['summary_text'] }}
                            </p>
                        </div>

                        <div class="relative z-10 flex flex-wrap gap-2 pt-4 border-t border-white/15">
                            @foreach($group['summary_badges'] as $badge)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/10 border border-[#DFC89F]/30 text-xs font-semibold text-[#DFC89F]">
                                    <span>✓</span>
                                    <span class="text-[#F7F5EE]">{{ $badge }}</span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Mobile & Tablet Indicator Dots + Deskripsi Tim di Bawah Carousel --}}
                <div class="lg:hidden max-w-4xl mx-auto px-4 sm:px-8 mt-1 sm:mt-2 space-y-4 sm:space-y-5">
                    <div class="flex flex-col items-center gap-1.5">
                        <div class="flex items-center justify-center gap-1.5" role="tablist" aria-label="Navigasi anggota {{ $group['label'] }}">
                            @foreach($group['members'] as $dIdx => $dotPerson)
                                <button
                                    type="button"
                                    data-team-dot="{{ $dIdx }}"
                                    aria-label="Lihat {{ $dotPerson['name'] }}"
                                    class="h-2 rounded-full transition-all duration-300 cursor-pointer {{ $dIdx === $initIdx ? 'w-6 bg-[#1A3524]' : 'w-2 bg-[#1A3524]/25 hover:bg-[#1A3524]/50' }}"
                                ></button>
                            @endforeach
                        </div>
                        <span class="text-[11px] text-[#5B6B60]/85 sm:hidden">
                            ← Geser ke samping atau ketuk kartu untuk detail →
                        </span>
                    </div>

                    <div class="bg-white/96 rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-6 shadow-xs text-center sm:text-left">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 sm:gap-6">
                            <div class="space-y-1.5 sm:space-y-2 flex-1">
                                <span class="inline-block text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] text-[#9A7120]">
                                    {{ $group['summary_eyebrow'] }}
                                </span>
                                <h3 class="font-display text-lg sm:text-xl text-[#1A3524] leading-snug">
                                    {{ $group['summary_title'] }}
                                </h3>
                                <p class="text-xs sm:text-sm text-[#45564B] leading-relaxed">
                                    {{ $group['summary_text'] }}
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-1.5 sm:gap-2 mt-3.5 pt-3 border-t border-[#ECE5D8]">
                            @foreach($group['summary_badges'] as $badge)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#F7F5EE] border border-[#E0D8C8] text-[10.5px] sm:text-xs font-semibold text-[#1A3524]">
                                    <span class="text-[#9A7120]">✓</span>
                                    <span>{{ $badge }}</span>
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- 5. KEUNGGULAN BISNIS & ALUR PENGOLAHAN HIGIENIS --}}
    <section class="py-10 sm:py-12 lg:py-14 bg-[#F7F5EE] cv-auto-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-8 sm:space-y-12">
            {{-- 6 Business Advantages + Desktop 3-Product Visual Showcase --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-10 lg:gap-12 items-center">
                <div class="hidden lg:block lg:col-span-5 reveal-left">
                    {{-- 3-Line Natural Raw Materials Collage + Official PT Seal --}}
                    <div class="flex flex-col items-center text-center gap-6 max-w-md mx-auto">
                        <div class="relative w-full rounded-[2rem] bg-white p-3.5 shadow-xl border border-[#E0D8C8]">
                            <div class="grid grid-cols-2 gap-2.5">
                                {{-- Lini 1: Bubuk Cangkang Kerang --}}
                                <a href="{{ route('product.show', 'bubuk-cangkang-kerang') }}" class="group relative col-span-2 aspect-[16/9] rounded-2xl overflow-hidden bg-[#F7F5EE] block">
                                    <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/bubuk-halus-macro.jpg') }}" alt="Bubuk Cangkang Kerang Alami PT Borneo Island" loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                                    <div class="absolute inset-0 bg-gradient-to-b from-[#13281B]/45 via-transparent to-[#13281B]/25 pointer-events-none"></div>
                                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-sm text-[11px] font-bold text-[#1A3524] shadow-xs">
                                        Bubuk Cangkang Kerang
                                    </span>
                                </a>

                                {{-- Lini 2: Bonggol Jagung Kering --}}
                                <a href="{{ route('product.show', 'bonggol-jagung-kering') }}" class="group relative aspect-square rounded-2xl overflow-hidden bg-[#FAF5E8] block">
                                    <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/bonggol-jagung-kering.jpg') }}" alt="Bonggol Jagung Kering Alami PT Borneo Island" loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#13281B]/65 via-transparent to-transparent pointer-events-none"></div>
                                    <span class="absolute bottom-2.5 left-2.5 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-sm text-[10.5px] font-bold text-[#1A3524] shadow-xs">
                                        Bonggol Jagung
                                    </span>
                                </a>

                                {{-- Lini 3: Bubuk Daun Pisang Kering --}}
                                <a href="{{ route('product.show', 'bubuk-daun-pisang-kering') }}" class="group relative aspect-square rounded-2xl overflow-hidden bg-[#EFF5EB] block">
                                    <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/daun-pisang-bubuk.jpg') }}" alt="Bubuk Daun Pisang Kering Alami PT Borneo Island" loading="lazy" decoding="async" class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#13281B]/65 via-transparent to-transparent pointer-events-none"></div>
                                    <span class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-sm text-[10.5px] font-bold text-[#1A3524] shadow-xs">
                                        Daun Pisang
                                    </span>
                                </a>
                            </div>

                            {{-- Centered Official PT Borneo Island Quality Seal --}}
                            <div class="pointer-events-none absolute left-1/2 top-[53%] -translate-x-1/2 -translate-y-1/2 z-10 w-[76px] h-[76px] rounded-full bg-white p-1.5 shadow-xl border border-[#E0D8C8] flex items-center justify-center">
                                <img src="{{ asset('images/brand/logo-pt.svg') }}" alt="Segel Resmi {{ $siteSettings['company_name'] }}" width="64" height="64" class="w-full h-full rounded-full">
                            </div>

                            <div class="absolute -bottom-3.5 left-1/2 -translate-x-1/2 z-10 whitespace-nowrap bg-[#1A3524] text-[#DFC89F] text-xs font-bold px-5 py-2 rounded-full shadow-lg">
                                ✦ 3 Lini Bahan Baku Alami Indonesia
                            </div>
                        </div>

                        <p class="text-xs text-[#5B6B60] max-w-sm pt-2 leading-relaxed">
                            Cangkang Kerang, Bonggol Jagung Kering, dan Daun Pisang Kering — seluruhnya diproses higienis standar mutu Grade A oleh {{ $siteSettings['company_name'] }}.
                        </p>
                    </div>
                </div>

                @php
                    $allAdvantages = [
                        ['100% Alami Tanpa Kimia', 'Cangkang kerang, bonggol jagung, dan daun pisang kering murni dari alam Indonesia.'],
                        ['Kadar Air Rendah & Higienis', 'Pengeringan terkontrol agar tetap kering, tidak menggumpal, bebas jamur, dan awet disimpan.'],
                        ['Standar Mutu Grade A', 'Setiap produk melewati sortir ketat, penggilingan presisi, dan QC sebelum dikemas.'],
                        ['Kemasan Fleksibel & OEM', 'Tersedia 1 kg, 10 kg, karung 25–50 kg, hingga Jumbo Bag & private label B2B.'],
                        ['Solusi Lintas Sektor', 'Pertanian, perkebunan, peternakan, perikanan, briket biomassa, cat litter, & industri.'],
                        ['Transparansi Bukti Mutu', 'Ringkasan spesifikasi teknis, sampel uji, dan dukungan dokumen tersedia atas permintaan.'],
                    ];
                @endphp

                <div class="lg:col-span-7 reveal-right space-y-4 sm:space-y-6">
                    <div class="space-y-1 sm:space-y-2">
                        <span class="text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#9A7120]">Keunggulan Bisnis Kami</span>
                        <h2 class="font-display text-2xl sm:text-4xl lg:text-[2.65rem] leading-[1.12] text-[#1A3524]">
                            Alami, higienis, siap skala kecil hingga industri.
                        </h2>
                    </div>

                    <div class="space-y-2.5 sm:space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 sm:gap-4">
                            @foreach(array_slice($allAdvantages, 0, 2) as $i => [$title, $desc])
                                <div class="bg-white rounded-2xl border border-[#E0D8C8] p-3.5 sm:p-5 space-y-1 card-lift">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[11px] font-bold text-[#9A7120]">0{{ $i + 1 }}</span>
                                        <h3 class="font-sans font-bold text-sm sm:text-base text-[#1A3524]">{{ $title }}</h3>
                                    </div>
                                    <p class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed">{{ $desc }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div id="moreAdvantages" class="hidden sm:block">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 sm:gap-4">
                                @foreach(array_slice($allAdvantages, 2) as $i => [$title, $desc])
                                    <div class="bg-white rounded-2xl border border-[#E0D8C8] p-3.5 sm:p-5 space-y-1 card-lift">
                                        <div class="flex items-center gap-2">
                                            <span class="text-[11px] font-bold text-[#9A7120]">0{{ $i + 3 }}</span>
                                            <h3 class="font-sans font-bold text-sm sm:text-base text-[#1A3524]">{{ $title }}</h3>
                                        </div>
                                        <p class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed">{{ $desc }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <button
                            type="button"
                            data-mobile-toggle="moreAdvantages"
                            data-label-closed="Lihat 4 keunggulan lainnya"
                            data-label-open="Tampilkan lebih ringkas"
                            aria-expanded="false"
                            class="sm:hidden w-full py-2.5 px-4 rounded-xl bg-white border border-[#E0D8C8] text-xs font-bold text-[#1A3524] flex items-center justify-center gap-1.5 cursor-pointer"
                        >
                            <span data-toggle-label>Lihat 4 keunggulan lainnya</span>
                            <svg class="w-3.5 h-3.5 mobile-toggle-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- 4-Step Hygienic Processing Flow (Compact Vertical Stepper on Mobile) --}}
            <div class="pt-6 sm:pt-8 border-t border-[#E0D8C8]">
                <div class="reveal mb-4 sm:mb-8">
                    <span class="text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#9A7120]">Alur Pengolahan Higienis</span>
                    <h3 class="font-display text-xl sm:text-3xl text-[#1A3524] mt-0.5 sm:mt-1">Dari Nusantara hingga Siap Kirim</h3>
                </div>
                <div class="bg-white rounded-2xl border border-[#E0D8C8] divide-y divide-[#ECE5D8] sm:bg-transparent sm:border-0 sm:divide-y-0 sm:grid sm:grid-cols-2 lg:grid-cols-4 sm:gap-5">
                    @foreach([
                        ['01', 'Sortir Bahan Baku', 'Memilih cangkang kerang, bonggol jagung, dan daun pisang pilihan dari pemasok lokal Nusantara.'],
                        ['02', 'Cuci & Pengeringan', 'Dibersihkan menyeluruh lalu dikeringkan terkontrol agar kadar air rendah & bebas jamur.'],
                        ['03', 'Giling & Proses Presisi', 'Diproses sesuai spesifikasi kehalusan bubuk maupun bahan baku siap olah.'],
                        ['04', 'QC Grade A & Kemas', 'Cek mutu ketat lalu dikemas kedap lembap mulai 1 kg, karung 25–50 kg, hingga Jumbo Bag.'],
                    ] as $i => [$num, $t, $d])
                        <div class="group reveal delay-{{ $i + 1 }} card-lift card-lift-sm flex items-start gap-3 p-3.5 sm:block sm:bg-white sm:rounded-3xl sm:border sm:border-[#E0D8C8] sm:p-6 sm:space-y-2.5">
                            <span class="inline-flex w-7 h-7 sm:w-10 sm:h-10 rounded-full bg-[#1A3524] text-[#DFC89F] items-center justify-center font-bold text-[11px] sm:text-xs shrink-0 mt-0.5 sm:mt-0 transition-transform duration-300 group-hover:scale-110">{{ $num }}</span>
                            <div class="min-w-0">
                                <h4 class="font-display text-base sm:text-xl text-[#1A3524]">{{ $t }}</h4>
                                <p class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed mt-0.5">{{ $d }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 5. VIDEO TUTORIAL PEMAKAIAN & 4 LANGKAH APLIKASI --}}
    <section id="panduan-pemakaian" class="py-10 sm:py-12 lg:py-14 section-stone-blend scroll-mt-20 cv-auto-section">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 sm:gap-6 mb-5 sm:mb-10">
                <div class="reveal max-w-2xl space-y-1 sm:space-y-2">
                    <span class="text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#9A7120]">Video Tutorial &amp; Panduan</span>
                    <h2 class="font-display text-2xl sm:text-4xl lg:text-5xl text-[#1A3524] leading-tight">
                        Panduan Praktis Pemakaian
                    </h2>
                    <p class="hidden sm:block text-sm sm:text-base text-[#5B6B60]">
                        Tonton tutorial pemakaian untuk pengapuran lahan, pengolahan bonggol jagung kering, hingga aplikasi bubuk daun pisang kering.
                    </p>
                </div>
                @if($flagship)
                    <a href="{{ route('product.show', $flagship->slug) }}#panduan-pemakaian" class="reveal delay-1 text-xs sm:text-sm font-bold text-[#1A3524] sm:btn-outline shrink-0 underline underline-offset-4 sm:no-underline self-start md:self-auto">
                        <span>Buka Kalkulator Dosis →</span>
                    </a>
                @endif
            </div>

            @php
                $homeVideos = $featuredVideos->take(3)->values();
                $fallbackSteps = $flagship?->usage_steps ?? [];
                $homeVideoItems = $homeVideos->map(function ($vid) use ($fallbackSteps) {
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
                    $steps = !empty($vid->product?->usage_steps) ? $vid->product->usage_steps : $fallbackSteps;

                    return [
                        'id' => $vid->id,
                        'title' => $vid->title,
                        'short_label' => $shortLabel,
                        'subtitle' => $vid->subtitle ?: $vid->description,
                        'description' => $vid->description ?: $vid->subtitle,
                        'category' => $vid->category,
                        'duration_label' => $vid->duration_label ?: 'Tutorial',
                        'video_file_url' => $vid->video_file_url ?? '',
                        'embed_url' => $vid->embed_url ?? '',
                        'thumbnail_url' => $vid->thumbnail_url,
                        'product_name' => $vid->product?->name ?? 'PT Borneo Island',
                        'product_url' => $vid->product ? route('product.show', $vid->product->slug) : route('catalog'),
                        'summary_title' => $summaryTitle,
                        'steps' => array_values($steps),
                    ];
                })->values();
                $mainVideoItem = $homeVideoItems->first();
            @endphp

            @if($mainVideoItem)
                <div
                    id="homeTutorialTheater"
                    data-home-videos='@json($homeVideoItems)'
                    class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-8 items-start"
                >
                    {{-- Left: Inline Video Stage + 3 Switchable Video Cards --}}
                    <div class="lg:col-span-7 reveal-left space-y-3 sm:space-y-4">
                        <div
                            id="homeVideoStage"
                            class="home-video-stage group relative w-full min-h-[228px] sm:min-h-0 aspect-[16/10] sm:aspect-video rounded-2xl sm:rounded-[1.75rem] overflow-hidden shadow-lg border border-[#E0D8C8] bg-[#13281B]"
                        >
                            {{-- Always-Accessible Fullscreen Toggle Button --}}
                            <button
                                type="button"
                                id="homeVideoFullscreenBtn"
                                aria-label="Perbesar video layar penuh"
                                class="absolute top-2.5 right-2.5 sm:top-4 sm:right-4 z-30 inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-full bg-black/55 hover:bg-[#DFC89F] text-white hover:text-[#13281B] backdrop-blur-md border border-white/20 text-[10px] sm:text-xs font-bold transition cursor-pointer"
                            >
                                <svg id="homeVideoFsExpandIcon" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
                                <svg id="homeVideoFsExitIcon" class="hidden w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 4v5H4M15 4v5h5M9 20v-5H4M15 20v-5h5"/></svg>
                                <span id="homeVideoFsLabel">Full</span>
                            </button>

                            {{-- Cover Preview (Click to Play Directly Inline — No Popup) --}}
                            <div
                                id="homeVideoCover"
                                role="button"
                                tabindex="0"
                                aria-label="Putar video tutorial langsung di sini"
                                class="relative w-full h-full text-left cursor-pointer select-none"
                            >
                                <img id="homeVideoThumb" src="{{ $mainVideoItem['thumbnail_url'] }}" alt="{{ $mainVideoItem['title'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#13281B]/92 via-[#13281B]/35 to-[#13281B]/20"></div>

                                <div class="absolute top-2.5 left-2.5 sm:top-4 sm:left-4 pr-20 sm:pr-28 flex items-center gap-1.5 sm:gap-2">
                                    <span id="homeVideoCategory" class="px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full bg-[#DFC89F] text-[#13281B] text-[10px] sm:text-[11px] font-bold truncate">
                                        {{ $mainVideoItem['category'] }}
                                    </span>
                                    <span id="homeVideoDuration" class="px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full bg-black/50 backdrop-blur text-white text-[10px] sm:text-[11px] font-semibold shrink-0">
                                        {{ $mainVideoItem['duration_label'] }}
                                    </span>
                                </div>

                                <div class="absolute inset-0 flex items-center justify-center">
                                    <span class="w-14 h-14 sm:w-20 sm:h-20 rounded-full bg-[#DFC89F] text-[#13281B] flex items-center justify-center shadow-2xl transition-transform duration-300 group-hover:scale-110">
                                        <svg class="w-6 h-6 sm:w-8 sm:h-8 ml-0.5 sm:ml-1 fill-current" viewBox="0 0 24 24"><path d="M8 5.14v14l11-7-11-7z"/></svg>
                                    </span>
                                </div>

                                <div class="absolute inset-x-0 bottom-0 p-3.5 sm:p-7 text-white">
                                    <h3 id="homeVideoTitle" class="font-display text-base sm:text-2xl leading-snug line-clamp-2">{{ $mainVideoItem['title'] }}</h3>
                                    <p id="homeVideoSubtitle" class="hidden sm:block text-xs sm:text-sm text-white/80 mt-1 line-clamp-2">{{ $mainVideoItem['subtitle'] }}</p>
                                </div>
                            </div>

                            {{-- Active Inline Player Container (Replaces Cover In-Place, Zero Popup) --}}
                            <div id="homeVideoPlayerWrap" class="hidden absolute inset-0 z-20 w-full h-full bg-[#0D1E14]"></div>
                        </div>

                        {{-- 3 Tutorial Video Switcher Cards (Compact 3-Col Mini-Tiles on Mobile, Rich Cards on Desktop) --}}
                        <div class="grid grid-cols-3 gap-1.5 sm:gap-3" role="tablist" aria-label="Pilih 3 video tutorial">
                            @foreach($homeVideoItems as $vIdx => $vid)
                                @php $isFirstVid = $vIdx === 0; @endphp
                                <button
                                    type="button"
                                    role="tab"
                                    aria-selected="{{ $isFirstVid ? 'true' : 'false' }}"
                                    data-home-video-card="{{ $vIdx }}"
                                    class="flex flex-col gap-1.5 sm:gap-2 p-1.5 sm:p-3 rounded-xl sm:rounded-2xl border transition-all duration-300 text-center sm:text-left cursor-pointer group {{ $isFirstVid ? 'bg-[#1A3524] border-[#1A3524] text-white shadow-md' : 'bg-white border-[#E0D8C8] text-[#1A3524] hover:border-[#1A3524]' }}"
                                >
                                    <div class="relative aspect-[16/10] sm:aspect-[16/9] w-full rounded-lg sm:rounded-xl overflow-hidden bg-[#13281B]">
                                        <img src="{{ $vid['thumbnail_url'] }}" alt="{{ $vid['title'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                                        <span data-card-badge class="absolute top-1 left-1 sm:top-2 sm:left-2 px-1.5 sm:px-2 py-0.5 rounded-full text-[8.5px] sm:text-[9.5px] font-bold leading-none {{ $isFirstVid ? 'bg-[#DFC89F] text-[#13281B]' : 'bg-black/55 text-white backdrop-blur-xs' }}">
                                            {{ $isFirstVid ? '▶ Aktif' : '0' . ($vIdx + 1) }}
                                        </span>
                                        <span class="hidden sm:inline-block absolute bottom-1.5 right-2 px-1.5 py-0.5 rounded bg-black/60 text-[9.5px] font-semibold text-white">
                                            {{ $vid['duration_label'] }}
                                        </span>
                                    </div>
                                    <div class="min-w-0 px-0.5 sm:space-y-0.5">
                                        <div data-card-short class="sm:hidden text-[10px] font-bold leading-tight truncate {{ $isFirstVid ? 'text-[#DFC89F]' : 'text-[#1A3524]' }}">
                                            {{ $vid['short_label'] }}
                                        </div>
                                        <div data-card-cat class="hidden sm:block text-[10px] font-bold uppercase tracking-wider truncate {{ $isFirstVid ? 'text-[#DFC89F]' : 'text-[#9A7120]' }}">
                                            {{ $vid['category'] }}
                                        </div>
                                        <div data-card-title class="hidden sm:block text-xs font-bold line-clamp-2 leading-snug {{ $isFirstVid ? 'text-white' : 'text-[#1A3524]' }}">
                                            {{ $vid['title'] }}
                                        </div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Right: Dynamic Quick Summary Panel (Syncs with Active Video) --}}
                    <div id="homeSummaryCard" class="lg:col-span-5 reveal-right bg-white rounded-2xl sm:rounded-[1.75rem] border border-[#E0D8C8] p-4 sm:p-8 space-y-3.5 sm:space-y-5 shadow-sm">
                        <div class="flex items-start justify-between gap-2 pb-3 border-b border-[#ECE5D8]">
                            <div class="min-w-0">
                                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] text-[#9A7120]">Ringkasan Cepat</span>
                                <h3 id="homeSummaryTitle" class="font-display text-lg sm:text-2xl text-[#1A3524] mt-0.5 leading-snug">{{ $mainVideoItem['summary_title'] }}</h3>
                            </div>
                            <span id="homeSummaryBadge" class="shrink-0 px-2.5 py-1 rounded-full bg-[#F7F5EE] border border-[#E0D8C8] text-[10px] font-bold text-[#1A3524]">
                                {{ $mainVideoItem['category'] }}
                            </span>
                        </div>

                        <div id="homeSummarySteps" class="space-y-2 sm:space-y-3">
                            @foreach($mainVideoItem['steps'] as $sIdx => $step)
                                <div data-summary-step="{{ $sIdx }}" class="flex items-start gap-3 sm:gap-3.5 p-2 -mx-2 rounded-xl transition-colors duration-200 border-b border-[#ECE5D8] last:border-0 cursor-pointer hover:bg-[#F7F5EE]">
                                    <span class="w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-[#1A3524] text-[#DFC89F] font-bold text-[11px] sm:text-xs flex items-center justify-center shrink-0 mt-0.5">
                                        {{ $step['step'] }}
                                    </span>
                                    <div class="min-w-0">
                                        <h4 class="font-sans font-bold text-xs sm:text-sm text-[#1A3524]">{{ $step['title'] }}</h4>
                                        <p class="text-[11px] sm:text-sm text-[#5B6B60] leading-relaxed mt-0.5">{{ $step['description'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-1 flex items-center justify-between gap-2">
                            <a id="homeSummaryProductLink" href="{{ $mainVideoItem['product_url'] }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#1A3524] hover:text-[#9A7120] transition">
                                <span>Lihat Detail &amp; Pesan Produk</span>
                                <span aria-hidden="true">→</span>
                            </a>
                            <button type="button" id="homeSummaryPlayBtn" class="px-3 py-1.5 rounded-full bg-[#1A3524] hover:bg-[#13281B] text-[#DFC89F] text-[11px] font-bold transition cursor-pointer">
                                ▶ Putar di Sini
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- 6. SEKTOR PENGGUNAAN CAROUSEL --}}
    <section class="py-10 sm:py-12 lg:py-14 bg-[#F7F5EE] cv-auto-section" data-carousel-wrap>
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="flex items-end justify-between gap-4 mb-5 sm:mb-9">
                <div class="reveal space-y-1 sm:space-y-2">
                    <span class="text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#9A7120]">Aplikasi Lintas Sektor</span>
                    <h2 class="font-display text-2xl sm:text-4xl text-[#1A3524]">Cocok untuk Berbagai Sektor</h2>
                </div>
                <span class="sm:hidden text-[11px] font-semibold text-[#5B6B60] shrink-0">Geser →</span>
                <div class="hidden sm:flex items-center gap-2.5">
                    <button type="button" data-carousel-prev aria-label="Geser kiri" class="w-11 h-11 rounded-full bg-white border border-[#E0D8C8] hover:bg-[#1A3524] hover:text-white text-[#1A3524] flex items-center justify-center transition cursor-pointer">←</button>
                    <button type="button" data-carousel-next aria-label="Geser kanan" class="w-11 h-11 rounded-full bg-[#1A3524] hover:bg-[#13281B] text-white flex items-center justify-center transition cursor-pointer">→</button>
                </div>
            </div>

            @php
                $crossSectors = [
                    [
                        'sector' => 'Pertanian & Perkebunan',
                        'filter' => 'Pertanian',
                        'img' => 'images/site/farm-application.jpg',
                        'desc' => 'Pengapuran tanah masam dengan Bubuk Cangkang Kerang serta campuran kompos organik dari Bonggol Jagung & Daun Pisang Kering.',
                    ],
                    [
                        'sector' => 'Bahan Baku Cat Litter',
                        'filter' => 'Cat Litter',
                        'img' => 'images/products/bonggol-jagung-catlitter.jpg',
                        'desc' => 'Bonggol Jagung Kering siap diolah menjadi Cat Litter 100% organik, minim debu, daya serap cepat, dan ramah lingkungan.',
                    ],
                    [
                        'sector' => 'Bahan Baku Briket Biomassa',
                        'filter' => 'Briket',
                        'img' => 'images/products/bonggol-jagung-briket.jpg',
                        'desc' => 'Bonggol Jagung Kering siap diolah menjadi briket energi berbara stabil dan rendah asap untuk kuliner BBQ hingga industri.',
                    ],
                    [
                        'sector' => 'Perikanan & Pupuk Organik',
                        'filter' => 'Perikanan',
                        'img' => 'images/products/daun-pisang-bubuk.jpg',
                        'desc' => 'Bubuk Daun Pisang Kering kaya serat & tanin alami untuk perawatan air budidaya ikan dan bahan baku pupuk organik.',
                    ],
                    [
                        'sector' => 'Peternakan & Pakan',
                        'filter' => 'Peternakan',
                        'img' => 'images/products/bubuk-halus-macro.jpg',
                        'desc' => 'Suplemen kalsium alami dari Cangkang Kerang Kasar serta serat & alas kandang dari Bubuk Bonggol Jagung.',
                    ],
                    [
                        'sector' => 'Industri & Custom OEM',
                        'filter' => 'Produk Olahan',
                        'img' => 'images/site/facility.jpg',
                        'desc' => 'Pasokan bahan baku alami skala besar (Jumbo Bag & custom mesh/brand) dengan kapasitas hingga ' . $siteSettings['production_capacity_ton'] . ' ton/bulan.',
                    ],
                ];
            @endphp

            <div data-carousel-track class="flex gap-3 sm:gap-5 overflow-x-auto snap-x snap-mandatory no-scrollbar -mx-4 px-4 sm:mx-0 sm:px-0 pb-2">
                @foreach($crossSectors as $sec)
                    <article class="snap-start shrink-0 w-[72%] sm:w-[46%] lg:w-[31%] bg-[#1A3524] text-[#F7F5EE] rounded-2xl sm:rounded-3xl p-3 sm:p-4 flex flex-col justify-between gap-3 sm:gap-4 shadow-md">
                        <div class="space-y-2.5 sm:space-y-4">
                            <div class="aspect-[16/10] rounded-xl sm:rounded-2xl overflow-hidden bg-[#13281B]">
                                <img src="{{ \App\Models\Product::resolveAssetUrl($sec['img']) }}" alt="{{ $sec['sector'] }}" loading="lazy" decoding="async" class="w-full h-full object-cover opacity-90 hover:scale-105 transition duration-500">
                            </div>
                            <div class="px-1 sm:px-2 space-y-1 sm:space-y-1.5">
                                <h3 class="font-display text-lg sm:text-2xl text-white leading-snug">{{ $sec['sector'] }}</h3>
                                <p class="text-xs sm:text-sm text-[#F7F5EE]/80 leading-relaxed line-clamp-2 sm:line-clamp-none">{{ $sec['desc'] }}</p>
                            </div>
                        </div>
                        <div class="px-1 sm:px-2 pb-0.5 sm:pb-1">
                            <a href="{{ route('catalog', ['sektor' => $sec['filter']]) }}" class="btn-sand !py-2 sm:!py-2.5 !px-4 sm:!px-5 text-[11px] sm:text-xs">
                                Lihat Produk →
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. ULASAN & RATING PELANGGAN PREVIEW (SWIPEABLE ON MOBILE) --}}
    @if($reviews->isNotEmpty())
        <section class="py-10 sm:py-12 lg:py-14 section-stone-blend cv-auto-section">
            <div class="max-w-7xl mx-auto px-4 sm:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3.5 sm:gap-6 mb-5 sm:mb-10">
                    <div class="reveal space-y-1 sm:space-y-2">
                        <span class="text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#9A7120]">Ulasan &amp; Rating</span>
                        <h2 class="font-display text-2xl sm:text-4xl text-[#1A3524]">Kata Pelanggan Kami</h2>
                    </div>
                    <div class="reveal delay-1 flex items-center justify-between sm:justify-start gap-3 sm:gap-4 bg-[#DFC89F]/85 rounded-2xl px-4 py-2.5 sm:px-5 sm:py-3">
                        <div class="flex items-center gap-3">
                            <div class="font-display text-2xl sm:text-3xl font-semibold text-[#1A3524]">{{ str_replace('.', ',', number_format($reviewStats['average'], 1)) }}</div>
                            <div>
                                <div class="text-[#1A3524] text-xs sm:text-sm tracking-widest">★★★★★</div>
                                <div class="text-[11px] sm:text-xs text-[#1A3524]/80 font-medium">{{ $reviewStats['count'] }} ulasan terverifikasi</div>
                            </div>
                        </div>
                        <span class="md:hidden text-[11px] font-semibold text-[#1A3524]/75">Geser →</span>
                    </div>
                </div>

                <div class="flex overflow-x-auto md:overflow-visible snap-x snap-mandatory no-scrollbar gap-3 -mx-4 px-4 pt-1 pb-3 md:mx-0 md:px-0 md:py-1 md:grid md:grid-cols-2 lg:grid-cols-4 md:gap-5">
                    @foreach($reviews as $idx => $rev)
                        <article class="group reveal delay-{{ min($idx + 1, 4) }} card-lift snap-start shrink-0 w-[82%] sm:w-[60%] md:w-auto bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-6 flex flex-col justify-between gap-3.5 sm:gap-5">
                            <div class="space-y-2.5 sm:space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[#C99D44] text-xs sm:text-sm tracking-wider">{{ str_repeat('★', $rev->rating) }}</span>
                                    <span class="text-[10px] sm:text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#ECE5D8] text-[#1A3524] truncate">{{ $rev->sector }}</span>
                                </div>
                                <p class="text-xs sm:text-sm text-[#1A2E21] leading-relaxed line-clamp-4 sm:line-clamp-none">“{{ $rev->comment }}”</p>
                            </div>
                            <div class="pt-3 sm:pt-4 border-t border-[#ECE5D8] flex items-center gap-2.5 sm:gap-3">
                                <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#1A3524] text-[#DFC89F] font-bold text-xs flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-105">
                                    {{ mb_strtoupper(mb_substr($rev->customer_name, 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <div class="text-xs sm:text-sm font-bold text-[#1A3524] truncate">{{ $rev->customer_name }}</div>
                                    <div class="text-[11px] sm:text-xs text-[#5B6B60] truncate">{{ $rev->business_or_city }}</div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="text-center mt-5 sm:mt-9">
                    <a href="{{ route('reviews.index') }}" class="btn-outline text-xs sm:text-sm !py-2.5 !px-5">
                        Lihat Semua &amp; Tulis Ulasan →
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- 8. CTA BANNER --}}
    @include('partials.cta-banner')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const hero = document.getElementById('heroMoodSection');
    if (!hero) return;

    const moods = {
        shell: {
            icon: 'A',
            title: 'Grade A · Bersih',
            sub: 'Kadar air maks. 2% · siap tebar',
            eyebrow: 'Pilihan Kemasan',
            bottom: '1 kg · 25 kg · 50 kg · Jumbo Bag',
            glow: 'rgba(223, 200, 159, 0.45)',
            btnActive: 'shrink-0 px-2.5 sm:px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-bold transition cursor-pointer bg-[#1A3524] text-[#F7F5EE] shadow-sm',
        },
        corncob: {
            icon: '🌽',
            title: 'Bonggol Jagung Kering',
            sub: 'Siap diolah: Bubuk · Briket · Cat Litter',
            eyebrow: 'Pilihan Kemasan',
            bottom: '1 kg · 10 kg · 25 kg · 50 kg · Jumbo',
            glow: 'rgba(224, 172, 72, 0.42)',
            btnActive: 'shrink-0 px-2.5 sm:px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-bold transition cursor-pointer bg-[#5C3B14] text-[#F7DFAC] shadow-sm',
        },
        banana: {
            icon: '🌿',
            title: '100% Daun Pisang Kering',
            sub: 'Higienis · Kaya Serat & Tanin Alami',
            eyebrow: 'Pilihan Kemasan',
            bottom: '1 kg · 10 kg · 25 kg · Custom Mesh',
            glow: 'rgba(130, 168, 98, 0.40)',
            btnActive: 'shrink-0 px-2.5 sm:px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-bold transition cursor-pointer bg-[#1F4229] text-[#DCE7C3] shadow-sm',
        },
    };

    const keys = ['shell', 'corncob', 'banana'];
    let currentIdx = 0;
    let autoTimer = null;

    const bgs = hero.querySelectorAll('[data-mood-bg]');
    const visuals = hero.querySelectorAll('[data-mood-visual]');
    const cycleStage = document.getElementById('heroVisualCycleStage');
    const glowEl = document.getElementById('heroMoodGlow');
    const iconEl = document.getElementById('heroBadgeIcon');
    const titleEl = document.getElementById('heroBadgeTitle');
    const subEl = document.getElementById('heroBadgeSub');
    const eyebrowEl = document.getElementById('heroBottomEyebrow');
    const bottomEl = document.getElementById('heroBottomText');

    const activateMood = (key) => {
        const cfg = moods[key];
        if (!cfg) return;
        currentIdx = keys.indexOf(key);

        bgs.forEach((el) => el.classList.toggle('is-active', el.dataset.moodBg === key));
        visuals.forEach((el) => el.classList.toggle('is-hidden', el.dataset.moodVisual !== key));

        if (glowEl) glowEl.style.setProperty('--hero-glow-color', cfg.glow);
        if (iconEl) iconEl.textContent = cfg.icon;
        if (titleEl) titleEl.textContent = cfg.title;
        if (subEl) subEl.textContent = cfg.sub;
        if (eyebrowEl) eyebrowEl.textContent = cfg.eyebrow;
        if (bottomEl) bottomEl.textContent = cfg.bottom;
    };

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let heroInView = true;
    if ('IntersectionObserver' in window) {
        const heroObs = new IntersectionObserver((entries) => {
            heroInView = Boolean(entries[0]?.isIntersecting);
        }, { threshold: 0.05 });
        heroObs.observe(hero);
    }

    const startAutoCycle = () => {
        if (reducedMotion) return;
        if (autoTimer) clearInterval(autoTimer);
        autoTimer = setInterval(() => {
            if (document.hidden || !heroInView) return;
            activateMood(keys[(currentIdx + 1) % keys.length]);
        }, 4500);
    };

    const cycleNext = () => {
        activateMood(keys[(currentIdx + 1) % keys.length]);
        startAutoCycle();
    };

    cycleStage?.addEventListener('click', cycleNext);
    cycleStage?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            cycleNext();
        }
    });

    startAutoCycle();

    // Depth Center-Snap Horizontal Product Carousel (Zero-Reflow Cached Metrics, 60/120fps GPU Swipe)
    const depthTrack = document.getElementById('productDepthTrack');
    if (depthTrack) {
        const cards = Array.from(depthTrack.querySelectorAll('[data-depth-card]'));
        const dots = Array.from(document.querySelectorAll('[data-depth-dot]'));
        const prevBtn = document.getElementById('productDepthPrev');
        const nextBtn = document.getElementById('productDepthNext');
        let activeIdx = 0;
        let rafPending = false;
        let isDesktop = window.innerWidth >= 1024;
        let trackWidth = 0;
        let cardMetrics = [];
        const cardCache = cards.map(() => ({ t: '', o: '', z: '' }));

        const syncDots = (idx) => {
            dots.forEach((dot, i) => {
                const isActive = i === idx;
                dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
                dot.className = isActive
                    ? 'h-2 w-6 rounded-full bg-[#1A3524] transition-all duration-300 cursor-pointer'
                    : 'h-2 w-2 rounded-full bg-[#1A3524]/25 hover:bg-[#1A3524]/50 transition-all duration-300 cursor-pointer';
            });
        };

        const measureTrack = () => {
            isDesktop = window.innerWidth >= 1024;
            if (isDesktop) {
                cards.forEach((card, i) => {
                    card.style.transform = '';
                    card.style.opacity = '';
                    card.style.zIndex = '';
                    cardCache[i].t = '';
                    cardCache[i].o = '';
                    cardCache[i].z = '';
                });
                return;
            }
            trackWidth = depthTrack.clientWidth;
            cardMetrics = cards.map((card) => {
                const width = card.offsetWidth || 1;
                return {
                    left: card.offsetLeft,
                    width,
                    center: card.offsetLeft + width / 2,
                    denom: Math.max(1, width * 0.96),
                };
            });
        };

        const scrollToCard = (idx, smooth = true) => {
            if (isDesktop) return;
            const clamped = Math.max(0, Math.min(cards.length - 1, idx));
            const m = cardMetrics[clamped];
            if (!m) return;
            const targetLeft = m.left - (trackWidth - m.width) / 2;
            depthTrack.scrollTo({ left: Math.max(0, targetLeft), behavior: smooth ? 'smooth' : 'instant' });
        };

        const updateDepth = () => {
            rafPending = false;
            if (isDesktop || trackWidth === 0 || cardMetrics.length === 0) return;

            // Single scrollLeft read — zero layout thrashing per frame
            const trackCenter = depthTrack.scrollLeft + trackWidth / 2;
            let closestIdx = 0;
            let closestDist = Infinity;

            for (let idx = 0; idx < cards.length; idx++) {
                const m = cardMetrics[idx];
                const rawDist = (m.center - trackCenter) / m.denom;
                const absDist = Math.abs(rawDist);
                const abs = absDist > 1 ? 1 : absDist;

                if (absDist < closestDist) {
                    closestDist = absDist;
                    closestIdx = idx;
                }

                const card = cards[idx];
                const cache = cardCache[idx];
                let transformStr;
                if (!reducedMotion && abs >= 0.015) {
                    const scale = (1 - abs * 0.12).toFixed(3);
                    const ty = (abs * 9).toFixed(1);
                    transformStr = `translate3d(0px, ${ty}px, 0px) scale(${scale})`;
                } else {
                    transformStr = 'translate3d(0px, 0px, 0px) scale(1)';
                }

                const opacityStr = (1 - abs * 0.36).toFixed(2);
                const zStr = String(Math.round(20 - abs * 10));

                if (cache.t !== transformStr) {
                    card.style.transform = transformStr;
                    cache.t = transformStr;
                }
                if (cache.o !== opacityStr) {
                    card.style.opacity = opacityStr;
                    cache.o = opacityStr;
                }
                if (cache.z !== zStr) {
                    card.style.zIndex = zStr;
                    cache.z = zStr;
                }
            }

            if (closestIdx !== activeIdx) {
                activeIdx = closestIdx;
                cards.forEach((c, i) => c.classList.toggle('is-centered', i === activeIdx));
                syncDots(activeIdx);
            }
        };

        const requestDepthUpdate = () => {
            if (!rafPending) {
                rafPending = true;
                requestAnimationFrame(updateDepth);
            }
        };

        const handleResize = () => {
            measureTrack();
            updateDepth();
        };

        depthTrack.addEventListener('scroll', requestDepthUpdate, { passive: true });
        window.addEventListener('resize', handleResize, { passive: true });
        if ('ResizeObserver' in window) {
            new ResizeObserver(handleResize).observe(depthTrack);
        }

        // Smooth mouse drag-to-scroll support alongside native touch swipe
        let isDragging = false;
        let dragStartX = 0;
        let dragStartScroll = 0;
        let didDrag = false;

        depthTrack.addEventListener('mousedown', (e) => {
            if (e.button !== 0 || isDesktop) return;
            isDragging = true;
            didDrag = false;
            dragStartX = e.pageX;
            dragStartScroll = depthTrack.scrollLeft;
            depthTrack.style.scrollSnapType = 'none';
            depthTrack.style.cursor = 'grabbing';
        });

        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            const dx = e.pageX - dragStartX;
            if (Math.abs(dx) > 6) didDrag = true;
            depthTrack.scrollLeft = dragStartScroll - dx;
        });

        window.addEventListener('mouseup', () => {
            if (!isDragging) return;
            isDragging = false;
            depthTrack.style.scrollSnapType = '';
            depthTrack.style.cursor = '';
            if (didDrag) {
                scrollToCard(activeIdx, true);
                setTimeout(() => { didDrag = false; }, 60);
            }
        });

        prevBtn?.addEventListener('click', () => scrollToCard(activeIdx - 1));
        nextBtn?.addEventListener('click', () => scrollToCard(activeIdx + 1));
        dots.forEach((dot, i) => dot.addEventListener('click', () => scrollToCard(i)));

        // Clicking a receded side card brings it smoothly into center focus first (mobile/tablet swipe mode)
        cards.forEach((card, i) => {
            card.addEventListener('click', (e) => {
                if (isDesktop) return;
                if (didDrag) {
                    e.preventDefault();
                    return;
                }
                if (i !== activeIdx) {
                    e.preventDefault();
                    scrollToCard(i);
                }
            });
        });

        // Start on Card 0 cleanly centered on mobile/tablet
        measureTrack();
        if (!isDesktop) {
            scrollToCard(0, false);
        }
        updateDepth();
        syncDots(activeIdx);
    }

    // Depth Horizontal Team Carousel (Zero-Reflow 1:1 Finger-Tracked GPU Swipe + FLIP Detail Card)
    const teamTabs = Array.from(document.querySelectorAll('[data-team-tab]'));
    const teamPanels = Array.from(document.querySelectorAll('[data-team-panel]'));
    const teamPrevBtn = document.getElementById('teamDepthPrev');
    const teamNextBtn = document.getElementById('teamDepthNext');

    if (teamTabs.length > 0 && teamPanels.length > 0) {
        const controllers = {};
        let currentTeamKey = 'produsen';

        const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

        const initTeamPanel = (panel) => {
            const key = panel.dataset.teamPanel;
            const initialIndex = parseInt(panel.dataset.teamInitial || '0', 10) || 0;
            const track = panel.querySelector('[data-team-track]');
            const cards = Array.from(panel.querySelectorAll('[data-team-card]'));
            const dots = Array.from(panel.querySelectorAll('[data-team-dot]'));
            const spotlightEl = panel.querySelector('[data-team-spotlight]');
            let membersData = [];
            try {
                membersData = JSON.parse(panel.dataset.teamMembers || '[]');
            } catch {
                membersData = [];
            }
            if (!track || cards.length === 0) return;

            let isDesktop = window.innerWidth >= 1024;
            let trackWidth = 0;
            let cardMetrics = [];
            const cardCache = cards.map(() => ({ t: '', o: '', z: '', pe: '' }));

            const syncSpotlight = (idx, animate = false) => {
                const member = membersData[idx];
                if (!spotlightEl || !member) return;
                const setText = (sel, val) => {
                    const el = spotlightEl.querySelector(sel);
                    if (el) el.textContent = val;
                };
                setText('[data-sp-counter]', `Anggota ${idx + 1} dari ${membersData.length}`);
                setText('[data-sp-name]', member.name || '');
                setText('[data-sp-role]', member.role || '');
                setText('[data-sp-focus]', `✦ ${member.focus || ''}`);
                setText('[data-sp-location]', member.location || '');
                setText('[data-sp-bio]', member.bio || '');
                const listEl = spotlightEl.querySelector('[data-sp-responsibilities]');
                if (listEl && Array.isArray(member.responsibilities)) {
                    listEl.innerHTML = member.responsibilities.map((resp) => `
                        <li class="flex items-center gap-2.5 text-xs text-[#1A2E21] bg-[#F7F5EE]/85 border border-[#ECE5D8] rounded-xl px-3.5 py-2">
                            <span class="w-5 h-5 rounded-full bg-[#1A3524] text-[#DFC89F] flex items-center justify-center text-[10px] font-bold shrink-0">✓</span>
                            <span>${String(resp).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')}</span>
                        </li>
                    `).join('');
                }
                if (animate && !reducedMotion) {
                    spotlightEl.classList.remove('team-spotlight-animate');
                    void spotlightEl.offsetWidth;
                    spotlightEl.classList.add('team-spotlight-animate');
                }
            };

            const syncDots = (idx) => {
                dots.forEach((dot, i) => {
                    const isActive = i === idx;
                    dot.className = isActive
                        ? 'h-2 w-6 rounded-full bg-[#1A3524] transition-all duration-300 cursor-pointer'
                        : 'h-2 w-2 rounded-full bg-[#1A3524]/25 hover:bg-[#1A3524]/50 transition-all duration-300 cursor-pointer';
                });
            };

            let activeIdx = initialIndex;
            let expandedIdx = null;
            let rafPending = false;
            let scrollAnimId = null;
            let isFlipping = false;
            let flipToken = 0;
            let flipTimeoutId = null;

            const getSlideOutPx = () => Math.round(Math.max(56, trackWidth * 0.18));

            const clearCardInlineStyles = () => {
                isFlipping = false;
                ++flipToken;
                if (flipTimeoutId) {
                    clearTimeout(flipTimeoutId);
                    flipTimeoutId = null;
                }
                cards.forEach((card, i) => {
                    card.style.transition = '';
                    card.style.transform = '';
                    card.style.opacity = '';
                    card.style.zIndex = '';
                    card.style.pointerEvents = '';
                    cardCache[i].t = '';
                    cardCache[i].o = '';
                    cardCache[i].z = '';
                    cardCache[i].pe = '';
                });
            };

            const measureTrack = () => {
                isDesktop = window.innerWidth >= 1024;
                if (isDesktop) {
                    clearCardInlineStyles();
                    return false;
                }
                trackWidth = track.clientWidth;
                if (trackWidth === 0) return false;
                cardMetrics = cards.map((card) => {
                    const width = card.offsetWidth || 1;
                    return {
                        left: card.offsetLeft,
                        width,
                        center: card.offsetLeft + width / 2,
                        denom: Math.max(1, width * 0.96),
                    };
                });
                return true;
            };

            const selectDesktopMember = (idx, animate = true) => {
                const clamped = ((idx % cards.length) + cards.length) % cards.length;
                activeIdx = clamped;
                clearCardInlineStyles();
                cards.forEach((c, i) => c.classList.toggle('is-centered', i === activeIdx));
                syncDots(activeIdx);
                syncSpotlight(activeIdx, animate);
            };

            const cancelCurvedScroll = () => {
                if (scrollAnimId) {
                    cancelAnimationFrame(scrollAnimId);
                    scrollAnimId = null;
                    track.style.scrollSnapType = '';
                }
            };

            const getCardCenterLeft = (idx) => {
                const clamped = Math.max(0, Math.min(cards.length - 1, idx));
                const m = cardMetrics[clamped];
                if (m && trackWidth > 0) {
                    return Math.max(0, m.left - (trackWidth - m.width) / 2);
                }
                const card = cards[clamped];
                if (!card) return 0;
                return Math.max(0, card.offsetLeft - (track.clientWidth - card.offsetWidth) / 2);
            };

            const updateVisuals = () => {
                rafPending = false;
                if (isDesktop || isFlipping) return;
                if (trackWidth === 0 || cardMetrics.length === 0) {
                    if (!measureTrack()) return;
                }

                // Single scrollLeft read — 100% locked 1:1 to finger with zero layout thrashing
                const trackCenter = track.scrollLeft + trackWidth / 2;
                let closestIdx = 0;
                let closestDist = Infinity;

                const hasExpanded = expandedIdx !== null;
                const slideOutPx = hasExpanded ? getSlideOutPx() : 0;
                const expCenter = hasExpanded ? (cardMetrics[expandedIdx]?.center ?? trackCenter) : trackCenter;
                const expProgress = hasExpanded
                    ? Math.min(1, Math.abs(expCenter - trackCenter) / Math.max(1, trackWidth * 0.45))
                    : 1;

                for (let idx = 0; idx < cards.length; idx++) {
                    const m = cardMetrics[idx];
                    const rawDist = (m.center - trackCenter) / m.denom;
                    const absDist = Math.abs(rawDist);
                    const abs = absDist > 1 ? 1 : absDist;

                    if (absDist < closestDist) {
                        closestDist = absDist;
                        closestIdx = idx;
                    }

                    const card = cards[idx];
                    const cache = cardCache[idx];

                    if (expandedIdx === idx) {
                        const t = 'translate3d(0px, 0px, 0px) scale(1)';
                        if (cache.t !== t) { card.style.transform = t; cache.t = t; }
                        if (cache.o !== '1') { card.style.opacity = '1'; cache.o = '1'; }
                        if (cache.z !== '35') { card.style.zIndex = '35'; cache.z = '35'; }
                        if (cache.pe !== '') { card.style.pointerEvents = ''; cache.pe = ''; }
                        continue;
                    }

                    let transformStr;
                    let opacityStr;
                    let peStr = '';

                    if (hasExpanded) {
                        const dir = idx < expandedIdx ? -1 : 1;
                        const baseScale = !reducedMotion && abs >= 0.015 ? (1 - abs * 0.15) : 1;
                        const baseTy = !reducedMotion && abs >= 0.015 ? (abs * 12) : 0;
                        const tx = (dir * slideOutPx * (1 - expProgress)).toFixed(1);
                        const scale = (0.82 + (baseScale - 0.82) * expProgress).toFixed(3);
                        const ty = (14 + (baseTy - 14) * expProgress).toFixed(1);
                        transformStr = `translate3d(${tx}px, ${ty}px, 0px) scale(${scale})`;
                        opacityStr = ((1 - abs * 0.35) * expProgress).toFixed(2);
                        peStr = expProgress > 0.3 ? '' : 'none';
                    } else {
                        if (!reducedMotion && abs >= 0.015) {
                            const scale = (1 - abs * 0.15).toFixed(3);
                            const ty = (abs * 12).toFixed(1);
                            transformStr = `translate3d(0px, ${ty}px, 0px) scale(${scale})`;
                        } else {
                            transformStr = 'translate3d(0px, 0px, 0px) scale(1)';
                        }
                        opacityStr = (1 - abs * 0.35).toFixed(2);
                    }

                    const zStr = String(Math.round(20 - abs * 10));

                    if (cache.t !== transformStr) {
                        card.style.transform = transformStr;
                        cache.t = transformStr;
                    }
                    if (cache.o !== opacityStr) {
                        card.style.opacity = opacityStr;
                        cache.o = opacityStr;
                    }
                    if (cache.z !== zStr) {
                        card.style.zIndex = zStr;
                        cache.z = zStr;
                    }
                    if (cache.pe !== peStr) {
                        card.style.pointerEvents = peStr;
                        cache.pe = peStr;
                    }
                }

                if (closestIdx !== activeIdx) {
                    activeIdx = closestIdx;
                    cards.forEach((c, i) => c.classList.toggle('is-centered', i === activeIdx));
                    syncDots(activeIdx);
                    syncSpotlight(activeIdx, false);
                }

                // If user swipes away while a card is expanded, cleanly collapse & re-measure
                if (expandedIdx !== null && activeIdx !== expandedIdx) {
                    collapseExpanded(false);
                }
            };

            const requestVisualUpdate = () => {
                if (!rafPending) {
                    rafPending = true;
                    requestAnimationFrame(updateVisuals);
                }
            };

            const glideToLeft = (targetLeft, duration = 420) => {
                cancelCurvedScroll();
                if (reducedMotion || duration <= 0) {
                    track.scrollLeft = targetLeft;
                    updateVisuals();
                    return;
                }

                const startLeft = track.scrollLeft;
                const delta = targetLeft - startLeft;
                if (Math.abs(delta) < 1) {
                    updateVisuals();
                    return;
                }

                const startTime = performance.now();
                track.style.scrollSnapType = 'none';

                const step = (now) => {
                    const elapsed = now - startTime;
                    const progress = Math.min(1, elapsed / duration);
                    track.scrollLeft = startLeft + delta * easeOutCubic(progress);
                    updateVisuals();

                    if (progress < 1) {
                        scrollAnimId = requestAnimationFrame(step);
                    } else {
                        scrollAnimId = null;
                        track.style.scrollSnapType = '';
                    }
                };
                scrollAnimId = requestAnimationFrame(step);
            };

            // Smooth GPU-composited FLIP: active card glides BELOW <-> RIGHT SIDE while side characters slide smoothly out/in
            const flipCardState = (card, shouldExpand) => {
                const portrait = card.querySelector('[data-team-portrait]');
                const plate = card.querySelector('[data-team-plate]');
                const idx = parseInt(card.dataset.teamIndex || '0', 10);
                const myToken = ++flipToken;

                if (flipTimeoutId) {
                    clearTimeout(flipTimeoutId);
                    flipTimeoutId = null;
                }

                if (reducedMotion || !portrait || !plate) {
                    isFlipping = false;
                    cards.forEach((c) => { c.style.transition = ''; });
                    card.classList.toggle('is-expanded', shouldExpand);
                    expandedIdx = shouldExpand ? idx : null;
                    measureTrack();
                    track.scrollLeft = getCardCenterLeft(idx);
                    updateVisuals();
                    return;
                }

                // 1. FIRST — capture live rendered positions of active card & nearby siblings in one read pass
                const pFirst = portrait.getBoundingClientRect();
                const cFirst = plate.getBoundingClientRect();
                const nearSiblings = [];
                for (let i = 0; i < cards.length; i++) {
                    if (i === idx || Math.abs(i - idx) > 2) continue;
                    const sib = cards[i];
                    const rFirst = sib.getBoundingClientRect();
                    const parsedOp = parseFloat(getComputedStyle(sib).opacity);
                    nearSiblings.push({
                        i,
                        card: sib,
                        cxFirst: rFirst.left + rFirst.width / 2,
                        wFirst: rFirst.width || 1,
                        opFirst: Number.isFinite(parsedOp) ? parsedOp : (shouldExpand ? 0.65 : 0),
                    });
                }

                // 2. MUTATE — apply final layout state with transitions paused
                isFlipping = true;
                cancelCurvedScroll();
                portrait.style.transition = 'none';
                portrait.style.transform = '';
                plate.style.transition = 'none';
                plate.style.transform = '';
                cards.forEach((c) => {
                    c.style.transition = 'none';
                });
                nearSiblings.forEach(({ card: sib }) => {
                    sib.style.transform = 'none';
                });

                card.classList.toggle('is-expanded', shouldExpand);
                expandedIdx = shouldExpand ? idx : null;

                const activeZ = shouldExpand ? '35' : '20';
                card.style.transform = 'translate3d(0px, 0px, 0px) scale(1)';
                card.style.opacity = '1';
                card.style.zIndex = activeZ;
                card.style.pointerEvents = '';
                cardCache[idx] = { t: 'translate3d(0px, 0px, 0px) scale(1)', o: '1', z: activeZ, pe: '' };

                track.style.scrollSnapType = 'none';
                measureTrack();
                track.scrollLeft = getCardCenterLeft(idx);
                const actualScroll = track.scrollLeft;
                const trackCenter = actualScroll + trackWidth / 2;

                // 3. LAST — single batched geometry read after layout update
                const pLast = portrait.getBoundingClientRect();
                const cLast = plate.getBoundingClientRect();
                nearSiblings.forEach((item) => {
                    const rLast = item.card.getBoundingClientRect();
                    item.cxLast = rLast.left + rLast.width / 2;
                    item.wLast = rLast.width || 1;
                });

                // 4. INVERT — place portrait, plate, and nearby siblings back at their exact pre-click coordinates
                const pDx = pFirst.left - pLast.left;
                const pDy = pFirst.top - pLast.top;
                const cDx = cFirst.left - cLast.left;
                const cDy = cFirst.top - cLast.top;
                portrait.style.transform = `translate3d(${pDx.toFixed(1)}px, ${pDy.toFixed(1)}px, 0)`;
                plate.style.transform = `translate3d(${cDx.toFixed(1)}px, ${cDy.toFixed(1)}px, 0)`;

                const slideOutPx = getSlideOutPx();
                nearSiblings.forEach((item) => {
                    const m = cardMetrics[item.i];
                    const rawDist = m ? (m.center - trackCenter) / m.denom : 1;
                    const abs = Math.min(1, Math.abs(rawDist));
                    const startTx = item.cxFirst - item.cxLast;
                    const startScale = Math.max(0.75, Math.min(1, item.wFirst / item.wLast));
                    const startTy = shouldExpand ? (abs * 12) : 14;
                    const zStr = String(Math.round(20 - abs * 10));

                    item.card.style.transform = `translate3d(${startTx.toFixed(1)}px, ${startTy.toFixed(1)}px, 0px) scale(${startScale.toFixed(3)})`;
                    item.card.style.opacity = item.opFirst.toFixed(2);
                    item.card.style.zIndex = zStr;
                    item.card.style.pointerEvents = 'none';

                    if (shouldExpand) {
                        const dir = item.i < idx ? -1 : 1;
                        item.targetT = `translate3d(${(dir * slideOutPx).toFixed(1)}px, 14.0px, 0px) scale(0.820)`;
                        item.targetO = '0.00';
                        item.targetZ = zStr;
                        item.targetPe = 'none';
                    } else {
                        const targetScale = abs >= 0.015 ? (1 - abs * 0.15) : 1;
                        const targetTy = abs >= 0.015 ? (abs * 12) : 0;
                        item.targetT = `translate3d(0px, ${targetTy.toFixed(1)}px, 0px) scale(${targetScale.toFixed(3)})`;
                        item.targetO = (1 - abs * 0.35).toFixed(2);
                        item.targetZ = zStr;
                        item.targetPe = '';
                    }
                });

                // Keep distant off-screen siblings consistent without animating them
                for (let i = 0; i < cards.length; i++) {
                    if (i === idx || Math.abs(i - idx) <= 2) continue;
                    const farCard = cards[i];
                    if (shouldExpand) {
                        const dir = i < idx ? -1 : 1;
                        const farT = `translate3d(${(dir * slideOutPx).toFixed(1)}px, 14.0px, 0px) scale(0.820)`;
                        farCard.style.transform = farT;
                        farCard.style.opacity = '0.00';
                        farCard.style.pointerEvents = 'none';
                        cardCache[i] = { t: farT, o: '0.00', z: '10', pe: 'none' };
                    } else {
                        farCard.style.pointerEvents = '';
                        cardCache[i].pe = '';
                    }
                }

                // Single forced reflow to commit inverted transforms before GPU playback
                void plate.offsetWidth;

                // 5. PLAY — smooth GPU-only transform + opacity slide (zero layout thrash on mobile)
                const activeCurve = 'transform 0.48s cubic-bezier(0.16, 1, 0.3, 1)';
                const siblingCurve = shouldExpand
                    ? 'transform 0.42s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.30s ease-out'
                    : 'transform 0.48s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.38s ease-out';

                portrait.style.transition = activeCurve;
                plate.style.transition = activeCurve;
                portrait.style.transform = 'translate3d(0, 0, 0)';
                plate.style.transform = 'translate3d(0, 0, 0)';

                nearSiblings.forEach((item) => {
                    item.card.style.transition = siblingCurve;
                    item.card.style.transform = item.targetT;
                    item.card.style.opacity = item.targetO;
                    item.card.style.zIndex = item.targetZ;
                    item.card.style.pointerEvents = item.targetPe;
                    cardCache[item.i] = {
                        t: item.targetT,
                        o: item.targetO,
                        z: item.targetZ,
                        pe: item.targetPe,
                    };
                });

                const cleanup = () => {
                    if (myToken !== flipToken) return;
                    isFlipping = false;
                    flipTimeoutId = null;
                    portrait.style.transition = '';
                    plate.style.transition = '';
                    portrait.style.transform = '';
                    plate.style.transform = '';
                    nearSiblings.forEach(({ card: sib }) => {
                        sib.style.transition = '';
                    });
                    track.style.scrollSnapType = '';
                    updateVisuals();
                };

                plate.addEventListener('transitionend', (ev) => {
                    if (ev.target === plate && ev.propertyName === 'transform') {
                        cleanup();
                    }
                }, { once: true });
                flipTimeoutId = setTimeout(cleanup, 540);
            };

            const collapseExpanded = (animate = true) => {
                if (expandedIdx === null) return;
                const prevCard = cards[expandedIdx];
                if (!prevCard) {
                    expandedIdx = null;
                    return;
                }
                if (animate) {
                    flipCardState(prevCard, false);
                } else {
                    isFlipping = false;
                    ++flipToken;
                    if (flipTimeoutId) {
                        clearTimeout(flipTimeoutId);
                        flipTimeoutId = null;
                    }
                    cards.forEach((c) => {
                        c.style.transition = '';
                        c.style.pointerEvents = '';
                    });
                    prevCard.classList.remove('is-expanded');
                    expandedIdx = null;
                    track.style.scrollSnapType = '';
                    measureTrack();
                    updateVisuals();
                }
            };

            const scrollToCard = (idx, animate = true) => {
                if (isDesktop) {
                    selectDesktopMember(idx, animate);
                    return;
                }
                if (expandedIdx !== null && expandedIdx !== idx) {
                    collapseExpanded(false);
                }
                const targetLeft = getCardCenterLeft(idx);
                glideToLeft(targetLeft, animate ? 420 : 0);
            };

            const handleResize = () => {
                const wasDesktop = isDesktop;
                isDesktop = window.innerWidth >= 1024;
                if (isDesktop) {
                    collapseExpanded(false);
                    selectDesktopMember(activeIdx, false);
                    return;
                }
                measureTrack();
                if (expandedIdx !== null) {
                    track.scrollLeft = getCardCenterLeft(expandedIdx);
                } else if (wasDesktop) {
                    track.scrollLeft = getCardCenterLeft(activeIdx);
                }
                updateVisuals();
            };

            track.addEventListener('scroll', requestVisualUpdate, { passive: true });
            track.addEventListener('pointerdown', cancelCurvedScroll, { passive: true });
            track.addEventListener('touchstart', cancelCurvedScroll, { passive: true });
            track.addEventListener('wheel', cancelCurvedScroll, { passive: true });
            window.addEventListener('resize', handleResize, { passive: true });
            if ('ResizeObserver' in window) {
                new ResizeObserver(() => {
                    if (!panel.classList.contains('hidden') && !isFlipping) {
                        measureTrack();
                        updateVisuals();
                    }
                }).observe(track);
            }

            cards.forEach((card, i) => {
                const closeBtn = card.querySelector('[data-team-close]');
                closeBtn?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (expandedIdx === i) {
                        flipCardState(card, false);
                    }
                });

                card.addEventListener('click', (e) => {
                    if (isDesktop) {
                        selectDesktopMember(i, true);
                        return;
                    }
                    if (i !== activeIdx) {
                        scrollToCard(i, true);
                        return;
                    }
                    if (expandedIdx !== i) {
                        flipCardState(card, true);
                    } else if (e.target.closest('[data-team-portrait]')) {
                        flipCardState(card, false);
                    }
                });
            });

            dots.forEach((dot, i) => {
                dot.addEventListener('click', (e) => {
                    e.stopPropagation();
                    scrollToCard(i, true);
                });
            });

            document.addEventListener('click', (e) => {
                if (expandedIdx === null) return;
                const openCard = cards[expandedIdx];
                if (openCard && !openCard.contains(e.target) && !e.target.closest('[data-team-tab]') && !e.target.closest('[data-team-dot]') && !e.target.closest('#teamDepthPrev') && !e.target.closest('#teamDepthNext')) {
                    flipCardState(openCard, false);
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && expandedIdx !== null) {
                    collapseExpanded(true);
                }
            });

            controllers[key] = {
                prev: () => scrollToCard(activeIdx - 1, true),
                next: () => scrollToCard(activeIdx + 1, true),
                collapse: () => collapseExpanded(false),
                reset: (animateDesktop = false) => {
                    cancelCurvedScroll();
                    collapseExpanded(false);
                    activeIdx = initialIndex;
                    isDesktop = window.innerWidth >= 1024;
                    if (isDesktop) {
                        selectDesktopMember(initialIndex, animateDesktop);
                        return;
                    }
                    measureTrack();
                    const targetLeft = getCardCenterLeft(initialIndex);
                    track.scrollLeft = targetLeft;
                    cards.forEach((c, i) => c.classList.toggle('is-centered', i === activeIdx));
                    syncDots(activeIdx);
                    updateVisuals();
                    requestAnimationFrame(() => {
                        measureTrack();
                        track.scrollLeft = getCardCenterLeft(initialIndex);
                        updateVisuals();
                    });
                },
            };
        };

        teamPanels.forEach(initTeamPanel);

        const switchTeamTab = (targetKey) => {
            if (targetKey === currentTeamKey) return;
            controllers[currentTeamKey]?.collapse();
            currentTeamKey = targetKey;
            teamTabs.forEach((tab) => {
                const isActive = tab.dataset.teamTab === targetKey;
                tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
                tab.className = isActive
                    ? 'px-4 sm:px-5 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-bold transition-all duration-300 cursor-pointer bg-[#1A3524] text-[#F7F5EE] shadow-xs'
                    : 'px-4 sm:px-5 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-bold transition-all duration-300 cursor-pointer text-[#5B6B60] hover:text-[#1A3524]';
            });

            teamPanels.forEach((panel) => {
                const isTarget = panel.dataset.teamPanel === targetKey;
                panel.classList.toggle('hidden', !isTarget);
                panel.classList.remove('team-panel-enter');
                if (isTarget) {
                    void panel.offsetWidth;
                    panel.classList.add('team-panel-enter');
                }
            });

            controllers[targetKey]?.reset(true);
        };

        teamTabs.forEach((tab) => {
            tab.addEventListener('click', () => switchTeamTab(tab.dataset.teamTab));
        });

        teamPrevBtn?.addEventListener('click', () => controllers[currentTeamKey]?.prev());
        teamNextBtn?.addEventListener('click', () => controllers[currentTeamKey]?.next());

        // Initialize default active tab ("produsen") cleanly centered without fighting user scroll
        controllers[currentTeamKey]?.reset(false);
    }

    // 5. Homepage Inline 3-Video Tutorial Theater (No Popup + Dynamic Ringkasan Cepat + True Fullscreen)
    const theater = document.getElementById('homeTutorialTheater');
    if (theater) {
        const videos = JSON.parse(theater.dataset.homeVideos || '[]');
        const stageEl = document.getElementById('homeVideoStage');
        const coverEl = document.getElementById('homeVideoCover');
        const playerWrap = document.getElementById('homeVideoPlayerWrap');
        const thumbEl = document.getElementById('homeVideoThumb');
        const catEl = document.getElementById('homeVideoCategory');
        const durEl = document.getElementById('homeVideoDuration');
        const titleEl = document.getElementById('homeVideoTitle');
        const subEl = document.getElementById('homeVideoSubtitle');
        const cardBtns = Array.from(theater.querySelectorAll('[data-home-video-card]'));

        const summaryCard = document.getElementById('homeSummaryCard');
        const summaryTitleEl = document.getElementById('homeSummaryTitle');
        const summaryBadgeEl = document.getElementById('homeSummaryBadge');
        const summaryStepsEl = document.getElementById('homeSummarySteps');
        const summaryProductLink = document.getElementById('homeSummaryProductLink');
        const summaryPlayBtn = document.getElementById('homeSummaryPlayBtn');

        const fsBtn = document.getElementById('homeVideoFullscreenBtn');
        const fsExpandIcon = document.getElementById('homeVideoFsExpandIcon');
        const fsExitIcon = document.getElementById('homeVideoFsExitIcon');
        const fsLabel = document.getElementById('homeVideoFsLabel');
        const heroPlayBtn = document.getElementById('heroPlayInlineVideoBtn');

        let activeVideoIdx = 0;
        let isPlayingInline = false;
        let activeStepIdx = 0;
        let stepAutoTimer = null;
        let isAutoAdvancing = true;

        const escapeHtml = (str) => String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');

        const stopAutoStep = () => {
            if (stepAutoTimer) {
                window.clearInterval(stepAutoTimer);
                stepAutoTimer = null;
            }
        };

        const highlightSummaryStep = (stepIdx) => {
            if (!summaryStepsEl) return;
            summaryStepsEl.querySelectorAll('[data-summary-step]').forEach((row, i) => {
                const active = isPlayingInline && i === stepIdx;
                row.classList.toggle('bg-[#F7F5EE]', active);
                row.classList.toggle('ring-1', active);
                row.classList.toggle('ring-[#1A3524]/15', active);
            });
        };

        const renderSummarySteps = (video) => {
            if (!summaryStepsEl) return;
            const steps = Array.isArray(video.steps) ? video.steps : [];
            summaryStepsEl.innerHTML = steps.map((s, idx) => `
                <div data-summary-step="${idx}" class="flex items-start gap-3 sm:gap-3.5 p-2 -mx-2 rounded-xl transition-colors duration-200 border-b border-[#ECE5D8] last:border-0 cursor-pointer hover:bg-[#F7F5EE]">
                    <span class="w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-[#1A3524] text-[#DFC89F] font-bold text-[11px] sm:text-xs flex items-center justify-center shrink-0 mt-0.5">
                        ${escapeHtml(s.step || ('0' + (idx + 1)))}
                    </span>
                    <div class="min-w-0">
                        <h4 class="font-sans font-bold text-xs sm:text-sm text-[#1A3524]">${escapeHtml(s.title)}</h4>
                        <p class="text-[11px] sm:text-sm text-[#5B6B60] leading-relaxed mt-0.5">${escapeHtml(s.description)}</p>
                    </div>
                </div>
            `).join('');

            summaryStepsEl.querySelectorAll('[data-summary-step]').forEach((row) => {
                row.addEventListener('click', () => {
                    const idx = parseInt(row.dataset.summaryStep || '0', 10);
                    if (!isPlayingInline) {
                        playInlineVideo(activeVideoIdx, idx);
                    } else {
                        setInlineGuideStep(idx);
                    }
                });
            });

            if (summaryTitleEl) summaryTitleEl.textContent = video.summary_title || video.title;
            if (summaryBadgeEl) summaryBadgeEl.textContent = video.category || 'Panduan';
            if (summaryProductLink) summaryProductLink.href = video.product_url || '#';

            if (summaryCard) {
                summaryCard.classList.remove('home-video-fade');
                void summaryCard.offsetWidth;
                summaryCard.classList.add('home-video-fade');
            }
            highlightSummaryStep(activeStepIdx);
        };

        const syncCardSelectionUI = (selectedIdx) => {
            cardBtns.forEach((btn, idx) => {
                const isActive = idx === selectedIdx;
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                btn.className = isActive
                    ? 'flex flex-col gap-1.5 sm:gap-2 p-1.5 sm:p-3 rounded-xl sm:rounded-2xl border transition-all duration-300 text-center sm:text-left cursor-pointer group bg-[#1A3524] border-[#1A3524] text-white shadow-md'
                    : 'flex flex-col gap-1.5 sm:gap-2 p-1.5 sm:p-3 rounded-xl sm:rounded-2xl border transition-all duration-300 text-center sm:text-left cursor-pointer group bg-white border-[#E0D8C8] text-[#1A3524] hover:border-[#1A3524]';

                const badge = btn.querySelector('[data-card-badge]');
                const shortLabel = btn.querySelector('[data-card-short]');
                const cat = btn.querySelector('[data-card-cat]');
                const title = btn.querySelector('[data-card-title]');
                if (badge) {
                    badge.textContent = isActive ? (isPlayingInline ? '● Diputar' : '▶ Aktif') : '0' + (idx + 1);
                    badge.className = isActive
                        ? 'absolute top-1 left-1 sm:top-2 sm:left-2 px-1.5 sm:px-2 py-0.5 rounded-full text-[8.5px] sm:text-[9.5px] font-bold leading-none bg-[#DFC89F] text-[#13281B]'
                        : 'absolute top-1 left-1 sm:top-2 sm:left-2 px-1.5 sm:px-2 py-0.5 rounded-full text-[8.5px] sm:text-[9.5px] font-bold leading-none bg-black/55 text-white backdrop-blur-xs';
                }
                if (shortLabel) {
                    shortLabel.className = isActive
                        ? 'sm:hidden text-[10px] font-bold leading-tight truncate text-[#DFC89F]'
                        : 'sm:hidden text-[10px] font-bold leading-tight truncate text-[#1A3524]';
                }
                if (cat) {
                    cat.className = isActive
                        ? 'hidden sm:block text-[10px] font-bold uppercase tracking-wider truncate text-[#DFC89F]'
                        : 'hidden sm:block text-[10px] font-bold uppercase tracking-wider truncate text-[#9A7120]';
                }
                if (title) {
                    title.className = isActive
                        ? 'hidden sm:block text-xs font-bold line-clamp-2 leading-snug text-white'
                        : 'hidden sm:block text-xs font-bold line-clamp-2 leading-snug text-[#1A3524]';
                }
            });
        };

        const exitInlinePlayer = () => {
            stopAutoStep();
            isPlayingInline = false;
            if (playerWrap) {
                playerWrap.innerHTML = '';
                playerWrap.classList.add('hidden');
            }
            coverEl?.classList.remove('hidden');
            if (summaryPlayBtn) summaryPlayBtn.textContent = '▶ Putar di Sini';
            syncCardSelectionUI(activeVideoIdx);
            highlightSummaryStep(-1);
        };

        const setInlineGuideStep = (stepIdx) => {
            const video = videos[activeVideoIdx];
            if (!video || !playerWrap) return;
            const steps = Array.isArray(video.steps) ? video.steps : [];
            if (!steps.length) return;
            activeStepIdx = ((stepIdx % steps.length) + steps.length) % steps.length;
            const s = steps[activeStepIdx];

            const numEl = playerWrap.querySelector('[data-inline-step-num]');
            const titleStepEl = playerWrap.querySelector('[data-inline-step-title]');
            const descStepEl = playerWrap.querySelector('[data-inline-step-desc]');
            const countEl = playerWrap.querySelector('[data-inline-step-count]');
            const bodyBox = playerWrap.querySelector('[data-inline-step-body]');

            if (numEl) numEl.textContent = s.step || ('0' + (activeStepIdx + 1));
            if (titleStepEl) titleStepEl.textContent = s.title || '';
            if (descStepEl) descStepEl.textContent = s.description || '';
            if (countEl) countEl.textContent = `Langkah ${activeStepIdx + 1} / ${steps.length}`;
            if (bodyBox) {
                bodyBox.classList.remove('home-video-fade');
                void bodyBox.offsetWidth;
                bodyBox.classList.add('home-video-fade');
            }

            playerWrap.querySelectorAll('[data-inline-seg]').forEach((seg, i) => {
                seg.className = i === activeStepIdx
                    ? 'h-1.5 flex-1 rounded-full bg-[#DFC89F] transition-all cursor-pointer'
                    : (i < activeStepIdx
                        ? 'h-1.5 flex-1 rounded-full bg-[#DFC89F]/60 hover:bg-[#DFC89F]/85 transition-all cursor-pointer'
                        : 'h-1.5 flex-1 rounded-full bg-white/25 hover:bg-white/45 transition-all cursor-pointer');
            });

            highlightSummaryStep(activeStepIdx);
        };

        const startAutoStep = () => {
            stopAutoStep();
            if (!isAutoAdvancing) return;
            stepAutoTimer = window.setInterval(() => {
                setInlineGuideStep(activeStepIdx + 1);
            }, 4800);
        };

        const playInlineVideo = (idx = activeVideoIdx, startStep = 0) => {
            const video = videos[idx];
            if (!video || !playerWrap) return;

            stopAutoStep();
            isPlayingInline = true;
            activeStepIdx = startStep;
            coverEl?.classList.add('hidden');
            playerWrap.classList.remove('hidden');

            if (video.video_file_url) {
                playerWrap.innerHTML = `
                    <video src="${escapeHtml(video.video_file_url)}" poster="${escapeHtml(video.thumbnail_url)}" controls autoplay playsinline class="w-full h-full object-contain bg-black"></video>
                    <button type="button" data-inline-stop aria-label="Tutup pemutar" class="absolute top-3 left-3 sm:top-4 sm:left-4 z-30 inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-black/55 hover:bg-black/80 text-white text-[11px] font-bold backdrop-blur-md border border-white/20 cursor-pointer">
                        <span>←</span><span>Sampul</span>
                    </button>
                `;
            } else if (video.embed_url) {
                const sep = video.embed_url.includes('?') ? '&' : '?';
                playerWrap.innerHTML = `
                    <iframe src="${escapeHtml(video.embed_url)}${sep}autoplay=1" class="w-full h-full bg-black" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen" allowfullscreen></iframe>
                    <button type="button" data-inline-stop aria-label="Tutup pemutar" class="absolute top-3 left-3 sm:top-4 sm:left-4 z-30 inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-black/55 hover:bg-black/80 text-white text-[11px] font-bold backdrop-blur-md border border-white/20 cursor-pointer">
                        <span>←</span><span>Sampul</span>
                    </button>
                `;
            } else {
                const steps = Array.isArray(video.steps) ? video.steps : [];
                const segsHtml = steps.map((_, i) => `<button type="button" data-inline-seg="${i}" aria-label="Langkah ${i + 1}" class="h-1.5 flex-1 rounded-full bg-white/25 transition-all cursor-pointer"></button>`).join('');
                playerWrap.innerHTML = `
                    <div class="relative w-full h-full flex flex-col justify-between p-3 sm:p-7 text-[#F7F5EE] overflow-hidden select-none">
                        <img src="${escapeHtml(video.thumbnail_url)}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-30 scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0D1E14]/95 via-[#13281B]/72 to-[#0D1E14]/75"></div>

                        <div class="relative z-10 flex items-center gap-1.5 sm:gap-2 pr-16 sm:pr-28">
                            <span class="px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full bg-[#DFC89F] text-[#13281B] text-[9.5px] sm:text-[11px] font-bold truncate">${escapeHtml(video.category)}</span>
                            <span data-inline-step-count class="text-[10px] sm:text-xs font-semibold text-[#DFC89F]/90 shrink-0"></span>
                        </div>

                        <div data-inline-step-body class="relative z-10 max-w-2xl space-y-1 sm:space-y-2.5 my-auto py-1">
                            <div class="flex items-center gap-2 sm:gap-3">
                                <span data-inline-step-num class="w-7 h-7 sm:w-11 sm:h-11 rounded-full bg-[#DFC89F] text-[#13281B] font-bold text-[11px] sm:text-base flex items-center justify-center shrink-0 shadow-md">01</span>
                                <h4 data-inline-step-title class="font-display text-sm sm:text-2xl md:text-3xl text-white leading-tight line-clamp-2"></h4>
                            </div>
                            <p data-inline-step-desc class="text-[11.5px] sm:text-sm md:text-base text-[#F7F5EE]/90 leading-snug sm:leading-relaxed line-clamp-3 sm:line-clamp-none pl-0 sm:pl-14"></p>
                        </div>

                        <div class="relative z-10 space-y-2 sm:space-y-2.5">
                            <div class="flex items-center gap-1.5">${segsHtml}</div>
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5 sm:gap-2">
                                    <button type="button" data-inline-prev aria-label="Langkah sebelumnya" class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/12 hover:bg-white/25 text-white flex items-center justify-center text-xs sm:text-sm transition cursor-pointer">‹</button>
                                    <button type="button" data-inline-toggle class="px-2.5 sm:px-3 py-1 rounded-full bg-[#DFC89F] text-[#13281B] text-[10px] sm:text-xs font-bold transition cursor-pointer">⏸ Jeda</button>
                                    <button type="button" data-inline-next aria-label="Langkah berikutnya" class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/12 hover:bg-white/25 text-white flex items-center justify-center text-xs sm:text-sm transition cursor-pointer">›</button>
                                </div>
                                <button type="button" data-inline-stop class="px-2.5 sm:px-3 py-1 rounded-full bg-white/12 hover:bg-white/25 text-[#F7F5EE] text-[10px] sm:text-xs font-semibold transition cursor-pointer">✕ Tutup</button>
                            </div>
                        </div>
                    </div>
                `;

                isAutoAdvancing = true;
                setInlineGuideStep(startStep);
                startAutoStep();

                playerWrap.querySelector('[data-inline-prev]')?.addEventListener('click', () => {
                    setInlineGuideStep(activeStepIdx - 1);
                    startAutoStep();
                });
                playerWrap.querySelector('[data-inline-next]')?.addEventListener('click', () => {
                    setInlineGuideStep(activeStepIdx + 1);
                    startAutoStep();
                });
                const toggleBtn = playerWrap.querySelector('[data-inline-toggle]');
                toggleBtn?.addEventListener('click', () => {
                    isAutoAdvancing = !isAutoAdvancing;
                    toggleBtn.textContent = isAutoAdvancing ? '⏸ Jeda' : '▶ Lanjut';
                    if (isAutoAdvancing) startAutoStep();
                    else stopAutoStep();
                });
                playerWrap.querySelectorAll('[data-inline-seg]').forEach((seg) => {
                    seg.addEventListener('click', () => {
                        setInlineGuideStep(parseInt(seg.dataset.inlineSeg || '0', 10));
                        startAutoStep();
                    });
                });
            }

            playerWrap.querySelector('[data-inline-stop]')?.addEventListener('click', exitInlinePlayer);
            if (summaryPlayBtn) summaryPlayBtn.textContent = '⏹ Kembali ke Sampul';
            syncCardSelectionUI(activeVideoIdx);
        };

        const selectHomeVideo = (idx, autoPlay = false) => {
            if (!videos[idx]) return;
            const wasPlaying = isPlayingInline;
            activeVideoIdx = idx;
            activeStepIdx = 0;
            const v = videos[idx];

            if (thumbEl) {
                thumbEl.src = v.thumbnail_url;
                thumbEl.alt = v.title;
            }
            if (catEl) catEl.textContent = v.category;
            if (durEl) durEl.textContent = v.duration_label;
            if (titleEl) titleEl.textContent = v.title;
            if (subEl) subEl.textContent = v.subtitle || '';

            renderSummarySteps(v);

            if (autoPlay || wasPlaying) {
                playInlineVideo(idx, 0);
            } else {
                exitInlinePlayer();
                if (coverEl) {
                    coverEl.classList.remove('home-video-fade');
                    void coverEl.offsetWidth;
                    coverEl.classList.add('home-video-fade');
                }
            }
        };

        cardBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const idx = parseInt(btn.dataset.homeVideoCard || '0', 10);
                if (idx === activeVideoIdx && !isPlayingInline) {
                    playInlineVideo(idx, 0);
                } else {
                    selectHomeVideo(idx, false);
                }
            });
        });

        coverEl?.addEventListener('click', () => playInlineVideo(activeVideoIdx, 0));
        coverEl?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                playInlineVideo(activeVideoIdx, 0);
            }
        });

        summaryPlayBtn?.addEventListener('click', () => {
            if (isPlayingInline) {
                exitInlinePlayer();
            } else {
                playInlineVideo(activeVideoIdx, 0);
            }
        });

        // Hero "Tonton Tutorial Pemakaian" button -> scroll to #panduan-pemakaian & play inline directly (no popup)
        heroPlayBtn?.addEventListener('click', () => {
            const section = document.getElementById('panduan-pemakaian');
            if (section) {
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
            playInlineVideo(activeVideoIdx, 0);
        });

        // True Fullscreen API + Pseudo-Fullscreen Fallback (works on Desktop, Android, & iOS)
        const syncFullscreenUI = () => {
            const nativeFs = document.fullscreenElement === stageEl || document.webkitFullscreenElement === stageEl;
            const pseudoFs = stageEl?.classList.contains('is-pseudo-fullscreen');
            const isFs = Boolean(nativeFs || pseudoFs);
            fsExpandIcon?.classList.toggle('hidden', isFs);
            fsExitIcon?.classList.toggle('hidden', !isFs);
            if (fsLabel) fsLabel.textContent = isFs ? 'Keluar' : 'Full';
            fsBtn?.setAttribute('aria-label', isFs ? 'Keluar dari layar penuh' : 'Perbesar video layar penuh');
            if (!isFs) {
                document.body.style.overflow = '';
            }
        };

        const toggleStageFullscreen = async (e) => {
            e?.stopPropagation();
            if (!stageEl) return;

            const nativeFs = document.fullscreenElement === stageEl || document.webkitFullscreenElement === stageEl;
            const pseudoFs = stageEl.classList.contains('is-pseudo-fullscreen');

            if (nativeFs) {
                try {
                    if (document.exitFullscreen) await document.exitFullscreen();
                    else if (document.webkitExitFullscreen) document.webkitExitFullscreen();
                } catch {}
                return;
            }

            if (pseudoFs) {
                stageEl.classList.remove('is-pseudo-fullscreen');
                document.body.style.overflow = '';
                syncFullscreenUI();
                return;
            }

            if (!isPlayingInline) {
                playInlineVideo(activeVideoIdx, 0);
            }

            if (stageEl.requestFullscreen) {
                try {
                    await stageEl.requestFullscreen();
                    syncFullscreenUI();
                    return;
                } catch {}
            } else if (stageEl.webkitRequestFullscreen) {
                try {
                    stageEl.webkitRequestFullscreen();
                    syncFullscreenUI();
                    return;
                } catch {}
            }

            // Fallback fullscreen for iOS Safari / embedded viewers
            stageEl.classList.add('is-pseudo-fullscreen');
            document.body.style.overflow = 'hidden';
            syncFullscreenUI();
        };

        fsBtn?.addEventListener('click', toggleStageFullscreen);
        document.addEventListener('fullscreenchange', syncFullscreenUI);
        document.addEventListener('webkitfullscreenchange', syncFullscreenUI);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && stageEl?.classList.contains('is-pseudo-fullscreen')) {
                stageEl.classList.remove('is-pseudo-fullscreen');
                document.body.style.overflow = '';
                syncFullscreenUI();
            }
        });

        // Wire initial Ringkasan Cepat step rows so clicking them plays inline right away
        summaryStepsEl?.querySelectorAll('[data-summary-step]').forEach((row) => {
            row.addEventListener('click', () => {
                const idx = parseInt(row.dataset.summaryStep || '0', 10);
                playInlineVideo(activeVideoIdx, idx);
            });
        });
    }
});
</script>
@endpush

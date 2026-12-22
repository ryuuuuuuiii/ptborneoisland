<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($siteSettings['company_name'] ?? 'PT Borneo Island') . ' — Bahan Baku Alami Nusantara')</title>
    <meta name="description" content="@yield('meta_description', $siteSettings['hero_subtitle'] ?? 'Katalog resmi bubuk cangkang kerang alami dan bahan baku alami dari PT Borneo Island.')">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>
    @if(request()->routeIs('home'))
        <link rel="preload" as="image" href="{{ \App\Models\Product::resolveAssetUrl('images/site/hero-shells-bg.jpg') }}" fetchpriority="high">
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-[#F7F5EE] text-[#1A2E21] antialiased selection:bg-[#1A3524] selection:text-[#F7F5EE]">
    {{-- Top Scroll Progress Bar --}}
    <div id="scrollProgress" class="scroll-progress" aria-hidden="true"></div>

    {{-- Floating Pill Navigation --}}
    <header id="siteNav" class="site-nav-wrap">
        <div class="site-nav-inner px-3.5 sm:px-6 py-2 sm:py-3 flex items-center justify-between gap-2.5 sm:gap-4">
            {{-- Brand Mark --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group shrink-0 min-w-0">
                <img
                    src="{{ asset('images/brand/logo-pt.svg') }}"
                    alt="Logo {{ $siteSettings['company_name'] }}"
                    width="44"
                    height="44"
                    class="w-9 h-9 sm:w-11 sm:h-11 rounded-full shadow-sm transition-transform duration-300 group-hover:scale-105 shrink-0"
                >
                <div class="leading-tight min-w-0">
                    <span class="block font-display font-semibold text-[15px] sm:text-lg text-[#1A3524] tracking-tight truncate">{{ $siteSettings['company_name'] }}</span>
                    <span class="block text-[9px] sm:text-[11px] font-semibold uppercase tracking-[0.12em] sm:tracking-[0.14em] text-[#5B6B60] truncate max-w-[145px] sm:max-w-none">{{ $siteSettings['company_tagline'] }}</span>
                </div>
            </a>

            {{-- Desktop Menu --}}
            <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-[#1A3524]" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>

                {{-- Catalog Dropdown --}}
                <div class="relative group">
                    <a href="{{ route('catalog') }}" class="nav-link inline-flex items-center gap-1.5 py-1 {{ request()->routeIs('catalog', 'product.show', 'tracking.index') ? 'is-active' : '' }}">
                        <span>Produk</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/></svg>
                    </a>
                    <div class="invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 absolute left-0 top-full pt-3 w-72 z-50">
                        <div class="bg-[#F7F5EE] rounded-2xl border border-[#E0D8C8] shadow-xl p-2">
                            <a href="{{ route('catalog') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl hover:bg-[#ECE5D8] transition">
                                <div>
                                    <div class="text-sm font-bold text-[#1A3524]">Semua Produk</div>
                                    <div class="text-xs text-[#5B6B60]">Bandingkan varian & hitung dosis</div>
                                </div>
                                <span class="text-xs font-bold text-[#1A3524]">→</span>
                            </a>
                            <a href="{{ route('tracking.index') }}" class="flex items-center justify-between px-3.5 py-2 rounded-xl hover:bg-[#ECE5D8] transition mt-0.5">
                                <div>
                                    <div class="text-sm font-bold text-[#1A3524]">📍 Lacak Pesanan</div>
                                    <div class="text-[11px] text-[#5B6B60]">Cek posisi pengiriman dengan kode</div>
                                </div>
                                <span class="text-xs font-bold text-[#9A7120]">→</span>
                            </a>
                            <div class="my-1.5 border-t border-[#E0D8C8]"></div>
                            @foreach($navProducts as $np)
                                <a href="{{ route('product.show', $np->slug) }}" class="flex items-center justify-between gap-2 px-3.5 py-2 rounded-xl hover:bg-[#ECE5D8] transition">
                                    <div class="min-w-0">
                                        <div class="text-sm font-semibold text-[#1A3524] truncate">{{ $np->name }}</div>
                                        <div class="text-[11px] text-[#5B6B60] truncate">{{ $np->tagline ?? 'Bahan baku alami' }}</div>
                                    </div>
                                    @if($np->status === 'active')
                                        <span class="shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#1A3524]/10 text-[#1A3524]">Tersedia</span>
                                    @else
                                        <span class="shrink-0 text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#DFC89F]/50 text-[#6F5219]">Segera</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <a href="{{ route('reviews.index') }}" class="nav-link {{ request()->routeIs('reviews.index') ? 'is-active' : '' }}">Ulasan</a>
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Kontak</a>
            </nav>

            {{-- Right Actions --}}
            @php
                $primaryOrderProduct = $navProducts->firstWhere('status', 'active') ?? $navProducts->first();
                $primaryOrderUrl = $primaryOrderProduct ? route('product.show', $primaryOrderProduct->slug) . '#pesan-produk' : route('catalog');
                $activeLang = app()->getLocale() === 'en' ? 'en' : 'id';
            @endphp
            <div class="hidden lg:flex items-center gap-2.5">
                <form action="{{ route('catalog') }}" method="GET" class="relative">
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari produk / varian..."
                        class="w-40 xl:w-48 pl-9 pr-3.5 py-2 text-xs font-medium rounded-full bg-white/55 backdrop-blur-sm border border-white/70 text-[#1A3524] placeholder-[#5B6B60] focus:outline-none focus:border-[#1A3524] focus:bg-white/90 transition"
                    >
                    <svg class="w-4 h-4 text-[#5B6B60] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                </form>
                <div class="lang-toggle-pill shrink-0" role="group" aria-label="Pilih bahasa" data-no-i18n>
                    <button type="button" data-lang-switch="id" aria-pressed="{{ $activeLang === 'id' ? 'true' : 'false' }}" class="lang-toggle-btn {{ $activeLang === 'id' ? 'is-active' : '' }}">ID</button>
                    <button type="button" data-lang-switch="en" aria-pressed="{{ $activeLang === 'en' ? 'true' : 'false' }}" class="lang-toggle-btn {{ $activeLang === 'en' ? 'is-active' : '' }}">EN</button>
                </div>
                <a href="{{ $primaryOrderUrl }}" class="btn-primary text-xs sm:text-sm !py-2.5 !px-5 shrink-0">
                    <span>Pesan Sekarang</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
            </div>

            {{-- Mobile Quick Language Switcher + CTA --}}
            <div class="flex lg:hidden items-center gap-1.5 shrink-0">
                <div class="lang-toggle-pill shrink-0" role="group" aria-label="Pilih bahasa" data-no-i18n>
                    <button type="button" data-lang-switch="id" aria-pressed="{{ $activeLang === 'id' ? 'true' : 'false' }}" class="lang-toggle-btn !px-2 !py-0.5 text-[10px] {{ $activeLang === 'id' ? 'is-active' : '' }}">ID</button>
                    <button type="button" data-lang-switch="en" aria-pressed="{{ $activeLang === 'en' ? 'true' : 'false' }}" class="lang-toggle-btn !px-2 !py-0.5 text-[10px] {{ $activeLang === 'en' ? 'is-active' : '' }}">EN</button>
                </div>
                <a href="{{ $primaryOrderUrl }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-[#1A3524] text-[#F7F5EE] text-xs font-bold shadow-xs active:scale-95 transition">
                    <span>Pesan</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main id="siteMain" class="spa-main-transition">
        @yield('content')
    </main>

    {{-- Global Footer --}}
    <footer class="relative bg-[#1A3524] text-[#F7F5EE] pt-11 pb-24 lg:pt-16 lg:pb-10 overflow-hidden">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-5 sm:h-7 footer-fade-from-cream" aria-hidden="true"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-7 lg:gap-10 pb-8 lg:pb-12 border-b border-white/15">
                <div class="lg:col-span-4 space-y-3 sm:space-y-4">
                    <div class="flex items-center gap-3">
                        <img
                            src="{{ asset('images/brand/logo-pt.svg') }}"
                            alt="Logo {{ $siteSettings['company_name'] }}"
                            width="44"
                            height="44"
                            class="w-10 h-10 sm:w-11 sm:h-11 rounded-full ring-1 ring-[#DFC89F]/45 shadow-sm shrink-0"
                        >
                        <div>
                            <h2 class="font-display text-lg sm:text-xl text-white">{{ $siteSettings['company_name'] }}</h2>
                            <p class="text-[10px] sm:text-[11px] uppercase tracking-[0.14em] text-[#DFC89F]">{{ $siteSettings['company_tagline'] }}</p>
                        </div>
                    </div>
                    <p class="text-xs sm:text-sm text-[#F7F5EE]/75 leading-relaxed max-w-sm">
                        Pemasok bahan baku alami Indonesia: bubuk cangkang kerang, bonggol jagung kering, dan bubuk daun pisang kering Grade A.
                    </p>
                    <p class="hidden sm:block text-xs font-semibold tracking-wider uppercase text-[#DFC89F]">{{ $siteSettings['brand_motto'] }}</p>
                </div>

                {{-- Mobile 2-Column Compact Links (Desktop keeps 2 separate grid columns via lg:contents) --}}
                <div class="grid grid-cols-2 gap-6 lg:contents">
                    <div class="lg:col-span-2 space-y-2.5 sm:space-y-3">
                        <h3 class="font-sans text-[11px] sm:text-xs font-bold uppercase tracking-[0.14em] text-[#DFC89F]">Navigasi</h3>
                        <ul class="space-y-2 text-xs sm:text-sm text-[#F7F5EE]/80">
                            <li><a href="{{ route('home') }}" class="hover:text-[#DFC89F] transition">Beranda</a></li>
                            <li><a href="{{ route('home') }}#profil-perusahaan" class="hover:text-[#DFC89F] transition">Profil Perusahaan</a></li>
                            <li><a href="{{ route('home') }}#tim-kami" class="hover:text-[#DFC89F] transition">Produsen &amp; Developer</a></li>
                            <li><a href="{{ route('catalog') }}" class="hover:text-[#DFC89F] transition">Produk</a></li>
                            <li><a href="{{ route('tracking.index') }}" class="hover:text-[#DFC89F] transition">Lacak Pesanan</a></li>
                            <li><a href="{{ route('reviews.index') }}" class="hover:text-[#DFC89F] transition">Ulasan &amp; Rating</a></li>
                            <li><a href="{{ route('contact') }}" class="hover:text-[#DFC89F] transition">Kontak</a></li>
                        </ul>
                    </div>

                    <div class="lg:col-span-3 space-y-2.5 sm:space-y-3">
                        <h3 class="font-sans text-[11px] sm:text-xs font-bold uppercase tracking-[0.14em] text-[#DFC89F]">Produk Kami</h3>
                        <ul class="space-y-2 text-xs sm:text-sm text-[#F7F5EE]/80">
                            @foreach($navProducts as $np)
                                <li>
                                    <a href="{{ route('product.show', $np->slug) }}" class="hover:text-[#DFC89F] transition inline-flex items-center gap-1.5 leading-snug">
                                        <span>{{ $np->name }}</span>
                                        @if($np->status !== 'active')
                                            <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-white/10 text-[#DFC89F]">Segera</span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="lg:col-span-3 space-y-2.5 sm:space-y-3">
                    <h3 class="font-sans text-[11px] sm:text-xs font-bold uppercase tracking-[0.14em] text-[#DFC89F]">Hubungi Tim Sales</h3>
                    <div class="flex flex-wrap gap-2 sm:hidden">
                        <a href="https://wa.me/{{ preg_replace('/\D+/', '', $siteSettings['whatsapp_number']) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-white">
                            <span>💬</span><span>{{ $siteSettings['whatsapp_display'] }}</span>
                        </a>
                        <a href="mailto:{{ $siteSettings['email'] }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs text-[#F7F5EE]/90">
                            <span>✉️</span><span>Email</span>
                        </a>
                    </div>
                    <ul class="space-y-2 sm:space-y-3 text-xs sm:text-sm text-[#F7F5EE]/80">
                        <li class="flex items-start gap-2">
                            <span class="text-[#DFC89F] mt-0.5">📍</span>
                            <span>{{ $siteSettings['address'] }}</span>
                        </li>
                        <li class="hidden sm:flex items-center gap-2.5">
                            <span class="text-[#DFC89F]">💬</span>
                            <a href="https://wa.me/{{ preg_replace('/\D+/', '', $siteSettings['whatsapp_number']) }}" target="_blank" rel="noopener" class="hover:text-[#DFC89F] font-semibold transition">
                                {{ $siteSettings['whatsapp_display'] }}
                            </a>
                        </li>
                        <li class="hidden sm:flex items-center gap-2.5">
                            <span class="text-[#DFC89F]">✉️</span>
                            <a href="mailto:{{ $siteSettings['email'] }}" class="hover:text-[#DFC89F] transition">{{ $siteSettings['email'] }}</a>
                        </li>
                        <li class="text-[11px] sm:text-xs text-[#F7F5EE]/60">
                            Jam layanan: {{ $siteSettings['operational_hours'] }}
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-5 sm:pt-6 flex flex-col sm:flex-row items-center justify-between gap-2.5 sm:gap-4 text-[11px] sm:text-xs text-[#F7F5EE]/60 text-center sm:text-left">
                <p>&copy; {{ date('Y') }} {{ $siteSettings['company_name'] }}.</p>
                <div class="flex items-center gap-4 sm:gap-5">
                    <span>Hingga {{ $siteSettings['production_capacity_ton'] }} ton/bln</span>
                    <a href="{{ route('admin.login') }}" class="text-[#F7F5EE]/70 hover:text-[#DFC89F] underline underline-offset-4 transition">Admin</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Sleek Mobile Bottom Tab Navigation (App-Style Quick Access) --}}
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-[#F7F5EE]/95 backdrop-blur-md border-t border-[#E0D8C8] shadow-[0_-4px_20px_rgba(19,40,27,0.08)] mobile-bottom-nav" aria-label="Navigasi cepat mobile">
        <div class="grid grid-cols-4 max-w-lg mx-auto px-2 pt-1.5">
            @php
                $isHome = request()->routeIs('home');
                $isCatalog = request()->routeIs('catalog', 'product.show', 'tracking.index');
                $isReviews = request()->routeIs('reviews.index');
                $isContact = request()->routeIs('contact');
            @endphp
            <a href="{{ route('home') }}" data-mobile-nav-link data-nav-key="home" class="flex flex-col items-center justify-center gap-0.5 py-1 rounded-xl transition {{ $isHome ? 'text-[#1A3524] font-bold' : 'text-[#5B6B60] font-medium' }}">
                <span data-nav-icon class="w-8 h-6 rounded-full flex items-center justify-center transition-colors duration-200 {{ $isHome ? 'bg-[#1A3524] text-[#DFC89F]' : '' }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5"/></svg>
                </span>
                <span class="text-[10px]">Beranda</span>
            </a>
            <a href="{{ route('catalog') }}" data-mobile-nav-link data-nav-key="catalog" class="flex flex-col items-center justify-center gap-0.5 py-1 rounded-xl transition {{ $isCatalog ? 'text-[#1A3524] font-bold' : 'text-[#5B6B60] font-medium' }}">
                <span data-nav-icon class="w-8 h-6 rounded-full flex items-center justify-center transition-colors duration-200 {{ $isCatalog ? 'bg-[#1A3524] text-[#DFC89F]' : '' }}">
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 8.5h14l-.9 10.2a2 2 0 0 1-2 1.8H7.9a2 2 0 0 1-2-1.8L5 8.5Z"/>
                        <path d="M8.5 8.5V6.75a3.5 3.5 0 0 1 7 0V8.5"/>
                        <path d="M14.8 11.7c-2.6.2-4.6 1.7-4.8 4.6 2.9-.2 4.6-2 4.8-4.6Z" fill="currentColor" fill-opacity="0.18"/>
                        <path d="M9.6 17l2.5-2.5"/>
                    </svg>
                </span>
                <span class="text-[10px]">Produk</span>
            </a>
            <a href="{{ route('reviews.index') }}" data-mobile-nav-link data-nav-key="reviews" class="flex flex-col items-center justify-center gap-0.5 py-1 rounded-xl transition {{ $isReviews ? 'text-[#1A3524] font-bold' : 'text-[#5B6B60] font-medium' }}">
                <span data-nav-icon class="w-8 h-6 rounded-full flex items-center justify-center transition-colors duration-200 {{ $isReviews ? 'bg-[#1A3524] text-[#DFC89F]' : '' }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 2.7 5.5 6 .9-4.3 4.2 1 6-5.4-2.8L6.6 19.6l1-6-4.3-4.2 6-.9L12 3Z"/></svg>
                </span>
                <span class="text-[10px]">Ulasan</span>
            </a>
            <a href="{{ route('contact') }}" data-mobile-nav-link data-nav-key="contact" class="flex flex-col items-center justify-center gap-0.5 py-1 rounded-xl transition {{ $isContact ? 'text-[#1A3524] font-bold' : 'text-[#5B6B60] font-medium' }}">
                <span data-nav-icon class="w-8 h-6 rounded-full flex items-center justify-center transition-colors duration-200 {{ $isContact ? 'bg-[#1A3524] text-[#DFC89F]' : '' }}">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </span>
                <span class="text-[10px]">Kontak</span>
            </a>
        </div>
    </nav>

    {{-- Floating AI Chat Widget (Hidden on Dedicated /asisten-ai Page) --}}
    @unless(request()->routeIs('ai.page'))
        @include('partials.ai-chat-widget')
    @endunless

    {{-- Global Lightweight Video Player Modal --}}
    <div id="globalVideoModal" class="hidden fixed inset-0 z-[70] bg-[#0B1710]/85 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="globalVideoTitle">
        <div class="w-full max-w-4xl max-h-[92dvh] flex flex-col bg-[#F7F5EE] rounded-2xl sm:rounded-3xl shadow-2xl overflow-hidden border border-[#E0D8C8]">
            <div class="flex items-start justify-between gap-3 px-4 sm:px-7 py-3.5 sm:py-4 border-b border-[#E0D8C8] shrink-0">
                <div class="min-w-0">
                    <span id="globalVideoBadge" class="inline-block text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-[#9A7120] mb-0.5">Tutorial Pemakaian</span>
                    <h3 id="globalVideoTitle" class="font-display text-base sm:text-xl text-[#1A3524] leading-snug">Video Panduan</h3>
                </div>
                <button type="button" data-video-close aria-label="Tutup video" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#ECE5D8] hover:bg-[#1A3524] hover:text-white text-[#1A3524] flex items-center justify-center transition shrink-0">
                    <svg class="w-4.5 h-4.5 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-3.5 sm:p-6 space-y-3 sm:space-y-4 overflow-y-auto">
                <div id="globalVideoContainer" class="aspect-video w-full rounded-xl overflow-hidden bg-[#13281B]"></div>
                <p id="globalVideoDesc" class="text-xs sm:text-sm text-[#5B6B60] leading-relaxed"></p>
            </div>
        </div>
    </div>

    <div id="sitePageScripts">
        @stack('scripts')
    </div>
</body>
</html>


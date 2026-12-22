<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') — {{ $siteSettings['company_name'] }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-[#F4F1E8] text-[#1A2E21] antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Mobile Topbar --}}
        <div class="lg:hidden sticky top-0 z-30 bg-[#1A3524] text-[#F7F5EE] px-4 py-3.5 flex items-center justify-between shadow-sm">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                <img src="{{ asset('images/brand/logo-pt.svg') }}" alt="Logo {{ $siteSettings['company_name'] }}" width="36" height="36" class="w-8 h-8 rounded-full ring-1 ring-[#DFC89F]/40 shrink-0">
                <span class="font-display text-base truncate">Admin {{ $siteSettings['company_name'] }}</span>
            </a>
            <button type="button" id="adminSidebarToggle" aria-expanded="false" aria-controls="adminSidebar" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-bold shrink-0 cursor-pointer transition">Menu ☰</button>
        </div>

        {{-- Mobile Sidebar Backdrop --}}
        <div id="adminSidebarBackdrop" class="hidden fixed inset-0 z-40 bg-black/50 backdrop-blur-xs lg:hidden" aria-hidden="true"></div>

        {{-- Sidebar (Sticky Fixed Height on Desktop, Slide-Over Drawer on Mobile) --}}
        <aside id="adminSidebar" class="hidden fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] h-dvh overflow-y-auto lg:sticky lg:top-0 lg:z-30 lg:flex lg:w-68 lg:h-screen lg:shrink-0 flex-col bg-[#1A3524] text-[#F7F5EE] p-5 justify-between shadow-2xl lg:shadow-none">
            <div class="space-y-7">
                <div class="flex items-center justify-between gap-2 px-2 pt-1">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                        <img src="{{ asset('images/brand/logo-pt.svg') }}" alt="Logo {{ $siteSettings['company_name'] }}" width="42" height="42" class="w-10 h-10 rounded-full ring-1 ring-[#DFC89F]/45 shadow-sm shrink-0">
                        <div class="leading-tight min-w-0">
                            <div class="font-display text-lg text-white truncate">{{ $siteSettings['company_name'] }}</div>
                            <div class="text-[10px] uppercase tracking-[0.16em] text-[#DFC89F]">Admin Katalog</div>
                        </div>
                    </a>
                    <button type="button" id="adminSidebarClose" aria-label="Tutup menu" class="lg:hidden w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-sm font-bold flex items-center justify-center shrink-0 cursor-pointer">✕</button>
                </div>

                <nav class="space-y-1.5 text-sm font-semibold">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#DFC89F] text-[#13281B]' : 'text-[#F7F5EE]/80 hover:bg-white/10 hover:text-white' }}">
                        <span>📊 Ringkasan</span>
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.products.*') ? 'bg-[#DFC89F] text-[#13281B]' : 'text-[#F7F5EE]/80 hover:bg-white/10 hover:text-white' }}">
                        <span>📦 Katalog Produk</span>
                    </a>
                    <a href="{{ route('admin.videos.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.videos.*') ? 'bg-[#DFC89F] text-[#13281B]' : 'text-[#F7F5EE]/80 hover:bg-white/10 hover:text-white' }}">
                        <span>🎬 Video Tutorial</span>
                    </a>
                    <a href="{{ route('admin.inquiries.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.inquiries.*') ? 'bg-[#DFC89F] text-[#13281B]' : 'text-[#F7F5EE]/80 hover:bg-white/10 hover:text-white' }}">
                        <span>🛒 Pesanan Masuk</span>
                        @if(($adminNewInquiryCount ?? 0) > 0)
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ request()->routeIs('admin.inquiries.*') ? 'bg-[#1A3524] text-[#DFC89F]' : 'bg-[#DFC89F] text-[#13281B]' }}">
                                {{ $adminNewInquiryCount }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('admin.reviews.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reviews.*') ? 'bg-[#DFC89F] text-[#13281B]' : 'text-[#F7F5EE]/80 hover:bg-white/10 hover:text-white' }}">
                        <span>⭐ Ulasan & Rating</span>
                        @if(($adminPendingReviewCount ?? 0) > 0)
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ request()->routeIs('admin.reviews.*') ? 'bg-[#1A3524] text-[#DFC89F]' : 'bg-amber-400 text-[#13281B]' }}">
                                {{ $adminPendingReviewCount }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('admin.settings.edit') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-[#DFC89F] text-[#13281B]' : 'text-[#F7F5EE]/80 hover:bg-white/10 hover:text-white' }}">
                        <span>🏢 Profil Perusahaan</span>
                    </a>
                </nav>
            </div>

            <div class="pt-6 border-t border-white/15 space-y-2.5 mt-8">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-white/8 hover:bg-white/15 text-xs font-semibold text-[#DFC89F] transition">
                    <span>Lihat Website Publik</span>
                    <span>↗</span>
                </a>
                <div class="px-3.5 py-2 text-xs text-[#F7F5EE]/65 truncate">
                    Masuk sebagai <strong class="text-white">{{ auth()->user()?->name }}</strong>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-3.5 py-2 rounded-xl text-xs font-semibold text-red-200 hover:bg-red-500/20 transition cursor-pointer">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Workspace --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="bg-white/85 backdrop-blur border-b border-[#E0D8C8] px-5 sm:px-8 py-4 flex flex-wrap items-center justify-between gap-4 lg:sticky lg:top-0 z-20">
                <div>
                    <h1 class="font-display text-2xl sm:text-3xl text-[#1A3524]">@yield('page_title', 'Dashboard')</h1>
                    @hasSection('page_subtitle')
                        <p class="text-xs sm:text-sm text-[#5B6B60] mt-0.5">@yield('page_subtitle')</p>
                    @endif
                </div>
                <div class="flex items-center gap-2.5">
                    @yield('page_actions')
                </div>
            </header>

            <main class="p-5 sm:p-8 flex-1 space-y-6">
                @if(session('success'))
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-semibold">
                        ✓ {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm font-semibold">
                        ! {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-sm space-y-1">
                        <div class="font-bold">Periksa kembali isian berikut:</div>
                        @foreach($errors->all() as $err)
                            <div>• {{ $err }}</div>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (() => {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            const toggleBtn = document.getElementById('adminSidebarToggle');
            const closeBtn = document.getElementById('adminSidebarClose');
            if (!sidebar || !toggleBtn) return;

            const setOpen = (open) => {
                sidebar.classList.toggle('hidden', !open);
                sidebar.classList.toggle('flex', open);
                backdrop?.classList.toggle('hidden', !open);
                toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                document.body.classList.toggle('overflow-hidden', open);
            };

            toggleBtn.addEventListener('click', () => {
                const isClosed = sidebar.classList.contains('hidden');
                setOpen(isClosed);
            });
            closeBtn?.addEventListener('click', () => setOpen(false));
            backdrop?.addEventListener('click', () => setOpen(false));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !sidebar.classList.contains('hidden') && window.innerWidth < 1024) {
                    setOpen(false);
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>


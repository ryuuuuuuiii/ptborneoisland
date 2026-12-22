<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Asisten AI — {{ $siteSettings['company_name'] ?? 'PT Borneo Island' }}</title>
    <meta name="description" content="Tanya langsung ke Asisten AI resmi {{ $siteSettings['company_name'] ?? 'PT Borneo Island' }} seputar produk, dosis, dan harga kemasan.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=2">
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F7F5EE] text-[#1A2E21] antialiased selection:bg-[#1A3524] selection:text-[#F7F5EE] overflow-hidden">
    <div
        id="aiChatPage"
        data-endpoint="{{ route('ai.chat') }}"
        data-company-name="{{ $siteSettings['company_name'] ?? 'PT Borneo Island' }}"
        class="h-dvh w-full flex flex-col bg-[#F7F5EE]"
    >
        {{-- Full-Width Clean Chat Topbar with Back Button --}}
        <header class="bg-[#1A3524] text-[#F7F5EE] px-3 sm:px-6 py-3 sm:py-3.5 shrink-0 shadow-sm">
            <div class="max-w-3xl mx-auto flex items-center justify-between gap-2.5 sm:gap-4">
                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                    <a
                        href="{{ route('home') }}"
                        id="aiChatBackBtn"
                        aria-label="Kembali ke halaman sebelumnya"
                        class="inline-flex items-center justify-center sm:gap-1.5 w-9 h-9 sm:w-auto sm:h-auto sm:px-3 sm:py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-[#F7F5EE] text-xs font-semibold shrink-0 transition"
                    >
                        <svg class="w-4.5 h-4.5 sm:w-4 sm:h-4 text-[#DFC89F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/>
                        </svg>
                        <span class="hidden sm:inline">Kembali</span>
                    </a>

                    <div class="flex items-center gap-2 sm:gap-2.5 min-w-0">
                        <div class="relative w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#DFC89F]/20 border border-[#DFC89F]/40 text-[#DFC89F] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3l1.9 4.6L18.5 9.5l-4.6 1.9L12 16l-1.9-4.6L5.5 9.5l4.6-1.9L12 3z"/>
                                <path d="M19 15l.9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15z"/>
                            </svg>
                            <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-[#DFC89F] border-2 border-[#1A3524]"></span>
                        </div>
                        <div class="min-w-0">
                            <h1 class="font-display text-[13.5px] sm:text-base font-semibold text-white leading-tight truncate">
                                Asisten AI {{ $siteSettings['company_name'] ?? 'PT Borneo Island' }}
                            </h1>
                            <p class="text-[10.5px] sm:text-xs text-[#DFC89F]/90 truncate">
                                Siap membantu produk, dosis &amp; harga
                            </p>
                        </div>
                    </div>
                </div>

                @php $activeLang = app()->getLocale() === 'en' ? 'en' : 'id'; @endphp
                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                    <div class="lang-toggle-pill lang-toggle-pill-dark shrink-0" role="group" aria-label="Pilih bahasa" data-no-i18n>
                        <button type="button" data-lang-switch="id" aria-pressed="{{ $activeLang === 'id' ? 'true' : 'false' }}" class="lang-toggle-btn !px-2 !py-0.5 text-[10px] {{ $activeLang === 'id' ? 'is-active' : '' }}">ID</button>
                        <button type="button" data-lang-switch="en" aria-pressed="{{ $activeLang === 'en' ? 'true' : 'false' }}" class="lang-toggle-btn !px-2 !py-0.5 text-[10px] {{ $activeLang === 'en' ? 'is-active' : '' }}">EN</button>
                    </div>
                    <button
                        id="aiPageResetBtn"
                        type="button"
                        title="Mulai percakapan baru"
                        aria-label="Reset percakapan"
                        class="w-9 h-9 rounded-full text-[#F7F5EE]/80 hover:text-[#DFC89F] hover:bg-white/10 flex items-center justify-center shrink-0 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 0 0 4.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 0 1-15.357-2m15.357 2H15"/>
                        </svg>
                    </button>
                </div>
            </div>
        </header>

        {{-- Pure Full-Height Scrollable Messages Area --}}
        <main class="flex-1 overflow-y-auto ai-chat-scroll">
            <div
                id="aiPageMessages"
                class="max-w-3xl mx-auto px-3.5 sm:px-6 py-4 sm:py-6 space-y-4 text-sm"
                aria-live="polite"
            ></div>
        </main>

        {{-- Compact Quick Prompt Chips (hidden once user starts chatting) --}}
        <div id="aiPageSuggestions" class="shrink-0 px-3.5 sm:px-6 pb-2.5">
            <div class="max-w-3xl mx-auto flex overflow-x-auto no-scrollbar sm:flex-wrap gap-1.5">
                <button type="button" data-ai-prompt="Produk apa saja yang tersedia dan berapa harganya?" class="shrink-0 text-[11px] sm:text-xs font-medium px-3 py-1.5 rounded-full bg-white border border-[#E0D8C8] text-[#1A3524] hover:bg-[#ECE5D8] transition cursor-pointer">
                    3 Produk &amp; harga
                </button>
                <button type="button" data-ai-prompt="Bonggol jagung kering dari PT Borneo Island bisa diolah menjadi apa saja?" class="shrink-0 text-[11px] sm:text-xs font-medium px-3 py-1.5 rounded-full bg-white border border-[#E0D8C8] text-[#1A3524] hover:bg-[#ECE5D8] transition cursor-pointer">
                    Potensi bonggol jagung
                </button>
                <button type="button" data-ai-prompt="Apa kegunaan dan pilihan kemasan bubuk daun pisang kering?" class="shrink-0 text-[11px] sm:text-xs font-medium px-3 py-1.5 rounded-full bg-white border border-[#E0D8C8] text-[#1A3524] hover:bg-[#ECE5D8] transition cursor-pointer">
                    Daun pisang kering
                </button>
                <button type="button" data-ai-prompt="Bagaimana cara menghitung dosis bubuk cangkang kerang untuk lahan saya?" class="shrink-0 text-[11px] sm:text-xs font-medium px-3 py-1.5 rounded-full bg-white border border-[#E0D8C8] text-[#1A3524] hover:bg-[#ECE5D8] transition cursor-pointer">
                    Dosis cangkang kerang
                </button>
            </div>
        </div>

        {{-- Clean Bottom Composer --}}
        <form id="aiPageForm" class="bg-white border-t border-[#E0D8C8] px-3.5 sm:px-6 py-3 shrink-0 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
            <div class="max-w-3xl mx-auto flex items-end gap-2">
                <textarea
                    id="aiPageInput"
                    rows="1"
                    maxlength="1000"
                    placeholder="Tulis pertanyaan Anda di sini..."
                    aria-label="Ketik pesan untuk Asisten AI"
                    class="flex-1 resize-none overflow-hidden no-scrollbar max-h-28 px-4 py-2.5 text-sm rounded-2xl bg-[#F7F5EE] border border-[#E0D8C8] text-[#1A2E21] placeholder-[#5B6B60] focus:outline-none focus:border-[#1A3524] focus:bg-white transition leading-snug"
                ></textarea>
                <button
                    id="aiPageSendBtn"
                    type="submit"
                    aria-label="Kirim pesan"
                    class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-[#1A3524] hover:bg-[#13281B] disabled:opacity-45 disabled:cursor-not-allowed text-[#DFC89F] flex items-center justify-center shrink-0 transition cursor-pointer"
                >
                    <svg class="w-4 h-4 translate-x-[1px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('aiChatBackBtn')?.addEventListener('click', (e) => {
            if (window.history.length > 1 && document.referrer && new URL(document.referrer).origin === window.location.origin) {
                e.preventDefault();
                window.history.back();
            }
        });
    </script>
</body>
</html>

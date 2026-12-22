{{-- Floating AI Chat Button (Links Directly to Full-Screen /asisten-ai Page) --}}
<div
    id="aiChatWidget"
    class="fixed bottom-[4.9rem] right-4 lg:bottom-6 lg:right-6 z-50 flex flex-col items-center"
>
    <a
        href="{{ route('ai.page') }}"
        aria-label="Buka Chat AI"
        class="ai-fab-float group relative inline-flex items-center justify-center sm:gap-2.5 w-13 h-13 sm:w-auto sm:h-12 sm:pl-2.5 sm:pr-4 rounded-full bg-gradient-to-br from-[#244A33] via-[#1A3524] to-[#102318] text-[#F7F5EE] border border-[#DFC89F]/45 shadow-[0_14px_30px_-6px_rgba(16,35,24,0.52)] hover:border-[#DFC89F]/80 hover:shadow-[0_18px_36px_-6px_rgba(16,35,24,0.62)] active:scale-95 transition-all duration-300"
    >
        {{-- Subtle Inner Gloss --}}
        <span class="pointer-events-none absolute inset-[1px] rounded-full bg-gradient-to-b from-white/15 via-transparent to-transparent" aria-hidden="true"></span>

        {{-- Live Online Dot tucked neatly on top-right corner --}}
        <span class="absolute -top-0.5 -right-0.5 flex h-3 w-3" aria-hidden="true">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#DFC89F] opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-[#DFC89F] ring-2 ring-[#1A3524]"></span>
        </span>

        {{-- Crisp Chat + AI Sparkle Icon --}}
        <span class="relative flex items-center justify-center w-8 h-8 rounded-full sm:bg-[#DFC89F]/15 sm:border sm:border-[#DFC89F]/30 text-[#DFC89F] transition-transform duration-300 group-hover:scale-110">
            <svg class="w-6 h-6 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                {{-- Smooth Speech Bubble --}}
                <path
                    d="M12 3.25C7.17 3.25 3.25 6.86 3.25 11.32c0 1.62.52 3.13 1.41 4.4l-.93 3.7a.75.75 0 0 0 .93.9l3.82-1.08c1.09.42 2.28.65 3.52.65 4.83 0 8.75-3.61 8.75-8.07S16.83 3.25 12 3.25Z"
                    fill="currentColor"
                    fill-opacity="0.16"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linejoin="round"
                />
                {{-- Center 4-Point AI Sparkle --}}
                <path
                    d="M12 7.25l.98 2.52 2.52.98-2.52.98L12 14.25l-.98-2.52-2.52-.98 2.52-.98L12 7.25Z"
                    fill="currentColor"
                />
                {{-- Accent Micro Star --}}
                <circle cx="16.1" cy="7.9" r="0.95" fill="currentColor" opacity="0.9" />
            </svg>
        </span>

        {{-- Desktop Label --}}
        <span class="hidden sm:flex flex-col leading-none pr-0.5">
            <span class="text-xs font-bold tracking-wide text-[#F7F5EE]">Chat AI</span>
            <span class="text-[9.5px] font-medium text-[#DFC89F]/85 mt-0.5">Tanya Produk</span>
        </span>
    </a>

    {{-- Soft Levitating Ground Shadow --}}
    <span class="ai-fab-shadow pointer-events-none mt-1.5 h-1.5 w-9 sm:w-20 rounded-full bg-[#13281B]/30 blur-[3px]" aria-hidden="true"></span>
</div>

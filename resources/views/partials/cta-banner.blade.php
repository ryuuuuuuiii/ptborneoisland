@php
    $ctaOrderProduct = ($navProducts ?? collect())->firstWhere('status', 'active') ?? ($navProducts ?? collect())->first();
    $ctaOrderUrl = $ctaOrderProduct ? route('product.show', $ctaOrderProduct->slug) . '#pesan-produk' : route('catalog');
@endphp
<section class="py-8 sm:py-12 lg:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">
        <div class="reveal-scale bg-[#DFC89F] rounded-2xl sm:rounded-[2rem] px-5 sm:px-12 py-6 sm:py-14 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 sm:gap-8 shadow-sm">
            <div class="max-w-xl space-y-1.5 sm:space-y-2">
                <span class="inline-block text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.16em] text-[#1A3524]/75">Pemesanan Langsung</span>
                <h2 class="font-display text-[1.45rem] sm:text-4xl lg:text-[2.6rem] leading-[1.15] text-[#1A3524]">
                    {{ $heading ?? 'Kebutuhan bahan baku alami Anda siap dipesan langsung.' }}
                </h2>
                <p class="text-xs sm:text-base text-[#1A3524]/80 pt-0.5 line-clamp-2 sm:line-clamp-none">
                    Tersedia 1 kg hingga Jumbo Bag — bubuk cangkang kerang, bonggol jagung kering, dan bubuk daun pisang kering siap kirim ke seluruh Indonesia.
                </p>
            </div>
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3 w-full sm:w-auto shrink-0">
                <a href="{{ $ctaOrderUrl }}" class="btn-primary text-xs sm:text-sm !px-4 sm:!px-7 !py-2.5 sm:!py-3.5">
                    <span>Pesan Sekarang</span>
                    <span>→</span>
                </a>
                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $siteSettings['whatsapp_number']) }}?text={{ rawurlencode('Halo PT Borneo Island, saya ingin memesan produk dan menanyakan ketersediaan stok.') }}" target="_blank" rel="noopener" class="btn-outline text-xs sm:text-sm !px-3.5 sm:!px-6 !py-2.5 sm:!py-3.5">
                    <span class="sm:hidden">Chat WhatsApp</span>
                    <span class="hidden sm:inline">Hubungi via WhatsApp</span>
                </a>
            </div>
        </div>
    </div>
</section>


@extends('layouts.app')

@section('title', 'Ulasan & Rating Pelanggan — ' . $siteSettings['company_name'])

@section('content')
    {{-- Hero Ulasan & Rating with 3-Product Natural Atmospheric Backdrop --}}
    <section class="relative pt-24 pb-8 sm:pt-36 sm:pb-18 bg-[#1A3524] text-[#F7F5EE] overflow-hidden">
        <div class="absolute inset-0 pointer-events-none">
            <div class="grid grid-cols-3 h-full w-full opacity-25">
                <img src="{{ \App\Models\Product::resolveAssetUrl('images/site/hero-shells-bg.jpg') }}" alt="" decoding="async" class="w-full h-full object-cover">
                <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/bonggol-jagung-utama.jpg') }}" alt="" decoding="async" class="w-full h-full object-cover">
                <img src="{{ \App\Models\Product::resolveAssetUrl('images/products/daun-pisang-bubuk.jpg') }}" alt="" decoding="async" class="w-full h-full object-cover">
            </div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#13281B]/95 via-[#1A3524]/88 to-[#13281B]/82"></div>
        </div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-5 sm:h-7 hero-fade-to-cream z-10" aria-hidden="true"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-8">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 sm:gap-8">
                <div class="max-w-2xl space-y-1.5 sm:space-y-3 reveal-left">
                    <span class="inline-block text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#DFC89F]">Ulasan &amp; Rating</span>
                    <h1 class="font-display text-2xl sm:text-5xl lg:text-6xl text-white leading-[1.1] sm:leading-[1.08]">
                        Kata pelanggan tentang kami.
                    </h1>
                    <p class="hidden sm:block text-sm sm:text-base text-[#F7F5EE]/80 leading-relaxed">
                        Pengalaman nyata petani, kelompok tani, peternak, toko pertanian, dan mitra usaha yang menggunakan produk bahan baku alami {{ $siteSettings['company_name'] }}.
                    </p>
                </div>

                <div class="reveal-right w-full sm:w-auto bg-[#DFC89F] text-[#1A3524] rounded-2xl sm:rounded-[2rem] px-4 py-3.5 sm:px-8 sm:py-6 flex items-center justify-between sm:justify-start gap-4 sm:gap-6 shadow-xl shrink-0">
                    <div class="flex items-center gap-3.5 sm:gap-6">
                        <div class="font-display text-4xl sm:text-6xl font-semibold leading-none">
                            {{ str_replace('.', ',', number_format($reviewStats['average'], 1)) }}
                        </div>
                        <div>
                            <div class="text-base sm:text-xl tracking-widest">★★★★★</div>
                            <div class="text-xs sm:text-sm font-bold mt-0.5 sm:mt-1">dari 5 · {{ $reviewStats['count'] }} ulasan</div>
                        </div>
                    </div>
                    <button type="button" data-open-review-modal class="sm:hidden px-3.5 py-2 rounded-full bg-[#1A3524] text-[#F7F5EE] text-xs font-bold shrink-0 cursor-pointer">
                        ✎ Tulis
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- Filter & Reviews Grid --}}
    <section class="py-8 sm:py-20 mood-atmosphere-home">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-5 sm:space-y-8">
            @if(session('review_success'))
                <div class="p-3.5 sm:p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-semibold">
                    ✓ {{ session('review_success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-3.5 sm:p-4 rounded-2xl bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm space-y-1">
                    @foreach($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            {{-- Single-Row Scrollable Sector Filter Pills on Mobile + Tulis Ulasan CTA --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
                <div class="flex overflow-x-auto no-scrollbar sm:flex-wrap gap-1.5 sm:gap-2 -mx-4 px-4 sm:mx-0 sm:px-0 pb-0.5" id="reviewFilters">
                    @foreach($sectors as $idx => $sec)
                        <button
                            type="button"
                            data-review-filter="{{ $sec }}"
                            class="shrink-0 px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-bold transition cursor-pointer {{ $idx === 0 ? 'bg-[#1A3524] text-[#F7F5EE]' : 'bg-[#ECE5D8] text-[#1A3524] hover:bg-[#DFC89F]' }}"
                        >
                            {{ $sec }}
                        </button>
                    @endforeach
                </div>
                <button type="button" id="openReviewModalBtn" data-open-review-modal class="hidden sm:inline-flex btn-outline text-xs sm:text-sm !py-2.5 !px-6 cursor-pointer shrink-0">
                    ✎ Tulis Ulasan
                </button>
            </div>

            {{-- Reviews Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-6" id="reviewGrid">
                @forelse($reviews as $idx => $rev)
                    <article data-review-card data-sector="{{ $rev->sector }}" class="reveal delay-{{ ($idx % 3) + 1 }} card-lift bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-6 flex flex-col justify-between gap-3.5 sm:gap-5">
                        <div class="space-y-2 sm:space-y-3">
                            <div class="flex items-center justify-between text-[11px] sm:text-xs">
                                <span class="text-[#C99D44] text-sm sm:text-base tracking-wider">{{ str_repeat('★', $rev->rating) }}</span>
                                <span class="text-[#5B6B60]">{{ $rev->created_at->translatedFormat('d M Y') }}</span>
                            </div>
                            <p class="text-xs sm:text-base text-[#1A2E21] leading-relaxed">“{{ $rev->comment }}”</p>
                            @if($rev->product)
                                <a href="{{ route('product.show', $rev->product->slug) }}" class="inline-block text-[11px] font-bold text-[#9A7120] hover:underline">
                                    Produk: {{ $rev->product->name }} →
                                </a>
                            @endif
                        </div>
                        <div class="pt-3 sm:pt-4 border-t border-[#ECE5D8] flex items-center gap-2.5 sm:gap-3">
                            <span class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-[#1A3524] text-[#DFC89F] font-bold text-xs sm:text-sm flex items-center justify-center shrink-0">
                                {{ mb_strtoupper(mb_substr($rev->customer_name, 0, 1)) }}
                            </span>
                            <div class="min-w-0">
                                <div class="text-xs sm:text-sm font-bold text-[#1A3524] truncate">{{ $rev->customer_name }}</div>
                                <div class="text-[11px] sm:text-xs text-[#5B6B60] truncate">{{ $rev->business_or_city }} · {{ $rev->sector }}</div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-8 sm:p-12 text-center space-y-2.5 sm:space-y-3">
                        <h3 class="font-display text-xl sm:text-2xl text-[#1A3524]">Belum ada ulasan</h3>
                        <p class="text-xs sm:text-sm text-[#5B6B60]">Jadilah pelanggan pertama yang membagikan pengalaman menggunakan produk kami.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @include('partials.cta-banner')

    {{-- Modal: Tulis Ulasan (Mobile-Scrollable) --}}
    <div id="reviewModal" class="hidden fixed inset-0 z-[70] bg-[#0B1710]/75 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4" role="dialog" aria-modal="true">
        <div class="w-full max-w-lg max-h-[90dvh] flex flex-col bg-[#F7F5EE] rounded-2xl sm:rounded-3xl border border-[#E0D8C8] shadow-2xl overflow-hidden">
            <div class="px-5 sm:px-6 py-3.5 sm:py-4 border-b border-[#E0D8C8] flex items-center justify-between shrink-0">
                <div>
                    <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-[#9A7120]">Bagikan Pengalaman Anda</span>
                    <h3 class="font-display text-xl sm:text-2xl text-[#1A3524]">Tulis Ulasan Pelanggan</h3>
                </div>
                <button type="button" id="closeReviewModalBtn" class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-[#ECE5D8] hover:bg-[#1A3524] hover:text-white flex items-center justify-center transition cursor-pointer">✕</button>
            </div>
            <form action="{{ route('reviews.store') }}" method="POST" class="p-4 sm:p-6 space-y-3.5 sm:space-y-4 overflow-y-auto">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#1A3524] mb-1">Nama Lengkap *</label>
                        <input type="text" name="customer_name" required placeholder="Contoh: Pak Hendra" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E0D8C8] text-sm focus:outline-none focus:border-[#1A3524]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#1A3524] mb-1">Usaha / Kota *</label>
                        <input type="text" name="business_or_city" required placeholder="Contoh: Kelompok Tani · Banjarbaru" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E0D8C8] text-sm focus:outline-none focus:border-[#1A3524]">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#1A3524] mb-1">Sektor Penggunaan *</label>
                        <select name="sector" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E0D8C8] text-sm focus:outline-none focus:border-[#1A3524]">
                            @foreach(['Pertanian', 'Perkebunan', 'Petshop & Cat Litter', 'Energi & Briket', 'Perikanan & Organik', 'Peternakan', 'Toko & Kelompok Tani', 'Produk Olahan'] as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#1A3524] mb-1">Rating *</label>
                        <select name="rating" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E0D8C8] text-sm focus:outline-none focus:border-[#1A3524]">
                            <option value="5">★★★★★ (5 / 5 — Sangat Puas)</option>
                            <option value="4">★★★★☆ (4 / 5 — Puas)</option>
                            <option value="3">★★★☆☆ (3 / 5 — Cukup)</option>
                            <option value="2">★★☆☆☆ (2 / 5 — Kurang)</option>
                            <option value="1">★☆☆☆☆ (1 / 5 — Tidak Puas)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Produk yang Digunakan</label>
                    <select name="product_id" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E0D8C8] text-sm focus:outline-none focus:border-[#1A3524]">
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Ulasan Anda *</label>
                    <textarea name="comment" rows="3" required minlength="10" placeholder="Ceritakan pengalaman Anda tentang kualitas produk, kemasan, atau pengiriman..." class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#E0D8C8] text-sm focus:outline-none focus:border-[#1A3524]"></textarea>
                </div>
                <p class="text-[11px] text-[#5B6B60] bg-[#ECE5D8]/60 rounded-xl px-3.5 py-2">
                    Ulasan akan ditinjau admin sebelum ditampilkan di halaman ulasan.
                </p>
                <div class="flex items-center justify-end gap-2.5 pt-1">
                    <button type="button" id="cancelReviewModalBtn" class="btn-outline !py-2 !px-4 text-xs cursor-pointer">Batal</button>
                    <button type="submit" class="btn-primary !py-2 !px-5 text-xs cursor-pointer">Kirim Ulasan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterBtns = document.querySelectorAll('[data-review-filter]');
    const cards = document.querySelectorAll('[data-review-card]');
    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.reviewFilter;
            filterBtns.forEach((b) => {
                b.className = b === btn
                    ? 'shrink-0 px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-bold transition cursor-pointer bg-[#1A3524] text-[#F7F5EE]'
                    : 'shrink-0 px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-full text-xs sm:text-sm font-bold transition cursor-pointer bg-[#ECE5D8] text-[#1A3524] hover:bg-[#DFC89F]';
            });
            cards.forEach((c) => {
                c.classList.toggle('hidden', target !== 'Semua' && c.dataset.sector !== target);
            });
        });
    });

    const modal = document.getElementById('reviewModal');
    const openBtns = document.querySelectorAll('[data-open-review-modal]');
    const closeBtns = [document.getElementById('closeReviewModalBtn'), document.getElementById('cancelReviewModalBtn')];
    openBtns.forEach((btn) => btn.addEventListener('click', () => { modal.classList.remove('hidden'); document.body.style.overflow = 'hidden'; }));
    closeBtns.forEach((b) => b?.addEventListener('click', () => { modal.classList.add('hidden'); document.body.style.overflow = ''; }));
    modal?.addEventListener('click', (e) => { if (e.target === modal) { modal.classList.add('hidden'); document.body.style.overflow = ''; } });
});
</script>
@endpush

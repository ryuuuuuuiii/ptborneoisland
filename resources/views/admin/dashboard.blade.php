@extends('layouts.admin')

@section('title', 'Ringkasan Dashboard')
@section('page_title', 'Ringkasan Katalog & Sales')
@section('page_subtitle', 'Kelola produk, foto, spesifikasi, video tutorial, profil perusahaan, dan permintaan penawaran.')

@section('page_actions')
    <a href="{{ route('admin.products.create') }}" class="btn-primary text-xs !py-2.5 !px-4">+ Tambah Produk</a>
@endsection

@section('content')
    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white rounded-3xl border border-[#E0D8C8] p-5 space-y-1">
            <div class="text-xs font-bold uppercase tracking-wider text-[#5B6B60]">Total Produk Katalog</div>
            <div class="font-display text-4xl text-[#1A3524]">{{ $stats['total_products'] }}</div>
            <div class="text-xs text-[#5B6B60]">{{ $stats['active_products'] }} tersedia · {{ $stats['coming_soon_products'] }} segera hadir</div>
        </div>

        <div class="bg-white rounded-3xl border border-[#E0D8C8] p-5 space-y-1">
            <div class="text-xs font-bold uppercase tracking-wider text-[#5B6B60]">Total Varian Kemasan</div>
            <div class="font-display text-4xl text-[#1A3524]">{{ $stats['total_variants'] }}</div>
            <div class="text-xs text-[#5B6B60]">Ukuran 1 kg hingga Jumbo Bag</div>
        </div>

        <div class="bg-[#1A3524] text-[#F7F5EE] rounded-3xl p-5 space-y-1">
            <div class="text-xs font-bold uppercase tracking-wider text-[#DFC89F]">Penawaran Baru Masuk</div>
            <div class="font-display text-4xl text-white">{{ $stats['new_inquiries'] }}</div>
            <div class="text-xs text-[#F7F5EE]/75">Dari total {{ $stats['total_inquiries'] }} permintaan tercatat</div>
        </div>

        <div class="bg-white rounded-3xl border border-[#E0D8C8] p-5 space-y-1">
            <div class="text-xs font-bold uppercase tracking-wider text-[#5B6B60]">Video & Ulasan</div>
            <div class="font-display text-4xl text-[#1A3524]">{{ $stats['total_videos'] }} <span class="text-lg text-[#5B6B60] font-sans">/ {{ $stats['approved_reviews'] }}</span></div>
            <div class="text-xs text-[#5B6B60]">{{ $stats['pending_reviews'] }} ulasan menunggu persetujuan</div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        {{-- Products Quick Editor List --}}
        <div class="xl:col-span-5 bg-white rounded-3xl border border-[#E0D8C8] p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-xl text-[#1A3524]">Daftar Produk Katalog</h2>
                    <p class="text-xs text-[#5B6B60]">Klik Edit untuk memperbarui nama, foto, varian, atau status.</p>
                </div>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-[#1A3524] underline">Semua →</a>
            </div>

            <div class="divide-y divide-[#ECE5D8]">
                @foreach($products as $prod)
                    <div class="py-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $prod->main_image_url }}" alt="" class="w-12 h-12 rounded-xl object-cover bg-[#ECE5D8] shrink-0">
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-[#1A3524] truncate">{{ $prod->name }}</div>
                                <div class="flex items-center gap-2 text-[11px] mt-0.5">
                                    <span class="px-2 py-0.5 rounded-full font-bold {{ $prod->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $prod->status_label }}
                                    </span>
                                    <span class="text-[#5B6B60]">{{ $prod->variants_count }} varian</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('admin.products.edit', $prod) }}" class="px-3.5 py-1.5 rounded-full bg-[#ECE5D8] hover:bg-[#1A3524] hover:text-white text-xs font-bold text-[#1A3524] transition shrink-0">
                            Edit
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Inquiries Inbox --}}
        <div class="xl:col-span-7 bg-white rounded-3xl border border-[#E0D8C8] p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-xl text-[#1A3524]">Penawaran & Permintaan Terbaru</h2>
                    <p class="text-xs text-[#5B6B60]">Permintaan harga dan sampel dari pengunjung website.</p>
                </div>
                <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-bold text-[#1A3524] underline">Kelola Semua →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="text-[11px] uppercase tracking-wider text-[#5B6B60] border-b border-[#ECE5D8]">
                        <tr>
                            <th class="pb-3 pr-3">Kode / Pembeli</th>
                            <th class="pb-3 pr-3">Produk & Jumlah</th>
                            <th class="pb-3 pr-3">Status</th>
                            <th class="pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ECE5D8]">
                        @forelse($recentInquiries as $inq)
                            <tr>
                                <td class="py-3 pr-3">
                                    <div class="font-bold text-[#1A3524]">{{ $inq->customer_name }}</div>
                                    <div class="text-[11px] text-[#5B6B60]">{{ $inq->inquiry_code }} · {{ $inq->company_name ?: $inq->destination_city }}</div>
                                </td>
                                <td class="py-3 pr-3">
                                    <div class="font-semibold text-[#1A3524]">{{ $inq->product_name }}</div>
                                    <div class="text-[11px] text-[#5B6B60]">{{ $inq->variant_label }} × {{ $inq->quantity }}</div>
                                </td>
                                <td class="py-3 pr-3">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $inq->unified_status_badge_class }}">
                                        {{ $inq->unified_status_label }}
                                    </span>
                                </td>
                                <td class="py-3 text-right whitespace-nowrap">
                                    @if($inq->whatsapp_reply_url)
                                        <a href="{{ $inq->whatsapp_reply_url }}" target="_blank" rel="noopener" class="inline-block px-3 py-1 rounded-full bg-emerald-600 text-white text-[11px] font-bold hover:bg-emerald-700">WA</a>
                                    @endif
                                    <a href="{{ route('admin.inquiries.index') }}" class="inline-block px-3 py-1 rounded-full bg-[#ECE5D8] text-[#1A3524] text-[11px] font-bold ml-1">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-6 text-center text-xs text-[#5B6B60]">Belum ada penawaran masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection


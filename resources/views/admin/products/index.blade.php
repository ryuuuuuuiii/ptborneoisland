@extends('layouts.admin')

@section('title', 'Manajemen Produk')
@section('page_title', 'Katalog Produk')
@section('page_subtitle', 'Tambah, perbarui foto, varian ukuran, spesifikasi, keunggulan, dan video tutorial tiap produk.')

@section('page_actions')
    <a href="{{ route('admin.products.create') }}" class="btn-primary text-xs !py-2.5 !px-5">+ Tambah Produk Baru</a>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @foreach($products as $product)
            <article class="bg-white rounded-3xl border border-[#E0D8C8] overflow-hidden flex flex-col justify-between shadow-sm">
                <div>
                    <div class="relative aspect-[16/10] bg-[#ECE5D8]/70 overflow-hidden">
                        <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" class="w-full h-full {{ str_ends_with($product->main_image ?? '', '.png') ? 'object-contain p-5' : 'object-cover' }}">
                        <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-[11px] font-bold {{ $product->status === 'active' ? 'bg-[#1A3524] text-[#DFC89F]' : ($product->status === 'coming_soon' ? 'bg-[#DFC89F] text-[#1A3524]' : 'bg-gray-200 text-gray-700') }}">
                            {{ $product->status_label }}
                        </span>
                        <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/90 text-[#1A3524]">
                            Urutan #{{ $product->sort_order }}
                        </span>
                    </div>

                    <div class="p-5 space-y-2.5">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#9A7120]">{{ $product->category }}</div>
                        <h2 class="font-display text-2xl text-[#1A3524] leading-snug">{{ $product->name }}</h2>
                        <p class="text-xs text-[#5B6B60] line-clamp-2">{{ $product->short_description }}</p>

                        <div class="flex flex-wrap gap-2 pt-2 text-[11px] font-semibold text-[#1A3524]">
                            <span class="px-2.5 py-1 rounded-full bg-[#F7F5EE] border border-[#E0D8C8]">{{ $product->variants_count }} Varian Ukuran</span>
                            <span class="px-2.5 py-1 rounded-full bg-[#FAF2E1] border border-[#DFC89F] text-[#7D5714]">MOQ: {{ $product->lowest_moq_label }}</span>
                            <span class="px-2.5 py-1 rounded-full bg-[#F7F5EE] border border-[#E0D8C8]">{{ $product->images_count }} Foto Galeri</span>
                            @if($product->has_video)
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800">Ada Video</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="px-5 py-4 bg-[#F7F5EE] border-t border-[#ECE5D8] flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn-primary !py-2 !px-4 text-xs">Edit Produk</a>
                        <a href="{{ route('product.show', $product->slug) }}" target="_blank" rel="noopener" class="px-3 py-2 rounded-full bg-white border border-[#E0D8C8] text-xs font-semibold text-[#1A3524] hover:border-[#1A3524]">Lihat ↗</a>
                    </div>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk {{ $product->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-2 rounded-full text-xs font-semibold text-red-700 hover:bg-red-100 transition cursor-pointer">Hapus</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
@endsection


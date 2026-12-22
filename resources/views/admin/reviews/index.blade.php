@extends('layouts.admin')

@section('title', 'Manajemen Ulasan & Rating')
@section('page_title', 'Ulasan & Rating Pelanggan')
@section('page_subtitle', 'Setujui ulasan pelanggan yang masuk, sematkan ulasan unggulan di Beranda, atau tambahkan testimoni terverifikasi.')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <div class="xl:col-span-4 bg-white rounded-3xl border border-[#E0D8C8] p-6 space-y-4">
            <h2 class="font-display text-2xl text-[#1A3524]">Tambah Ulasan Terverifikasi</h2>
            <form action="{{ route('admin.reviews.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Nama Pelanggan *</label>
                    <input type="text" name="customer_name" required class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Usaha & Kota *</label>
                    <input type="text" name="business_or_city" required placeholder="Kelompok Tani · Pontianak" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#1A3524] mb-1">Sektor *</label>
                        <select name="sector" class="w-full px-3 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-semibold">
                            @foreach(['Pertanian', 'Perkebunan', 'Petshop & Cat Litter', 'Energi & Briket', 'Perikanan & Organik', 'Peternakan', 'Toko & Kelompok Tani', 'Produk Olahan'] as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#1A3524] mb-1">Rating</label>
                        <select name="rating" class="w-full px-3 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-semibold">
                            <option value="5">★★★★★ (5)</option>
                            <option value="4">★★★★☆ (4)</option>
                            <option value="3">★★★☆☆ (3)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Produk</label>
                    <select name="product_id" class="w-full px-3 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-semibold">
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Isi Ulasan *</label>
                    <textarea name="comment" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm"></textarea>
                </div>
                <label class="inline-flex items-center gap-2 text-xs font-bold text-[#1A3524] cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" checked class="accent-[#1A3524]">
                    <span>Tampilkan di Beranda</span>
                </label>
                <button type="submit" class="btn-primary w-full text-sm cursor-pointer">Simpan Ulasan</button>
            </form>
        </div>

        <div class="xl:col-span-8 space-y-3.5">
            {{-- Filter Tabs --}}
            <div class="flex flex-wrap items-center gap-2 bg-white rounded-2xl border border-[#E0D8C8] p-3">
                <a href="{{ route('admin.reviews.index', ['status' => 'all']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ $status === 'all' ? 'bg-[#1A3524] text-[#F7F5EE]' : 'bg-[#F7F5EE] text-[#1A3524] hover:bg-[#ECE5D8]' }}">
                    Semua ({{ $counts['all'] }})
                </a>
                <a href="{{ route('admin.reviews.index', ['status' => 'pending']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ $status === 'pending' ? 'bg-[#1A3524] text-[#F7F5EE]' : 'bg-amber-50 text-amber-900 border border-amber-200 hover:bg-amber-100' }}">
                    Menunggu Persetujuan ({{ $counts['pending'] }})
                </a>
                <a href="{{ route('admin.reviews.index', ['status' => 'approved']) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ $status === 'approved' ? 'bg-[#1A3524] text-[#F7F5EE]' : 'bg-[#F7F5EE] text-[#1A3524] hover:bg-[#ECE5D8]' }}">
                    Dipublikasikan ({{ $counts['approved'] }})
                </a>
            </div>

            @forelse($reviews as $rev)
                <article class="bg-white rounded-3xl border {{ $rev->is_approved ? 'border-[#E0D8C8]' : 'border-amber-300 ring-1 ring-amber-200/70' }} p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="space-y-2 flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="text-[#C99D44] font-bold">{{ str_repeat('★', $rev->rating) }}</span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold {{ $rev->is_approved ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $rev->is_approved ? 'Dipublikasikan' : 'Menunggu Persetujuan' }}
                            </span>
                            @if($rev->is_featured)
                                <span class="px-2.5 py-0.5 rounded-full bg-[#DFC89F]/60 text-[#1A3524] font-bold">Unggulan Beranda</span>
                            @endif
                            <span class="text-[#5B6B60]">· {{ $rev->sector }}</span>
                            @if($rev->product)
                                <span class="text-[#9A7120] font-semibold">· {{ $rev->product->name }}</span>
                            @endif
                        </div>
                        <p class="text-sm text-[#1A2E21] leading-relaxed">“{{ $rev->comment }}”</p>
                        <div class="text-xs text-[#5B6B60]">
                            <strong class="text-[#1A3524]">{{ $rev->customer_name }}</strong> — {{ $rev->business_or_city }}
                        </div>
                    </div>

                    <div class="flex flex-wrap sm:flex-col gap-2 shrink-0">
                        <form action="{{ route('admin.reviews.toggle-approve', $rev) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3.5 py-1.5 rounded-full text-xs font-bold {{ $rev->is_approved ? 'bg-[#ECE5D8] text-[#1A3524]' : 'bg-[#1A3524] text-white' }} cursor-pointer">
                                {{ $rev->is_approved ? 'Sembunyikan' : 'Setujui & Tampilkan' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.reviews.toggle-feature', $rev) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3.5 py-1.5 rounded-full bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-bold text-[#1A3524] cursor-pointer">
                                {{ $rev->is_featured ? 'Lepas Unggulan' : 'Jadikan Unggulan' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.reviews.destroy', $rev) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3.5 py-1.5 rounded-full text-xs font-semibold text-red-700 hover:bg-red-50 cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="bg-white rounded-3xl border border-[#E0D8C8] p-10 text-center text-sm text-[#5B6B60]">
                    Tidak ada ulasan pada filter ini.
                </div>
            @endforelse
        </div>
    </div>
@endsection


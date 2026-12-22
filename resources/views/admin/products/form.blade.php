@extends('layouts.admin')

@php $isEdit = $product->exists; @endphp

@section('title', $isEdit ? 'Edit ' . $product->name : 'Tambah Produk Baru')
@section('page_title', $isEdit ? 'Edit Produk: ' . $product->name : 'Tambah Produk Baru')
@section('page_subtitle', 'Lengkapi informasi produk, foto, varian ukuran kemasan, spesifikasi teknis, cara pakai, dan video tutorial.')

@section('page_actions')
    <a href="{{ route('admin.products.index') }}" class="btn-outline !py-2 !px-4 text-xs">← Kembali</a>
    @if($isEdit)
        <a href="{{ route('product.show', $product->slug) }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-full bg-[#ECE5D8] text-xs font-bold text-[#1A3524]">Lihat di Website ↗</a>
    @endif
@endsection

@section('content')
    <form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-7 max-w-6xl">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        {{-- 1. BASIC INFO & STATUS --}}
        <section class="bg-white rounded-3xl border border-[#E0D8C8] p-6 sm:p-8 space-y-5">
            <div class="border-b border-[#ECE5D8] pb-3">
                <h2 class="font-display text-2xl text-[#1A3524]">1. Informasi Dasar & Status Katalog</h2>
                <p class="text-xs text-[#5B6B60]">Atur nama produk, kategori, status tampil (Tersedia / Segera Hadir / Draft), dan ringkasan produk.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-6">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1.5">Nama Produk *</label>
                    <input type="text" name="name" required value="{{ old('name', $product->name) }}" placeholder="Contoh: Bubuk Cangkang Kerang Alami" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm font-semibold">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1.5">Slug URL (otomatis jika kosong)</label>
                    <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="bubuk-cangkang-kerang" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm font-mono">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1.5">Status Produk *</label>
                    <select name="status" required class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm font-bold text-[#1A3524]">
                        <option value="active" @selected(old('status', $product->status) === 'active')>Tersedia (Aktif Dijual)</option>
                        <option value="coming_soon" @selected(old('status', $product->status) === 'coming_soon')>Segera Hadir (Coming Soon)</option>
                        <option value="draft" @selected(old('status', $product->status) === 'draft')>Draft (Tersembunyi)</option>
                    </select>
                </div>

                <div class="md:col-span-4">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1.5">Kategori *</label>
                    <input type="text" name="category" required value="{{ old('category', $product->category ?: 'Bahan Baku Alami') }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div class="md:col-span-4">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1.5">Label Badge</label>
                    <input type="text" name="badge_text" value="{{ old('badge_text', $product->badge_text) }}" placeholder="Contoh: Produk Unggulan / Segera Hadir" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1.5">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 1) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div class="md:col-span-2 flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-[#1A3524] cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="rounded accent-[#1A3524]">
                        <span>Tampil di Beranda</span>
                    </label>
                </div>

                <div class="md:col-span-12">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1.5">Tagline Singkat</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $product->tagline) }}" placeholder="Contoh: 100% Cangkang Kerang Alami · Kaya Kalsium Karbonat · Grade A" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>

                <div class="md:col-span-12">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1.5">Deskripsi Singkat (Tampil di Kartu Katalog) *</label>
                    <textarea name="short_description" rows="2" required class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">{{ old('short_description', $product->short_description) }}</textarea>
                </div>

                <div class="md:col-span-12">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1.5">Deskripsi Lengkap Produk</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>
        </section>

        {{-- 2. PHOTOS & GALLERY --}}
        <section class="bg-white rounded-3xl border border-[#E0D8C8] p-6 sm:p-8 space-y-5">
            <div class="border-b border-[#ECE5D8] pb-3">
                <h2 class="font-display text-2xl text-[#1A3524]">2. Foto Utama & Galeri Produk</h2>
                <p class="text-xs text-[#5B6B60]">Unggah foto kemasan, tekstur produk, label, maupun dokumentasi di lapangan (PNG/JPG maks. 5 MB).</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                <div class="md:col-span-4 space-y-3">
                    <label class="block text-xs font-bold text-[#1A3524]">Foto Utama Produk</label>
                    <div class="aspect-[4/3] rounded-2xl bg-[#ECE5D8] border border-[#E0D8C8] overflow-hidden flex items-center justify-center">
                        <img src="{{ $product->main_image_url }}" alt="" class="w-full h-full object-contain p-3">
                    </div>
                    <input type="file" name="main_image_file" accept="image/*" class="block w-full text-xs text-[#5B6B60] file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-[#1A3524] file:text-white file:font-semibold hover:file:bg-[#13281B]">
                </div>

                <div class="md:col-span-8 space-y-4">
                    <label class="block text-xs font-bold text-[#1A3524]">Tambah Foto Galeri Baru (Bisa Pilih Lebih dari Satu)</label>
                    <input type="file" name="gallery_images[]" multiple accept="image/*" class="block w-full text-xs text-[#5B6B60] file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-[#ECE5D8] file:text-[#1A3524] file:font-semibold hover:file:bg-[#DFC89F]">

                    @if($isEdit && $product->images->isNotEmpty())
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-2">
                            @foreach($product->images as $img)
                                <div class="rounded-2xl border border-[#E0D8C8] bg-[#F7F5EE] p-2.5 space-y-2">
                                    <div class="aspect-square rounded-xl overflow-hidden bg-white">
                                        <img src="{{ $img->url }}" alt="" class="w-full h-full object-cover">
                                    </div>
                                    <input type="text" name="existing_captions[{{ $img->id }}]" value="{{ $img->caption }}" placeholder="Keterangan foto" class="w-full px-2.5 py-1.5 rounded-lg bg-white border border-[#E0D8C8] text-[11px]">
                                    <button type="button" onclick="deleteGalleryImg('{{ route('admin.products.images.destroy', [$product, $img]) }}')" class="w-full py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-bold cursor-pointer">
                                        Hapus Foto
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- 3. DYNAMIC SIZE, GRAIN VARIANTS & MOQ --}}
        <section class="bg-white rounded-3xl border border-[#E0D8C8] p-6 sm:p-8 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ECE5D8] pb-3">
                <div>
                    <h2 class="font-display text-2xl text-[#1A3524]">3. Varian Ukuran, Kemasan, Harga &amp; MOQ</h2>
                    <p class="text-xs text-[#5B6B60]">Atur kolom <strong class="text-[#1A3524]">MOQ (Min. Qty)</strong> per varian — form pemesanan &amp; penawaran otomatis mewajibkan batas minimum tersebut. Kosongkan Harga jika ingin menampilkan "Hubungi untuk Penawaran".</p>
                </div>
                <button type="button" id="addVariantBtn" class="btn-outline !py-2 !px-4 text-xs cursor-pointer">+ Tambah Varian</button>
            </div>

            <div id="variantsList" class="space-y-3">
                @php
                    $variantRows = old('variants', $product->variants->map->toArray()->toArray());
                    if (empty($variantRows)) {
                        $variantRows = [['name' => 'Karung 25 kg', 'size_label' => '25 kg', 'grain_type' => 'Halus 10–50 mikron', 'packaging_type' => 'Karung Woven', 'weight_kg' => 25, 'price' => '', 'price_unit' => 'karung', 'min_order_qty' => 1, 'stock_status' => 'available', 'sku' => '']];
                    }
                @endphp

                @foreach($variantRows as $vi => $v)
                    <div class="variant-row rounded-2xl bg-[#F7F5EE] border border-[#E0D8C8] p-4 grid grid-cols-2 md:grid-cols-12 gap-3 items-end">
                        <input type="hidden" name="variants[{{ $vi }}][id]" value="{{ $v['id'] ?? '' }}">
                        <div class="col-span-2 md:col-span-3">
                            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Nama Varian *</label>
                            <input type="text" name="variants[{{ $vi }}][name]" value="{{ $v['name'] ?? '' }}" placeholder="Karung 25 kg · Halus" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs font-semibold">
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Label Ukuran *</label>
                            <input type="text" name="variants[{{ $vi }}][size_label]" value="{{ $v['size_label'] ?? '' }}" placeholder="25 kg / Jumbo" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Tipe Butir</label>
                            <input type="text" name="variants[{{ $vi }}][grain_type]" value="{{ $v['grain_type'] ?? '' }}" placeholder="Halus 10–50 µm" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
                        </div>
                        <div class="col-span-2 md:col-span-2">
                            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Jenis Kemasan</label>
                            <input type="text" name="variants[{{ $vi }}][packaging_type]" value="{{ $v['packaging_type'] ?? '' }}" placeholder="Karung Woven" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
                        </div>
                        <div class="col-span-1 md:col-span-1">
                            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Berat (kg)</label>
                            <input type="number" step="0.1" min="0.1" data-moq-weight name="variants[{{ $vi }}][weight_kg]" value="{{ $v['weight_kg'] ?? 1 }}" class="w-full px-2.5 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Harga (Rp / kosong=RFQ)</label>
                            <input type="number" name="variants[{{ $vi }}][price]" value="{{ $v['price'] ?? '' }}" placeholder="85000" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Satuan</label>
                            <input type="text" name="variants[{{ $vi }}][price_unit]" value="{{ $v['price_unit'] ?? 'karung' }}" placeholder="karung / pak" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Status Stok</label>
                            <select name="variants[{{ $vi }}][stock_status]" class="w-full px-2.5 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
                                <option value="available" @selected(($v['stock_status'] ?? '') === 'available')>Siap Kirim</option>
                                <option value="preorder" @selected(($v['stock_status'] ?? '') === 'preorder')>Pre-Order</option>
                                <option value="custom" @selected(($v['stock_status'] ?? '') === 'custom')>Sesuai Pesanan</option>
                            </select>
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">SKU</label>
                            <input type="text" name="variants[{{ $vi }}][sku]" value="{{ $v['sku'] ?? '' }}" placeholder="BI-CK-25" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs font-mono">
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label class="block text-[11px] font-bold text-[#9A7120] mb-1">MOQ (Min. Qty) *</label>
                            <input type="number" min="1" max="100000" data-moq-qty name="variants[{{ $vi }}][min_order_qty]" value="{{ $v['min_order_qty'] ?? 1 }}" class="w-full px-3 py-2 rounded-xl bg-white border border-[#C99D44]/65 text-xs font-bold text-[#1A3524] focus:outline-none focus:border-[#1A3524]">
                            <div data-moq-preview class="text-[10px] font-semibold text-[#5B6B60] mt-1">
                                Total MOQ: {{ number_format((float) ($v['weight_kg'] ?? 1) * max(1, (int) ($v['min_order_qty'] ?? 1)), 0, ',', '.') }} kg
                            </div>
                        </div>
                        <div class="col-span-2 md:col-span-4 flex items-center justify-between gap-2 pt-1">
                            <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1A3524] cursor-pointer">
                                <input type="checkbox" name="variants[{{ $vi }}][is_default]" value="1" @checked(!empty($v['is_default'])) class="accent-[#1A3524]">
                                <span>Varian Utama</span>
                            </label>
                            <button type="button" onclick="this.closest('.variant-row').remove()" class="text-xs font-bold text-red-700 hover:underline cursor-pointer">Hapus baris</button>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 4. TECHNICAL SPECS & QUALITY PROOF --}}
        <section class="bg-white rounded-3xl border border-[#E0D8C8] p-6 sm:p-8 space-y-5">
            <div class="border-b border-[#ECE5D8] pb-3">
                <h2 class="font-display text-2xl text-[#1A3524]">4. Spesifikasi Teknis, Kandungan & Bukti Mutu</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Komposisi</label>
                    <input type="text" name="composition" value="{{ old('composition', $product->composition) }}" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Pilihan Ukuran Butir</label>
                    <input type="text" name="grain_options" value="{{ old('grain_options', $product->grain_options) }}" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Warna</label>
                    <input type="text" name="color" value="{{ old('color', $product->color) }}" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Kadar Air</label>
                    <input type="text" name="moisture_content" value="{{ old('moisture_content', $product->moisture_content) }}" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Grade / Mutu</label>
                    <input type="text" name="grade" value="{{ old('grade', $product->grade) }}" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Asal</label>
                    <input type="text" name="origin" value="{{ old('origin', $product->origin) }}" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Ringkasan Minimal Order (MOQ)</label>
                    <input type="text" name="min_order" value="{{ old('min_order', $product->min_order) }}" placeholder="Contoh: Mulai 5 pak (1 kg) · 2 karung (25 kg)" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Masa Simpan</label>
                    <input type="text" name="shelf_life" value="{{ old('shelf_life', $product->shelf_life) }}" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Dosis Standar (kg / ha)</label>
                    <input type="number" name="dosage_kg_per_ha" value="{{ old('dosage_kg_per_ha', $product->dosage_kg_per_ha ?? 1500) }}" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-[#1A3524] mb-1">Info Hasil Uji Laboratorium</label>
                        <textarea name="lab_test_info" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">{{ old('lab_test_info', $product->lab_test_info) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#1A3524] mb-1">Info Sertifikasi & Kontrol Mutu</label>
                        <textarea name="certification_info" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">{{ old('certification_info', $product->certification_info) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Dynamic Advantages --}}
            <div class="pt-4 border-t border-[#ECE5D8] space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-sm text-[#1A3524]">Poin Keunggulan Produk</h3>
                    <button type="button" onclick="addSimpleRow('advList', 'adv_titles[]', 'adv_descriptions[]', 'Judul keunggulan', 'Penjelasan singkat')" class="text-xs font-bold text-[#1A3524] underline cursor-pointer">+ Tambah Keunggulan</button>
                </div>
                <div id="advList" class="space-y-2.5">
                    @foreach($product->advantages ?? [['title' => '', 'description' => '']] as $adv)
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-2 items-center">
                            <input type="text" name="adv_titles[]" value="{{ $adv['title'] ?? '' }}" placeholder="Judul keunggulan" class="md:col-span-4 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-semibold">
                            <input type="text" name="adv_descriptions[]" value="{{ $adv['description'] ?? '' }}" placeholder="Penjelasan singkat" class="md:col-span-7 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
                            <button type="button" onclick="this.parentElement.remove()" class="md:col-span-1 text-xs font-bold text-red-700 cursor-pointer">✕</button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Dynamic Applications --}}
            <div class="pt-4 border-t border-[#ECE5D8] space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-sm text-[#1A3524]">Sektor Penggunaan</h3>
                    <button type="button" onclick="addAppRow()" class="text-xs font-bold text-[#1A3524] underline cursor-pointer">+ Tambah Sektor</button>
                </div>
                <div id="appList" class="space-y-2.5">
                    @foreach($product->applications ?? [['sector' => '', 'description' => '', 'note' => '']] as $app)
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-2 items-center">
                            <input type="text" name="app_sectors[]" value="{{ $app['sector'] ?? '' }}" placeholder="Nama sektor (Pertanian, dll)" class="md:col-span-3 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-semibold">
                            <input type="text" name="app_descriptions[]" value="{{ $app['description'] ?? '' }}" placeholder="Manfaat untuk sektor ini" class="md:col-span-5 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
                            <input type="text" name="app_notes[]" value="{{ $app['note'] ?? '' }}" placeholder="Catatan kaki opsional" class="md:col-span-3 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
                            <button type="button" onclick="this.parentElement.remove()" class="md:col-span-1 text-xs font-bold text-red-700 cursor-pointer">✕</button>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Dynamic Usage Steps --}}
            <div class="pt-4 border-t border-[#ECE5D8] space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-sm text-[#1A3524]">Langkah Cara Pemakaian</h3>
                    <button type="button" onclick="addSimpleRow('stepList', 'step_titles[]', 'step_descriptions[]', 'Judul langkah', 'Penjelasan cara pakai')" class="text-xs font-bold text-[#1A3524] underline cursor-pointer">+ Tambah Langkah</button>
                </div>
                <div id="stepList" class="space-y-2.5">
                    @foreach($product->usage_steps ?? [['title' => '', 'description' => '']] as $st)
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-2 items-center">
                            <input type="text" name="step_titles[]" value="{{ $st['title'] ?? '' }}" placeholder="Judul langkah" class="md:col-span-4 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-semibold">
                            <input type="text" name="step_descriptions[]" value="{{ $st['description'] ?? '' }}" placeholder="Penjelasan cara pakai" class="md:col-span-7 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
                            <button type="button" onclick="this.parentElement.remove()" class="md:col-span-1 text-xs font-bold text-red-700 cursor-pointer">✕</button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 5. PRODUCT TUTORIAL VIDEO --}}
        <section class="bg-white rounded-3xl border border-[#E0D8C8] p-6 sm:p-8 space-y-5">
            <div class="border-b border-[#ECE5D8] pb-3">
                <h2 class="font-display text-2xl text-[#1A3524]">5. Video Tutorial Pemakaian Produk</h2>
                <p class="text-xs text-[#5B6B60]">Tempel link YouTube / Vimeo ATAU unggah file MP4 langsung (maks. 50 MB). Video tampil di halaman Detail Produk bersama 4 langkah cara pakai.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Judul Video Tutorial</label>
                    <input type="text" name="video_title" value="{{ old('video_title', $product->video_title) }}" placeholder="Tutorial Pengapuran Lahan Sawah" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Link YouTube / Vimeo (Opsional)</label>
                    <input type="url" name="video_url" value="{{ old('video_url', $product->video_url) }}" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Deskripsi Video</label>
                    <textarea name="video_description" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">{{ old('video_description', $product->video_description) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Atau Unggah File Video MP4 / WebM</label>
                    <input type="file" name="video_file_upload" accept="video/mp4,video/webm,video/quicktime" class="block w-full text-xs text-[#5B6B60] file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-[#ECE5D8] file:text-[#1A3524] file:font-semibold">
                    @if($product->video_file)
                        <div class="mt-2 flex items-center gap-3 text-xs text-emerald-800">
                            <span>✓ Video tersimpan: {{ basename($product->video_file) }}</span>
                            <label class="text-red-700 inline-flex items-center gap-1 cursor-pointer">
                                <input type="checkbox" name="remove_video_file" value="1"> Hapus file
                            </label>
                        </div>
                    @endif
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Gambar Thumbnail Video (Opsional)</label>
                    <input type="file" name="video_thumbnail_file" accept="image/*" class="block w-full text-xs text-[#5B6B60] file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-[#ECE5D8] file:text-[#1A3524] file:font-semibold">
                </div>
            </div>
        </section>

        {{-- Save Bar --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.products.index') }}" class="btn-outline text-sm">Batal</a>
            <button type="submit" class="btn-primary text-sm !px-8 cursor-pointer">
                {{ $isEdit ? 'Simpan Perubahan Produk' : 'Simpan Produk Baru' }}
            </button>
        </div>
    </form>

    {{-- Hidden form for deleting single gallery images cleanly outside main form --}}
    <form id="deleteGalleryForm" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
@endsection

@push('scripts')
<script>
let variantIdx = {{ count($variantRows) }};

document.getElementById('addVariantBtn')?.addEventListener('click', () => {
    const i = variantIdx++;
    const div = document.createElement('div');
    div.className = 'variant-row rounded-2xl bg-[#F7F5EE] border border-[#E0D8C8] p-4 grid grid-cols-2 md:grid-cols-12 gap-3 items-end';
    div.innerHTML = `
        <div class="col-span-2 md:col-span-3">
            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Nama Varian *</label>
            <input type="text" name="variants[${i}][name]" placeholder="Karung 50 kg · Halus" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs font-semibold">
        </div>
        <div class="col-span-1 md:col-span-2">
            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Label Ukuran *</label>
            <input type="text" name="variants[${i}][size_label]" placeholder="50 kg" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
        </div>
        <div class="col-span-1 md:col-span-2">
            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Tipe Butir</label>
            <input type="text" name="variants[${i}][grain_type]" placeholder="Halus 10–50 µm" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
        </div>
        <div class="col-span-2 md:col-span-2">
            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Jenis Kemasan</label>
            <input type="text" name="variants[${i}][packaging_type]" placeholder="Karung Woven" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
        </div>
        <div class="col-span-1 md:col-span-1">
            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Berat (kg)</label>
            <input type="number" step="0.1" min="0.1" data-moq-weight name="variants[${i}][weight_kg]" value="25" class="w-full px-2.5 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
        </div>
        <div class="col-span-1 md:col-span-2">
            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Harga (Rp)</label>
            <input type="number" name="variants[${i}][price]" placeholder="Kosong = RFQ" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
        </div>
        <div class="col-span-1 md:col-span-2">
            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Satuan</label>
            <input type="text" name="variants[${i}][price_unit]" value="karung" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
        </div>
        <div class="col-span-1 md:col-span-2">
            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Status Stok</label>
            <select name="variants[${i}][stock_status]" class="w-full px-2.5 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs">
                <option value="available">Siap Kirim</option>
                <option value="preorder">Pre-Order</option>
                <option value="custom">Sesuai Pesanan</option>
            </select>
        </div>
        <div class="col-span-1 md:col-span-2">
            <label class="block text-[11px] font-bold text-[#1A3524] mb-1">SKU</label>
            <input type="text" name="variants[${i}][sku]" class="w-full px-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs font-mono">
        </div>
        <div class="col-span-1 md:col-span-2">
            <label class="block text-[11px] font-bold text-[#9A7120] mb-1">MOQ (Min. Qty) *</label>
            <input type="number" min="1" max="100000" data-moq-qty name="variants[${i}][min_order_qty]" value="1" class="w-full px-3 py-2 rounded-xl bg-white border border-[#C99D44]/65 text-xs font-bold text-[#1A3524]">
            <div data-moq-preview class="text-[10px] font-semibold text-[#5B6B60] mt-1">Total MOQ: 25 kg</div>
        </div>
        <div class="col-span-2 md:col-span-4 flex items-center justify-between gap-2 pt-1">
            <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1A3524] cursor-pointer">
                <input type="checkbox" name="variants[${i}][is_default]" value="1" class="accent-[#1A3524]">
                <span>Varian Utama</span>
            </label>
            <button type="button" onclick="this.closest('.variant-row').remove()" class="text-xs font-bold text-red-700 hover:underline cursor-pointer">Hapus baris</button>
        </div>
    `;
    document.getElementById('variantsList').appendChild(div);
    bindMoqPreview(div);
});

function bindMoqPreview(row) {
    const wInput = row.querySelector('[data-moq-weight]');
    const qInput = row.querySelector('[data-moq-qty]');
    const preview = row.querySelector('[data-moq-preview]');
    if (!wInput || !qInput || !preview) return;
    const sync = () => {
        const w = Math.max(0.1, parseFloat(wInput.value || '0') || 0);
        const q = Math.max(1, parseInt(qInput.value || '1', 10) || 1);
        const total = w * q;
        const formatted = Number.isInteger(total)
            ? total.toLocaleString('id-ID')
            : total.toLocaleString('id-ID', { maximumFractionDigits: 1 });
        preview.textContent = `Total MOQ: ${formatted} kg`;
    };
    wInput.addEventListener('input', sync);
    qInput.addEventListener('input', sync);
    sync();
}

document.querySelectorAll('#variantsList .variant-row').forEach(bindMoqPreview);

function addSimpleRow(containerId, name1, name2, ph1, ph2) {
    const div = document.createElement('div');
    div.className = 'grid grid-cols-1 md:grid-cols-12 gap-2 items-center';
    div.innerHTML = `
        <input type="text" name="${name1}" placeholder="${ph1}" class="md:col-span-4 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-semibold">
        <input type="text" name="${name2}" placeholder="${ph2}" class="md:col-span-7 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
        <button type="button" onclick="this.parentElement.remove()" class="md:col-span-1 text-xs font-bold text-red-700 cursor-pointer">✕</button>
    `;
    document.getElementById(containerId).appendChild(div);
}

function addAppRow() {
    const div = document.createElement('div');
    div.className = 'grid grid-cols-1 md:grid-cols-12 gap-2 items-center';
    div.innerHTML = `
        <input type="text" name="app_sectors[]" placeholder="Nama sektor" class="md:col-span-3 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-semibold">
        <input type="text" name="app_descriptions[]" placeholder="Manfaat untuk sektor ini" class="md:col-span-5 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
        <input type="text" name="app_notes[]" placeholder="Catatan opsional" class="md:col-span-3 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
        <button type="button" onclick="this.parentElement.remove()" class="md:col-span-1 text-xs font-bold text-red-700 cursor-pointer">✕</button>
    `;
    document.getElementById('appList').appendChild(div);
}

function deleteGalleryImg(actionUrl) {
    if (!confirm('Hapus foto ini dari galeri?')) return;
    const f = document.getElementById('deleteGalleryForm');
    f.action = actionUrl;
    f.submit();
}
</script>
@endpush


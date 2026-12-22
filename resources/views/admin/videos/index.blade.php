@extends('layouts.admin')

@section('title', 'Manajemen Video Tutorial')
@section('page_title', 'Pustaka Video Tutorial Pemakaian')
@section('page_subtitle', 'Tambahkan video panduan pemakaian pupuk/kapur (YouTube, Vimeo, atau upload MP4) yang tampil di Beranda, Katalog, dan Detail Produk.')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        {{-- Add New Video Form --}}
        <div class="xl:col-span-5 bg-white rounded-3xl border border-[#E0D8C8] p-6 space-y-4">
            <div>
                <h2 class="font-display text-2xl text-[#1A3524]">Tambah Video Tutorial Baru</h2>
                <p class="text-xs text-[#5B6B60] mt-0.5">Bisa tempel link YouTube atau unggah langsung file video MP4.</p>
            </div>

            <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Judul Video *</label>
                    <input type="text" name="title" required placeholder="Contoh: Cara Pengapuran Lahan Gambut" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Subjudul Singkat</label>
                    <input type="text" name="subtitle" placeholder="Panduan praktis 3 menit untuk petani" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#1A3524] mb-1">Kategori *</label>
                        <input type="text" name="category" required value="Pengapuran Lahan" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#1A3524] mb-1">Durasi (cth: 03:20)</label>
                        <input type="text" name="duration_label" placeholder="03:20" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Tautkan ke Produk</label>
                    <select name="product_id" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                        <option value="">Umum (Semua Produk)</option>
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Link YouTube / Vimeo</label>
                    <input type="url" name="video_url" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Atau Upload File Video MP4 (maks. 50 MB)</label>
                    <input type="file" name="video_file_upload" accept="video/mp4,video/webm" class="block w-full text-xs text-[#5B6B60] file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:bg-[#ECE5D8] file:text-[#1A3524] file:font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Thumbnail Kustom (Opsional)</label>
                    <input type="file" name="thumbnail_upload" accept="image/*" class="block w-full text-xs text-[#5B6B60] file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:bg-[#ECE5D8] file:text-[#1A3524] file:font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Deskripsi</label>
                    <textarea name="description" rows="2" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm"></textarea>
                </div>
                <div class="flex items-center gap-5 pt-1">
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-[#1A3524] cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" class="accent-[#1A3524]">
                        <span>Jadikan Video Utama Beranda</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-[#1A3524] cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="accent-[#1A3524]">
                        <span>Aktif</span>
                    </label>
                </div>
                <button type="submit" class="btn-primary w-full text-sm cursor-pointer">Simpan Video Tutorial</button>
            </form>
        </div>

        {{-- Existing Videos List --}}
        <div class="xl:col-span-7 space-y-4">
            @foreach($videos as $vid)
                <div class="bg-white rounded-3xl border border-[#E0D8C8] p-5 space-y-4">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="relative w-full sm:w-44 aspect-video rounded-2xl overflow-hidden bg-[#1A3524] shrink-0">
                            <img src="{{ $vid->thumbnail_url }}" alt="" class="w-full h-full object-cover">
                            @if($vid->is_featured)
                                <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-[#DFC89F] text-[#13281B] text-[10px] font-bold">Utama Beranda</span>
                            @endif
                        </div>
                        <div class="flex-1 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                                <span class="text-[#9A7120] uppercase">{{ $vid->category }}</span>
                                @if($vid->duration_label)
                                    <span class="text-[#5B6B60]">· {{ $vid->duration_label }}</span>
                                @endif
                                <span class="px-2 py-0.5 rounded-full {{ $vid->source_type === 'placeholder' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $vid->source_type === 'file' ? 'File MP4' : ($vid->source_type === 'embed' ? 'Link Embed' : 'Mode Panduan Visual') }}
                                </span>
                            </div>
                            <h3 class="font-display text-xl text-[#1A3524]">{{ $vid->title }}</h3>
                            <p class="text-xs text-[#5B6B60]">{{ $vid->description }}</p>
                            @if($vid->video_url)
                                <div class="text-[11px] font-mono text-[#1A3524] truncate">{{ $vid->video_url }}</div>
                            @endif
                        </div>
                    </div>

                    {{-- Inline Quick Update Form --}}
                    <details class="border-t border-[#ECE5D8] pt-3">
                        <summary class="text-xs font-bold text-[#1A3524] cursor-pointer hover:underline">Edit / Tempel Link Video YouTube atau Upload MP4 ▾</summary>
                        <form action="{{ route('admin.videos.update', $vid) }}" method="POST" enctype="multipart/form-data" class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @csrf
                            @method('PUT')
                            <input type="text" name="title" value="{{ $vid->title }}" required class="sm:col-span-2 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-semibold">
                            <input type="text" name="subtitle" value="{{ $vid->subtitle }}" placeholder="Subjudul" class="px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
                            <input type="text" name="category" value="{{ $vid->category }}" required class="px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
                            <input type="url" name="video_url" value="{{ $vid->video_url }}" placeholder="Tempel link YouTube / Vimeo di sini..." class="sm:col-span-2 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
                            <input type="text" name="duration_label" value="{{ $vid->duration_label }}" placeholder="Durasi (03:20)" class="px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
                            <select name="product_id" class="px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
                                <option value="">Umum</option>
                                @foreach($products as $prod)
                                    <option value="{{ $prod->id }}" @selected($vid->product_id == $prod->id)>{{ $prod->name }}</option>
                                @endforeach
                            </select>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Ganti / Upload MP4</label>
                                <input type="file" name="video_file_upload" accept="video/mp4,video/webm" class="text-xs">
                            </div>
                            <textarea name="description" rows="2" class="sm:col-span-2 px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">{{ $vid->description }}</textarea>
                            <div class="sm:col-span-2 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-4">
                                    <label class="inline-flex items-center gap-1.5 text-xs font-semibold cursor-pointer">
                                        <input type="checkbox" name="is_featured" value="1" @checked($vid->is_featured) class="accent-[#1A3524]"> Utama Beranda
                                    </label>
                                    <label class="inline-flex items-center gap-1.5 text-xs font-semibold cursor-pointer">
                                        <input type="checkbox" name="is_active" value="1" @checked($vid->is_active) class="accent-[#1A3524]"> Aktif
                                    </label>
                                </div>
                                <button type="submit" class="btn-primary !py-2 !px-4 text-xs cursor-pointer">Simpan Perubahan</button>
                            </div>
                        </form>
                    </details>

                    <div class="flex justify-end">
                        <form action="{{ route('admin.videos.destroy', $vid) }}" method="POST" onsubmit="return confirm('Hapus video ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-700 hover:underline cursor-pointer">Hapus Video</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection


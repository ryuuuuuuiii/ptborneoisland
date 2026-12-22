@extends('layouts.admin')

@section('title', 'Pengaturan Profil Perusahaan')
@section('page_title', 'Profil Perusahaan & Pengaturan Website')
@section('page_subtitle', 'Perbarui informasi perusahaan, titik awal gudang pengiriman, nomor WhatsApp, kapasitas produksi, dan foto fasilitas.')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush

@section('content')
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-5xl">
        @csrf
        @method('PUT')

        <section class="bg-white rounded-3xl border border-[#E0D8C8] p-6 sm:p-8 space-y-5">
            <h2 class="font-display text-2xl text-[#1A3524] border-b border-[#ECE5D8] pb-3">Identitas & Kontak Perusahaan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Nama Perusahaan</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $settings['company_name']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Tagline Singkat</label>
                    <input type="text" name="company_tagline" value="{{ old('company_tagline', $settings['company_tagline']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Motto Brand</label>
                    <input type="text" name="brand_motto" value="{{ old('brand_motto', $settings['brand_motto']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Bidang Usaha</label>
                    <input type="text" name="business_field" value="{{ old('business_field', $settings['business_field']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Nomor WhatsApp (Format 628xxx tanpa +)</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Tampilan Nomor WhatsApp</label>
                    <input type="text" name="whatsapp_display" value="{{ old('whatsapp_display', $settings['whatsapp_display']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Email Resmi Sales</label>
                    <input type="email" name="email" value="{{ old('email', $settings['email']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Jam Operasional</label>
                    <input type="text" name="operational_hours" value="{{ old('operational_hours', $settings['operational_hours']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Tahun Berdiri</label>
                    <input type="text" name="founded_year" value="{{ old('founded_year', $settings['founded_year']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Negara Asal</label>
                    <input type="text" name="origin_country" value="{{ old('origin_country', $settings['origin_country']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">{{ old('address', $settings['address']) }}</textarea>
                </div>
            </div>
        </section>

        <section class="bg-white rounded-3xl border border-[#E0D8C8] p-6 sm:p-8 space-y-5">
            <h2 class="font-display text-2xl text-[#1A3524] border-b border-[#ECE5D8] pb-3">Kapasitas Produksi & Konten Beranda</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Kapasitas Produksi per Bulan (Angka Ton)</label>
                    <input type="number" name="production_capacity_ton" value="{{ old('production_capacity_ton', $settings['production_capacity_ton']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Minimal Order (Tampilan)</label>
                    <input type="text" name="min_order_display" value="{{ old('min_order_display', $settings['min_order_display']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Varian Butir (Tampilan)</label>
                    <input type="text" name="grain_variants_display" value="{{ old('grain_variants_display', $settings['grain_variants_display']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Rentang Kemasan (Tampilan)</label>
                    <input type="text" name="packaging_range_display" value="{{ old('packaging_range_display', $settings['packaging_range_display']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Judul Utama Hero Beranda</label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $settings['hero_title']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm font-semibold">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Deskripsi Hero Beranda</label>
                    <textarea name="hero_subtitle" rows="2" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">{{ old('hero_subtitle', $settings['hero_subtitle']) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Judul Tentang Kami</label>
                    <input type="text" name="about_title" value="{{ old('about_title', $settings['about_title']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm font-semibold">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Narasi Tentang Kami</label>
                    <textarea name="about_description" rows="3" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">{{ old('about_description', $settings['about_description']) }}</textarea>
                </div>
                <div class="md:col-span-2 space-y-2">
                    <label class="block text-xs font-bold text-[#1A3524]">Foto Fasilitas / Tim Perusahaan</label>
                    <img src="{{ \App\Models\Product::resolveAssetUrl($settings['facility_image'], 'images/site/facility.jpg') }}" alt="Foto fasilitas" class="w-64 aspect-video object-cover rounded-2xl border border-[#E0D8C8]">
                    <input type="file" name="facility_image_file" accept="image/*" class="block text-xs text-[#5B6B60] file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-[#ECE5D8] file:text-[#1A3524] file:font-semibold">
                </div>
            </div>
        </section>

        {{-- Titik Awal Gudang untuk Peta Lacak Pesanan --}}
        <section class="bg-white rounded-3xl border border-[#E0D8C8] p-6 sm:p-8 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#ECE5D8] pb-3">
                <div>
                    <h2 class="font-display text-2xl text-[#1A3524]">Titik Awal Pengiriman (Gudang Asal)</h2>
                    <p class="text-xs text-[#5B6B60] mt-0.5">Titik awal ini otomatis menjadi lokasi mulai di peta lacak pesanan pembeli. Klik langsung di peta atau pakai GPS.</p>
                </div>
                <button type="button" id="adminOriginGpsBtn" class="px-4 py-2 rounded-full bg-[#1A3524] text-[#DFC89F] text-xs font-bold cursor-pointer hover:bg-[#13281B] transition">
                    📍 Pakai Lokasi GPS Saya
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-6">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Nama / Label Gudang Asal</label>
                    <input type="text" name="origin_label" value="{{ old('origin_label', $settings['origin_label']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm font-semibold">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Latitude (Titik Awal)</label>
                    <input id="originLatInput" type="text" name="origin_lat" value="{{ old('origin_lat', $settings['origin_lat']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm font-mono">
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-bold text-[#1A3524] mb-1">Longitude (Titik Awal)</label>
                    <input id="originLngInput" type="text" name="origin_lng" value="{{ old('origin_lng', $settings['origin_lng']) }}" class="w-full px-4 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm font-mono">
                </div>
                <div class="md:col-span-12">
                    <div id="adminOriginMap" class="w-full h-64 sm:h-72 rounded-2xl overflow-hidden border border-[#E0D8C8] bg-[#ECE5D8]"></div>
                    <p class="text-[11px] text-[#5B6B60] mt-1.5">Klik titik mana saja di peta atau geser pin untuk memindahkan lokasi gudang asal, lalu tekan <strong>Simpan Semua Pengaturan</strong>.</p>
                </div>
            </div>
        </section>

        <div class="flex justify-end">
            <button type="submit" class="btn-primary text-sm !px-8 cursor-pointer">Simpan Semua Pengaturan</button>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mapEl = document.getElementById('adminOriginMap');
            const latInput = document.getElementById('originLatInput');
            const lngInput = document.getElementById('originLngInput');
            const gpsBtn = document.getElementById('adminOriginGpsBtn');
            if (!mapEl || typeof L === 'undefined') return;

            const startLat = parseFloat(latInput.value) || -3.2618;
            const startLng = parseFloat(lngInput.value) || 114.5762;

            const map = L.map(mapEl, { scrollWheelZoom: false }).setView([startLat, startLng], 11);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap',
            }).addTo(map);

            const marker = L.marker([startLat, startLng], { draggable: true }).addTo(map)
                .bindPopup('Titik Awal Pengiriman (Gudang Asal)').openPopup();

            const setPoint = (lat, lng, pan = false) => {
                latInput.value = Number(lat).toFixed(7);
                lngInput.value = Number(lng).toFixed(7);
                marker.setLatLng([lat, lng]);
                if (pan) map.setView([lat, lng], 13);
            };

            marker.on('dragend', () => {
                const pos = marker.getLatLng();
                setPoint(pos.lat, pos.lng);
            });

            map.on('click', (e) => setPoint(e.latlng.lat, e.latlng.lng));

            gpsBtn?.addEventListener('click', () => {
                if (!('geolocation' in navigator)) return;
                gpsBtn.textContent = 'Mendeteksi GPS...';
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        setPoint(pos.coords.latitude, pos.coords.longitude, true);
                        gpsBtn.textContent = '📍 Lokasi GPS Terpasang ✓';
                    },
                    () => {
                        gpsBtn.textContent = '📍 Pakai Lokasi GPS Saya';
                    },
                    { enableHighAccuracy: true, timeout: 10000 }
                );
            });
        });
    </script>
@endpush


@extends('layouts.admin')

@section('title', 'Tracking ' . $inquiry->inquiry_code)
@section('page_title', 'Kelola Tracking & Peta — ' . $inquiry->inquiry_code)
@section('page_subtitle', $inquiry->customer_name . ' · ' . $inquiry->product_name . ' (' . ($inquiry->variant_label ?: 'Standar') . ')')

@section('page_actions')
    <a href="{{ route('tracking.index', ['kode' => $inquiry->inquiry_code]) }}" target="_blank" rel="noopener" class="btn-outline text-xs !py-2 !px-4">
        Lihat Halaman Lacak Pembeli ↗
    </a>
    <a href="{{ route('admin.inquiries.index') }}" class="px-4 py-2 rounded-full bg-[#ECE5D8] hover:bg-[#DFC89F] text-[#1A3524] text-xs font-bold transition">
        ← Kembali
    </a>
@endsection

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <style>
        .adm-pin {
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            border: 2.5px solid #fff;
            box-shadow: 0 6px 14px rgba(19, 40, 27, 0.28);
            font-size: 13px;
        }
        .leaflet-container { z-index: 10; font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
@endpush

@section('content')
    @php
        $logsAsc = $inquiry->trackingLogs;
        $logsDesc = $logsAsc->reverse()->values();
        $latestLog = $logsDesc->first();

        $destLat = $inquiry->destination_lat;
        $destLng = $inquiry->destination_lng;
        if (($destLat === null || $destLng === null) && filled($inquiry->destination_city)) {
            $fallback = \App\Models\Inquiry::resolveCityCoordinates($inquiry->destination_city);
            if ($fallback) {
                [$destLat, $destLng] = $fallback;
            }
        }

        $initialLat = $latestLog?->lat ?? $origin['lat'];
        $initialLng = $latestLog?->lng ?? $origin['lng'];

        $adminMapPayload = [
            'origin' => $origin,
            'destination' => ($destLat !== null && $destLng !== null) ? [
                'label' => $inquiry->destination_city ?: 'Tujuan Pembeli',
                'lat' => (float) $destLat,
                'lng' => (float) $destLng,
            ] : null,
            'current' => [
                'lat' => (float) $initialLat,
                'lng' => (float) $initialLng,
            ],
            'checkpoints' => $logsAsc
                ->filter(fn ($l) => $l->lat !== null && $l->lng !== null)
                ->map(fn ($l) => [
                    'title' => $l->title,
                    'location' => $l->location_name,
                    'lat' => (float) $l->lat,
                    'lng' => (float) $l->lng,
                ])->values(),
        ];
    @endphp

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        {{-- Left: Interactive Map & Update Form --}}
        <div class="xl:col-span-7 space-y-6">
            {{-- Interactive Click-to-Set Map --}}
            <div class="bg-white rounded-3xl border border-[#E0D8C8] overflow-hidden shadow-sm">
                <div class="px-5 py-4 border-b border-[#ECE5D8] flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#9A7120]">Peta Pengiriman Interaktif</div>
                        <p class="text-xs text-[#5B6B60] mt-0.5">Klik titik mana saja di peta atau gunakan tombol preset cepat di bawah untuk memindahkan posisi paket.</p>
                    </div>
                    <button type="button" id="admTrackGpsBtn" class="px-3.5 py-1.5 rounded-full bg-[#1A3524] text-[#DFC89F] text-xs font-bold cursor-pointer hover:bg-[#13281B] transition">
                        📍 Pakai GPS Saya
                    </button>
                </div>

                <div id="adminTrackingMap" data-map-payload='@json($adminMapPayload)' class="w-full h-80 sm:h-96 bg-[#ECE5D8]"></div>

                <div class="px-5 py-3 bg-[#F7F5EE] border-t border-[#ECE5D8] flex flex-wrap items-center gap-4 text-[11px] text-[#5B6B60]">
                    <span class="font-semibold text-[#1A3524]">🏭 Gudang Asal</span>
                    <span class="font-semibold text-emerald-700">🚚 Posisi Baru (bisa digeser / klik peta)</span>
                    <span class="font-semibold text-[#9A7120]">📍 Tujuan ({{ $inquiry->destination_city ?: 'Belum diset' }})</span>
                </div>
            </div>

            {{-- Add Checkpoint Form --}}
            <form action="{{ route('admin.inquiries.tracking.store', $inquiry) }}" method="POST" class="bg-white rounded-3xl border border-[#E0D8C8] p-5 sm:p-7 space-y-5 shadow-sm">
                @csrf

                <div class="space-y-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-[#9A7120]">Preset Tahap Cepat (1 Klik untuk Demo)</div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" data-stage-preset="dikemas" data-pct="0" data-title="Sedang Dikemas & QC Grade A" data-loc="{{ $origin['label'] }}" data-desc="Pesanan sedang ditimbang, diperiksa mutu Grade A, dan dikemas rapi." class="px-3 py-1.5 rounded-full bg-[#F7F5EE] hover:bg-[#1A3524] hover:text-white border border-[#E0D8C8] text-xs font-bold text-[#1A3524] transition cursor-pointer">
                            📦 Dikemas (Gudang)
                        </button>
                        <button type="button" data-stage-preset="dikirim" data-pct="0.35" data-title="Berangkat Menuju Kota Tujuan" data-loc="Jalur Pengiriman (35% rute)" data-desc="Muatan telah keluar dari gudang asal dan sedang dalam perjalanan pengiriman." class="px-3 py-1.5 rounded-full bg-[#F7F5EE] hover:bg-[#1A3524] hover:text-white border border-[#E0D8C8] text-xs font-bold text-[#1A3524] transition cursor-pointer">
                            🚚 Dikirim (35% Jalur)
                        </button>
                        <button type="button" data-stage-preset="transit" data-pct="0.7" data-title="Transit Mendekati Kota Tujuan" data-loc="Pos Transit Menuju {{ $inquiry->destination_city ?: 'Tujuan' }}" data-desc="Paket sedang transit di hub pengiriman dan segera diteruskan ke alamat penerima." class="px-3 py-1.5 rounded-full bg-[#F7F5EE] hover:bg-[#1A3524] hover:text-white border border-[#E0D8C8] text-xs font-bold text-[#1A3524] transition cursor-pointer">
                            🛣️ Transit (70% Jalur)
                        </button>
                        <button type="button" data-stage-preset="tiba" data-pct="1" data-title="Pesanan Tiba di Tujuan" data-loc="{{ $inquiry->destination_city ?: 'Alamat Penerima' }}" data-desc="Pesanan telah sampai dan diterima dengan baik di lokasi tujuan." class="px-3 py-1.5 rounded-full bg-emerald-50 hover:bg-emerald-700 hover:text-white border border-emerald-200 text-xs font-bold text-emerald-800 transition cursor-pointer">
                            ✅ Tiba di Tujuan (100%)
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="trkStage" class="block text-xs font-bold text-[#1A3524] mb-1">Tahap Pengiriman *</label>
                        <select id="trkStage" name="stage" required class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm font-bold text-[#1A3524]">
                            @foreach(\App\Models\Inquiry::trackingStages() as $k => $cfg)
                                <option value="{{ $k }}" @selected(old('stage', $inquiry->tracking_stage) === $k)>{{ $cfg['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="trkTitle" class="block text-xs font-bold text-[#1A3524] mb-1">Judul Status *</label>
                        <input id="trkTitle" name="title" type="text" required value="{{ old('title', 'Update Posisi Pengiriman') }}" placeholder="Contoh: Paket tiba di hub transit" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                    <div class="sm:col-span-6">
                        <label for="trkLocation" class="block text-xs font-bold text-[#1A3524] mb-1">Nama Lokasi Checkpoint</label>
                        <input id="trkLocation" name="location_name" type="text" value="{{ old('location_name', $latestLog?->location_name ?? $origin['label']) }}" placeholder="Contoh: Martapura / Pelabuhan Trisakti" class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">
                    </div>
                    <div class="sm:col-span-3">
                        <label for="trkLat" class="block text-xs font-bold text-[#1A3524] mb-1">Latitude</label>
                        <input id="trkLat" name="lat" type="text" value="{{ old('lat', number_format($initialLat, 6, '.', '')) }}" class="w-full px-3 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-mono">
                    </div>
                    <div class="sm:col-span-3">
                        <label for="trkLng" class="block text-xs font-bold text-[#1A3524] mb-1">Longitude</label>
                        <input id="trkLng" name="lng" type="text" value="{{ old('lng', number_format($initialLng, 6, '.', '')) }}" class="w-full px-3 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-mono">
                    </div>
                </div>

                <div>
                    <label for="trkDesc" class="block text-xs font-bold text-[#1A3524] mb-1">Keterangan Pengiriman</label>
                    <textarea id="trkDesc" name="description" rows="2" placeholder="Catatan singkat untuk dilihat pembeli di halaman lacak..." class="w-full px-3.5 py-2.5 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-sm">{{ old('description') }}</textarea>
                </div>

                <div class="pt-3 border-t border-[#ECE5D8] grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#1A3524] mb-1">Ekspedisi / Kurir</label>
                        <input name="courier_name" type="text" value="{{ old('courier_name', $inquiry->courier_name) }}" placeholder="Armada Borneo Express" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#1A3524] mb-1">No. Resi (Opsional)</label>
                        <input name="tracking_number" type="text" value="{{ old('tracking_number', $inquiry->tracking_number) }}" placeholder="KCL-8829104" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#1A3524] mb-1">Estimasi Tiba</label>
                        <input name="estimated_arrival" type="text" value="{{ old('estimated_arrival', $inquiry->estimated_arrival) }}" placeholder="2–3 Hari Kerja" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
                    </div>
                </div>

                <input type="hidden" name="destination_city" value="{{ $inquiry->destination_city }}">
                <input type="hidden" name="destination_lat" value="{{ $destLat }}">
                <input type="hidden" name="destination_lng" value="{{ $destLng }}">

                <div class="flex justify-end">
                    <button type="submit" class="btn-primary text-sm !px-7 cursor-pointer">
                        Simpan Update Tracking →
                    </button>
                </div>
            </form>
        </div>

        {{-- Right: Order Info + Existing Checkpoints --}}
        <div class="xl:col-span-5 space-y-5">
            <div class="bg-white rounded-3xl border border-[#E0D8C8] p-5 sm:p-6 space-y-3 shadow-sm text-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-[#ECE5D8] text-[#1A3524]">{{ $inquiry->inquiry_code }}</span>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-[#1A3524] text-[#DFC89F]">{{ $inquiry->tracking_stage_label }}</span>
                </div>
                <div class="space-y-1 text-xs sm:text-sm text-[#45564B]">
                    <div><strong class="text-[#1A3524]">Pembeli:</strong> {{ $inquiry->customer_name }} ({{ $inquiry->contact }})</div>
                    <div><strong class="text-[#1A3524]">Produk:</strong> {{ $inquiry->product_name }} · {{ $inquiry->quantity }} unit</div>
                    <div><strong class="text-[#1A3524]">Tujuan:</strong> {{ $inquiry->destination_city ?: '-' }}</div>
                    @if($destLat && $destLng)
                        <div class="text-[11px] font-mono text-emerald-800">✓ Koordinat Tujuan: {{ number_format($destLat, 5, '.', '') }}, {{ number_format($destLng, 5, '.', '') }}</div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-[#E0D8C8] p-5 sm:p-6 space-y-4 shadow-sm">
                <h2 class="font-display text-xl text-[#1A3524]">Riwayat Titik Pengiriman ({{ $logsDesc->count() }})</h2>
                <div class="space-y-3">
                    @forelse($logsDesc as $log)
                        <div class="p-3.5 rounded-2xl bg-[#F7F5EE] border border-[#ECE5D8] flex items-start justify-between gap-3">
                            <div class="space-y-0.5 min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-[#9A7120]">
                                    {{ $log->stage_label }} · {{ ($log->logged_at ?? $log->created_at)->translatedFormat('d M Y, H:i') }}
                                </div>
                                <div class="text-sm font-bold text-[#1A3524]">{{ $log->title }}</div>
                                @if($log->location_name)
                                    <div class="text-xs text-[#45564B]">📍 {{ $log->location_name }}</div>
                                @endif
                                @if($log->description)
                                    <div class="text-xs text-[#5B6B60]">{{ $log->description }}</div>
                                @endif
                                @if($log->lat && $log->lng)
                                    <div class="text-[10px] font-mono text-[#5B6B60]">{{ number_format($log->lat, 5, '.', '') }}, {{ number_format($log->lng, 5, '.', '') }}</div>
                                @endif
                            </div>
                            <form action="{{ route('admin.inquiries.tracking.destroy', [$inquiry, $log]) }}" method="POST" onsubmit="return confirm('Hapus titik riwayat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-red-600 hover:underline shrink-0 cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-xs text-[#5B6B60]">Belum ada riwayat checkpoint.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mapEl = document.getElementById('adminTrackingMap');
            if (!mapEl || typeof L === 'undefined') return;

            const payload = JSON.parse(mapEl.dataset.mapPayload || '{}');
            const origin = payload.origin;
            const dest = payload.destination;
            const current = payload.current;
            const checkpoints = payload.checkpoints || [];

            const latInput = document.getElementById('trkLat');
            const lngInput = document.getElementById('trkLng');
            const stageInput = document.getElementById('trkStage');
            const titleInput = document.getElementById('trkTitle');
            const locInput = document.getElementById('trkLocation');
            const descInput = document.getElementById('trkDesc');
            const gpsBtn = document.getElementById('admTrackGpsBtn');

            const map = L.map(mapEl, { scrollWheelZoom: false }).setView([current.lat, current.lng], 7);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap',
            }).addTo(map);

            const makePin = (bg, color, emoji, size = 32) => L.divIcon({
                className: '',
                html: `<div class="adm-pin" style="width:${size}px;height:${size}px;background:${bg};color:${color};">${emoji}</div>`,
                iconSize: [size, size],
                iconAnchor: [size / 2, size / 2],
            });

            const bounds = [[origin.lat, origin.lng]];

            L.marker([origin.lat, origin.lng], { icon: makePin('#1A3524', '#DFC89F', '🏭') })
                .addTo(map)
                .bindPopup(`<strong>Gudang Asal</strong><br>${origin.label}`);

            if (dest) {
                bounds.push([dest.lat, dest.lng]);
                L.marker([dest.lat, dest.lng], { icon: makePin('#C99D44', '#13281B', '📍') })
                    .addTo(map)
                    .bindPopup(`<strong>Tujuan</strong><br>${dest.label}`);

                L.polyline([[origin.lat, origin.lng], [dest.lat, dest.lng]], {
                    color: '#C99D44',
                    weight: 2.5,
                    dashArray: '6 8',
                    opacity: 0.85,
                }).addTo(map);
            }

            const existingPts = [[origin.lat, origin.lng], ...checkpoints.map((c) => [c.lat, c.lng])];
            if (existingPts.length > 1) {
                L.polyline(existingPts, { color: '#1A3524', weight: 3.5, opacity: 0.9 }).addTo(map);
            }

            const dragMarker = L.marker([current.lat, current.lng], {
                draggable: true,
                icon: makePin('#1F8A4C', '#FFFFFF', '🚚', 38),
                zIndexOffset: 500,
            }).addTo(map).bindPopup('Posisi paket baru (geser atau klik peta)').openPopup();
            bounds.push([current.lat, current.lng]);

            if (bounds.length > 1) {
                map.fitBounds(bounds, { padding: [40, 40], maxZoom: 12 });
            }

            const setPin = (lat, lng, pan = false) => {
                latInput.value = Number(lat).toFixed(6);
                lngInput.value = Number(lng).toFixed(6);
                dragMarker.setLatLng([lat, lng]);
                if (pan) map.panTo([lat, lng]);
            };

            dragMarker.on('dragend', () => {
                const pos = dragMarker.getLatLng();
                setPin(pos.lat, pos.lng);
            });

            map.on('click', (e) => {
                setPin(e.latlng.lat, e.latlng.lng);
            });

            // 1-Click Stage Presets (auto-interpolates along Origin -> Destination!)
            document.querySelectorAll('[data-stage-preset]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const stage = btn.dataset.stagePreset;
                    const pct = parseFloat(btn.dataset.pct || '0');
                    if (stageInput) stageInput.value = stage;
                    if (titleInput) titleInput.value = btn.dataset.title || '';
                    if (locInput) locInput.value = btn.dataset.loc || '';
                    if (descInput) descInput.value = btn.dataset.desc || '';

                    if (dest) {
                        const lat = origin.lat + (dest.lat - origin.lat) * pct;
                        const lng = origin.lng + (dest.lng - origin.lng) * pct;
                        setPin(lat, lng, true);
                    } else {
                        setPin(origin.lat, origin.lng, true);
                    }
                });
            });

            gpsBtn?.addEventListener('click', () => {
                if (!('geolocation' in navigator)) return;
                gpsBtn.textContent = 'Mendeteksi GPS...';
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        setPin(pos.coords.latitude, pos.coords.longitude, true);
                        gpsBtn.textContent = '📍 Lokasi GPS Terpasang ✓';
                    },
                    () => {
                        gpsBtn.textContent = '📍 Pakai GPS Saya';
                    },
                    { enableHighAccuracy: true, timeout: 10000 }
                );
            });
        });
    </script>
@endpush

@extends('layouts.app')

@section('title', 'Lacak Pesanan — ' . $siteSettings['company_name'])

@if($inquiry)
    @push('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    @endpush
@endif

@section('content')
    @php
        $waClean = preg_replace('/\D+/', '', (string) $siteSettings['whatsapp_number']);
        $hasOrder = (bool) $inquiry;
    @endphp

    {{-- Header Banner + Order Code Search (Compact Above-the-Fold When Order Found!) --}}
    <section class="relative {{ $hasOrder ? 'pt-22 pb-5 sm:pt-28 sm:pb-7' : 'pt-24 pb-8 sm:pt-34 sm:pb-14' }} bg-[#1A3524] text-[#F7F5EE] overflow-hidden">
        <div class="absolute inset-0 pointer-events-none opacity-22">
            <img src="{{ \App\Models\Product::resolveAssetUrl('images/site/facility.jpg') }}" alt="" decoding="async" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-[#13281B]/95 via-[#1A3524]/90 to-[#13281B]/85"></div>
        </div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-5 sm:h-7 hero-fade-to-cream z-10" aria-hidden="true"></div>

        <div class="relative z-20 max-w-6xl mx-auto px-4 sm:px-8 {{ $hasOrder ? 'space-y-3 sm:space-y-4' : 'space-y-4 sm:space-y-5' }}">
            <div class="flex flex-wrap items-center justify-between gap-2.5">
                <a href="{{ route('catalog') }}" data-spa-link class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/12 hover:bg-white/20 border border-white/20 text-xs font-bold text-[#DFC89F] transition">
                    <span aria-hidden="true">←</span>
                    <span>Kembali ke Halaman Produk</span>
                </a>
                @if($hasOrder)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/35 text-[11px] font-bold text-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Pelacakan Langsung Aktif</span>
                    </span>
                @endif
            </div>

            @if($hasOrder)
                {{-- Compact Bar: Title + Inline Code Lookup --}}
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div class="min-w-0">
                        <h1 class="font-display text-xl sm:text-2xl text-white leading-tight">
                            Lacak Posisi Pesanan Anda
                        </h1>
                        <p class="text-[11px] sm:text-xs text-[#F7F5EE]/75 mt-0.5">
                            Pantau lokasi terkini, sisa jarak tempuh, dan riwayat perjalanan paket Anda di peta.
                        </p>
                    </div>
                    <form action="{{ route('tracking.index') }}" method="GET" class="flex items-center gap-2 bg-[#F7F5EE] rounded-2xl p-1.5 shadow-lg text-[#1A2E21] w-full lg:w-auto lg:min-w-[390px]">
                        <div class="relative flex-1 min-w-0">
                            <input
                                type="text"
                                name="kode"
                                value="{{ $code }}"
                                required
                                placeholder="Cek kode lain, misal: SMP-202612-002"
                                class="w-full pl-9 pr-3 py-2 rounded-xl bg-white border border-[#E0D8C8] text-xs sm:text-sm font-mono font-semibold uppercase tracking-wide text-[#1A3524] placeholder:normal-case placeholder:font-sans placeholder:tracking-normal placeholder:font-normal focus:outline-none focus:border-[#1A3524]"
                            >
                            <svg class="w-4 h-4 text-[#5B6B60] absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.686 7-11a7 7 0 1 0-14 0c0 5.314 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        </div>
                        <button type="submit" class="btn-primary !rounded-xl text-xs !px-4 !py-2 shrink-0 cursor-pointer">
                            <span>Lacak</span>
                            <span aria-hidden="true">→</span>
                        </button>
                    </form>
                </div>
            @else
                {{-- Full Buyer-Friendly Hero When No Code Entered Yet --}}
                <div class="max-w-2xl space-y-1.5 sm:space-y-3">
                    <span class="inline-block text-[10px] sm:text-xs font-bold uppercase tracking-[0.16em] text-[#DFC89F]">Pelacakan Pengiriman Real-Map</span>
                    <h1 class="font-display text-2xl sm:text-5xl text-white leading-[1.1]">
                        Lacak Posisi Pesanan Anda
                    </h1>
                    <p class="text-xs sm:text-base text-[#F7F5EE]/80 leading-relaxed">
                        Masukkan kode pesanan Anda untuk melihat posisi paket saat ini di peta, estimasi sisa jarak, dan status pengantaran secara transparan.
                    </p>
                </div>

                {{-- Search Code Box --}}
                <form action="{{ route('tracking.index') }}" method="GET" class="bg-[#F7F5EE] rounded-2xl sm:rounded-3xl p-2.5 sm:p-3.5 shadow-xl text-[#1A2E21]">
                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-2.5">
                        <div class="relative flex-1">
                            <input
                                type="text"
                                name="kode"
                                value="{{ $code }}"
                                required
                                placeholder="Masukkan kode pesanan, misal: SMP-202612-002"
                                class="w-full pl-10 pr-4 py-3 rounded-xl sm:rounded-2xl bg-white border border-[#E0D8C8] text-sm font-mono font-semibold uppercase tracking-wide text-[#1A3524] placeholder:normal-case placeholder:font-sans placeholder:tracking-normal placeholder:font-normal focus:outline-none focus:border-[#1A3524]"
                            >
                            <svg class="w-4.5 h-4.5 text-[#5B6B60] absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.686 7-11a7 7 0 1 0-14 0c0 5.314 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        </div>
                        <button type="submit" class="btn-primary !rounded-xl sm:!rounded-2xl text-xs sm:text-sm !px-6 !py-3 shrink-0 cursor-pointer">
                            <span>Lacak Sekarang</span>
                            <span>→</span>
                        </button>
                    </div>

                    {{-- Saved Recent Buyer Codes (Populated Automatically From Device localStorage) --}}
                    <div id="recentBuyerTrackCodes" class="hidden pt-2.5 mt-2.5 border-t border-[#E0D8C8] flex-wrap items-center gap-1.5 text-[11px]">
                        <span class="font-bold text-[#5B6B60] mr-1">Kode terakhir Anda:</span>
                    </div>
                </form>
            @endif
        </div>
    </section>

    {{-- Result Area --}}
    <section class="py-5 sm:py-10 mood-atmosphere-home bg-organic-grain">
        <div class="max-w-6xl mx-auto px-4 sm:px-8 space-y-4 sm:space-y-6">
            @if($notFound)
                <div class="bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-6 sm:p-10 text-center space-y-3 shadow-sm">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-200 text-amber-700 mx-auto flex items-center justify-center text-xl">🔍</div>
                    <h2 class="font-display text-xl sm:text-2xl text-[#1A3524]">Kode <span class="font-mono">{{ $code }}</span> Tidak Ditemukan</h2>
                    <p class="text-xs sm:text-sm text-[#5B6B60] max-w-md mx-auto">
                        Pastikan penulisan kode pesanan sudah benar (cek pesan WhatsApp konfirmasi Anda), atau hubungi tim sales kami untuk bantuan.
                    </p>
                    <div class="pt-1 flex flex-wrap justify-center gap-2.5">
                        <a href="{{ route('tracking.index') }}" class="btn-outline text-xs !py-2.5 !px-5">Coba Kode Lain</a>
                        <a href="https://wa.me/{{ $waClean }}?text={{ rawurlencode('Halo PT Borneo Island, saya ingin menanyakan status pesanan dengan kode: ' . $code) }}" target="_blank" rel="noopener" class="btn-primary text-xs !py-2.5 !px-5">Tanya via WhatsApp →</a>
                    </div>
                </div>
            @elseif($inquiry)
                @php
                    $logsAsc = $inquiry->trackingLogs;
                    $logsDesc = $logsAsc->reverse()->values();
                    $latestLog = $logsDesc->first();
                    $effectiveStage = $inquiry->effective_tracking_stage;
                    $currentStep = $inquiry->tracking_step;
                    $isCancelled = $effectiveStage === 'dibatalkan';
                    $isCompleted = $effectiveStage === 'tiba';
                    $stagesMeta = \App\Models\Inquiry::trackingStages();
                    $progressPct = (int) ($stagesMeta[$effectiveStage]['progress'] ?? 25);

                    $currentLocationText = $latestLog?->location_name ?: $origin['label'];
                    $lastUpdatedText = $latestLog
                        ? ($latestLog->logged_at ?? $latestLog->created_at)->translatedFormat('d M Y, H:i')
                        : $inquiry->updated_at->translatedFormat('d M Y, H:i');

                    $buyerHeadline = match ($effectiveStage) {
                        'tiba' => 'Pesanan Anda Sudah Tiba & Selesai',
                        'transit' => 'Paket Sedang Transit Mendekati Lokasi Anda',
                        'dikirim' => 'Paket Sedang Dalam Perjalanan ke Alamat Anda',
                        'dikemas' => 'Pesanan Sedang Dikemas & Dicek Mutu Grade A',
                        'dibatalkan' => 'Pesanan Ini Telah Dibatalkan',
                        default => 'Pesanan Anda Telah Diterima di Gudang Kami',
                    };

                    $destLat = $inquiry->destination_lat;
                    $destLng = $inquiry->destination_lng;
                    if (($destLat === null || $destLng === null) && filled($inquiry->destination_city)) {
                        $fallback = \App\Models\Inquiry::resolveCityCoordinates($inquiry->destination_city);
                        if ($fallback) {
                            [$destLat, $destLng] = $fallback;
                        }
                    }

                    $mapPayload = [
                        'code' => $inquiry->inquiry_code,
                        'origin' => $origin,
                        'destination' => ($destLat !== null && $destLng !== null) ? [
                            'label' => $inquiry->destination_city ?: 'Alamat Tujuan Pembeli',
                            'lat' => (float) $destLat,
                            'lng' => (float) $destLng,
                        ] : null,
                        'checkpoints' => $logsAsc
                            ->filter(fn ($l) => $l->lat !== null && $l->lng !== null)
                            ->values()
                            ->map(fn ($l, $i) => [
                                'index' => $i,
                                'id' => $l->id,
                                'title' => $l->title,
                                'location' => $l->location_name ?: $l->title,
                                'description' => $l->description,
                                'stage' => $l->stage_label,
                                'time' => ($l->logged_at ?? $l->created_at)->translatedFormat('d M Y, H:i'),
                                'lat' => (float) $l->lat,
                                'lng' => (float) $l->lng,
                            ])->values(),
                    ];
                @endphp

                {{-- 1. HERO SPOTLIGHT: "DI MANA PAKET SAYA SEKARANG?" (Buyer-First Clarity!) --}}
                <div class="reveal bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] shadow-md overflow-hidden">
                    {{-- Live Current Location Highlight Strip --}}
                    <div class="p-4 sm:p-6 {{ $isCancelled ? 'bg-red-50 border-b border-red-200' : ($isCompleted ? 'bg-gradient-to-r from-emerald-950 via-[#1A3524] to-[#234A32] text-[#F7F5EE]' : 'bg-gradient-to-r from-[#13281B] via-[#1A3524] to-[#244A34] text-[#F7F5EE]') }}">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="space-y-2 min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-3 py-1 rounded-full {{ $isCancelled ? 'bg-red-100 text-red-700' : ($isCompleted ? 'bg-emerald-400/25 text-emerald-200 border border-emerald-300/35' : 'bg-[#DFC89F] text-[#13281B]') }}">
                                        <span>{{ $isCancelled ? '✕' : ($isCompleted ? '✓' : '●') }}</span>
                                        <span>{{ $inquiry->unified_status_label }}</span>
                                    </span>
                                    <span class="font-mono text-[11px] sm:text-xs font-bold px-2.5 py-1 rounded-full {{ $isCancelled ? 'bg-white text-red-900 border border-red-200' : 'bg-white/12 text-[#F7F5EE] border border-white/15' }}">
                                        {{ $inquiry->inquiry_code }}
                                    </span>
                                    @if(! $isCancelled)
                                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-white/10 text-[#DFC89F]">
                                            {{ $progressPct }}% selesai
                                        </span>
                                    @endif
                                </div>

                                <h2 class="font-display text-xl sm:text-3xl leading-snug {{ $isCancelled ? 'text-red-950' : 'text-white' }}">
                                    {{ $buyerHeadline }}
                                </h2>

                                {{-- Unmistakable Current Location Callout --}}
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs sm:text-sm {{ $isCancelled ? 'text-red-800' : 'text-[#F7F5EE]/90' }}">
                                    <span class="inline-flex items-center gap-1.5 font-semibold">
                                        <span aria-hidden="true">📍</span>
                                        <span>Posisi terkini:</span>
                                        <strong class="{{ $isCancelled ? 'text-red-950' : 'text-[#DFC89F]' }}">{{ $currentLocationText }}</strong>
                                    </span>
                                    <span class="inline-flex items-center gap-1 text-[11px] sm:text-xs {{ $isCancelled ? 'text-red-700' : 'text-[#F7F5EE]/70' }}">
                                        <span aria-hidden="true">🕒</span>
                                        <span>Diperbarui {{ $lastUpdatedText }}</span>
                                    </span>
                                </div>
                            </div>

                            {{-- Buyer Quick Actions: ETA + Copy + Refresh --}}
                            <div class="flex flex-row md:flex-col items-center md:items-end justify-between gap-2.5 shrink-0 pt-2 md:pt-0 border-t md:border-t-0 {{ $isCancelled ? 'border-red-200' : 'border-white/15' }}">
                                @if(! $isCancelled)
                                    <div class="text-left md:text-right">
                                        <div class="text-[10px] uppercase tracking-wider font-bold text-[#DFC89F]/85">Estimasi Tiba</div>
                                        <div class="text-sm sm:text-base font-bold text-white mt-0.5">{{ $inquiry->estimated_arrival ?: 'Sesuai jadwal kirim' }}</div>
                                    </div>
                                @endif
                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        id="copyTrackCodeBtn"
                                        data-copy-text="{{ $inquiry->inquiry_code }}"
                                        class="px-3 py-1.5 rounded-full text-[11px] font-bold transition cursor-pointer {{ $isCancelled ? 'bg-white text-red-900 border border-red-200 hover:bg-red-100' : 'bg-white/12 hover:bg-white/22 text-white border border-white/20' }}"
                                    >
                                        Salin Kode
                                    </button>
                                    <a
                                        href="{{ route('tracking.index', ['kode' => $inquiry->inquiry_code]) }}"
                                        class="px-3 py-1.5 rounded-full text-[11px] font-bold transition {{ $isCancelled ? 'bg-red-700 text-white hover:bg-red-800' : 'bg-[#DFC89F] hover:bg-white text-[#13281B]' }}"
                                    >
                                        ↻ Refresh
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 4-Step Connected Buyer Progress Track + Origin-to-Destination Route Visual --}}
                    <div class="p-4 sm:p-6 space-y-4">
                        @if($isCancelled)
                            <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-red-900 text-xs sm:text-sm flex items-start gap-3">
                                <span class="w-7 h-7 rounded-full bg-red-100 text-red-700 font-bold flex items-center justify-center shrink-0">✕</span>
                                <div>
                                    <div class="font-bold">Pesanan Dibatalkan</div>
                                    <p class="text-red-800/85 mt-0.5 leading-relaxed">
                                        {{ $inquiry->admin_notes ?: 'Pesanan ini telah dibatalkan. Silakan hubungi tim sales kami jika Anda ingin membuat pesanan baru.' }}
                                    </p>
                                </div>
                            </div>
                        @else
                            @php
                                $steps = [
                                    [1, '📦', 'Diterima', 'Pesanan tercatat'],
                                    [2, '🎁', 'Dikemas', 'Sortir & QC Grade A'],
                                    [3, '🚚', 'Dikirim', 'Dalam perjalanan'],
                                    [4, '✅', 'Tiba & Selesai', 'Diterima pembeli'],
                                ];
                                $trackFillWidth = match (true) {
                                    $currentStep >= 4 => 100,
                                    $currentStep === 3 => ($effectiveStage === 'transit' ? 82 : 67),
                                    $currentStep === 2 => 34,
                                    default => 8,
                                };
                            @endphp

                            {{-- Continuous Progress Bar + 4 Illustrated Steps --}}
                            <div class="space-y-3">
                                <div class="relative h-2 rounded-full bg-[#ECE5D8] overflow-hidden">
                                    <div
                                        class="h-full rounded-full transition-all duration-700 {{ $isCompleted ? 'bg-emerald-600' : 'bg-gradient-to-r from-[#1A3524] via-[#28603C] to-[#C99D44]' }}"
                                        style="width: {{ $trackFillWidth }}%;"
                                    ></div>
                                </div>

                                <div class="grid grid-cols-4 gap-1.5 sm:gap-4">
                                    @foreach($steps as [$num, $icon, $label, $sub])
                                        @php
                                            $done = $currentStep >= $num;
                                            $isCurrent = $currentStep === $num && ! $isCompleted;
                                        @endphp
                                        <div class="flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-2.5 p-2 sm:p-2.5 rounded-xl border transition {{ $isCurrent ? 'bg-[#FAF6EC] border-[#C99D44] shadow-xs' : ($done ? 'bg-[#F7F5EE]/80 border-[#E0D8C8]' : 'bg-white border-transparent opacity-60') }}">
                                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full text-xs sm:text-sm flex items-center justify-center shrink-0 {{ $done ? ($isCompleted ? 'bg-emerald-700 text-white' : 'bg-[#1A3524] text-[#DFC89F]') : 'bg-[#ECE5D8] text-[#5B6B60]' }} {{ $isCurrent ? 'ring-2 ring-[#DFC89F]' : '' }}">
                                                {{ $icon }}
                                            </span>
                                            <div class="min-w-0 leading-tight">
                                                <div class="text-[11px] sm:text-xs font-bold truncate {{ $done ? ($isCompleted ? 'text-emerald-800' : 'text-[#1A3524]') : 'text-[#5B6B60]' }}">
                                                    {{ $label }}
                                                </div>
                                                <div class="hidden sm:block text-[10px] text-[#5B6B60] truncate mt-0.5">{{ $sub }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Clear Route Visual Strip: Origin ---> Current ---> Destination --}}
                            <div class="rounded-2xl bg-[#F7F5EE] border border-[#E0D8C8] p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0 sm:max-w-[36%]">
                                    <span class="w-8 h-8 rounded-xl bg-[#1A3524] text-[#DFC89F] flex items-center justify-center text-sm shrink-0">🏭</span>
                                    <div class="min-w-0">
                                        <div class="text-[9.5px] font-bold uppercase tracking-wider text-[#5B6B60]">Dari Gudang</div>
                                        <div class="text-xs font-bold text-[#1A3524] truncate">{{ $origin['label'] }}</div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 flex-1 sm:px-2">
                                    <div class="h-0.5 flex-1 bg-[#1A3524]/35 rounded-full"></div>
                                    <span id="trackRemainingBadge" class="px-2.5 py-1 rounded-full bg-white border border-[#E0D8C8] text-[10.5px] font-bold text-[#1A3524] whitespace-nowrap shadow-xs">
                                        🚚 {{ $isCompleted ? 'Sampai di tujuan' : $inquiry->unified_status_label }}
                                    </span>
                                    <div class="h-0.5 flex-1 border-t-2 border-dashed border-[#C99D44]"></div>
                                </div>

                                <div class="flex items-center sm:flex-row-reverse gap-2.5 min-w-0 sm:max-w-[36%] sm:text-right">
                                    <span class="w-8 h-8 rounded-xl bg-[#DFC89F] text-[#1A3524] flex items-center justify-center text-sm shrink-0">🏠</span>
                                    <div class="min-w-0">
                                        <div class="text-[9.5px] font-bold uppercase tracking-wider text-[#5B6B60]">Tujuan Anda</div>
                                        <div class="text-xs font-bold text-[#1A3524] truncate">{{ $inquiry->destination_city ?: 'Menunggu konfirmasi alamat' }}</div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- 2. FRONT & CENTER: INTERACTIVE MAP + CLICKABLE JOURNEY TIMELINE --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6 items-start">
                    {{-- Left (First on Mobile!): Large Interactive Buyer Map --}}
                    <div id="trackMapStage" class="track-map-stage lg:col-span-7 bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] overflow-hidden shadow-md">
                        {{-- Map Header + One-Tap Focus Controls --}}
                        <div class="px-4 sm:px-5 py-3 border-b border-[#ECE5D8] flex flex-wrap items-center justify-between gap-2 bg-white">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#9A7120]">Peta Lokasi Paket</span>
                                    <span id="trackDistanceBadge" class="hidden px-2 py-0.5 rounded-full bg-[#FAF2E1] border border-[#DFC89F] text-[10px] font-bold text-[#7D5714]"></span>
                                </div>
                                <h3 class="font-display text-base sm:text-xl text-[#1A3524] leading-snug">Posisi Paket Terkini</h3>
                            </div>

                            {{-- Quick Map Focus Buttons --}}
                            <div class="flex flex-wrap items-center gap-1.5">
                                <button type="button" id="mapFocusCurrentBtn" class="px-2.5 py-1.5 rounded-full bg-[#1A3524] hover:bg-[#13281B] text-[#DFC89F] text-[10.5px] sm:text-[11px] font-bold transition cursor-pointer">
                                    🚚 Posisi Paket
                                </button>
                                <button type="button" id="mapFocusAllBtn" class="px-2.5 py-1.5 rounded-full bg-[#F7F5EE] hover:bg-[#ECE5D8] border border-[#E0D8C8] text-[#1A3524] text-[10.5px] sm:text-[11px] font-bold transition cursor-pointer">
                                    🗺️ Semua Rute
                                </button>
                                <button type="button" id="mapFocusDestBtn" class="hidden px-2.5 py-1.5 rounded-full bg-[#F7F5EE] hover:bg-[#ECE5D8] border border-[#E0D8C8] text-[#1A3524] text-[10.5px] sm:text-[11px] font-bold transition cursor-pointer">
                                    📍 Tujuan
                                </button>
                                <button type="button" id="mapFullscreenBtn" aria-label="Perbesar peta layar penuh" class="px-2.5 py-1.5 rounded-full bg-[#F7F5EE] hover:bg-[#1A3524] hover:text-white border border-[#E0D8C8] text-[#1A3524] text-[10.5px] sm:text-[11px] font-bold transition cursor-pointer">
                                    ⛶ Full
                                </button>
                            </div>
                        </div>

                        {{-- Map Canvas --}}
                        <div id="orderTrackingMap" data-map-payload='@json($mapPayload)' class="w-full h-[340px] sm:h-[450px] bg-[#ECE5D8]"></div>

                        {{-- Clear Buyer Map Legend --}}
                        <div class="px-4 sm:px-5 py-2.5 bg-[#F7F5EE] border-t border-[#ECE5D8] flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#5B6B60]">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-[#1A3524]">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#1A3524]"></span> Gudang Asal
                                </span>
                                <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-700">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#1F8A4C]"></span> Paket Sekarang
                                </span>
                                <span class="inline-flex items-center gap-1.5 font-semibold text-[#9A7120]">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#C99D44]"></span> Tujuan Anda
                                </span>
                            </div>
                            <span class="text-[10px]">Ketuk titik riwayat untuk fokus peta</span>
                        </div>
                    </div>

                    {{-- Right: Clickable Shipment Journey Timeline (Synced With Map!) --}}
                    <div class="lg:col-span-5 bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between gap-2 pb-2 border-b border-[#ECE5D8]">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#9A7120]">Riwayat Perjalanan</div>
                                <h3 class="font-display text-lg sm:text-xl text-[#1A3524]">Detail Checkpoint</h3>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-[#F7F5EE] border border-[#E0D8C8] text-[10.5px] font-bold text-[#1A3524]">
                                {{ $logsDesc->count() }} titik
                            </span>
                        </div>

                        @if($logsDesc->isNotEmpty())
                            <ol class="relative border-l-2 border-[#E0D8C8] ml-2.5 space-y-3 pb-1">
                                @foreach($logsDesc as $lIdx => $log)
                                    @php
                                        $hasCoords = $log->lat !== null && $log->lng !== null;
                                    @endphp
                                    <li class="pl-4 sm:pl-5 relative">
                                        <span class="absolute -left-[9px] top-3 w-4 h-4 rounded-full border-2 border-white shadow-xs {{ $lIdx === 0 ? 'bg-[#1F8A4C] ring-4 ring-emerald-100' : 'bg-[#1A3524]' }}"></span>
                                        <div
                                            @if($hasCoords)
                                                data-track-checkpoint
                                                data-lat="{{ (float) $log->lat }}"
                                                data-lng="{{ (float) $log->lng }}"
                                                data-cp-title="{{ $log->title }}"
                                                data-cp-loc="{{ $log->location_name ?: $log->title }}"
                                                data-cp-time="{{ ($log->logged_at ?? $log->created_at)->translatedFormat('d M Y, H:i') }}"
                                                role="button"
                                                tabindex="0"
                                            @endif
                                            class="rounded-2xl p-3 sm:p-3.5 border transition {{ $lIdx === 0 ? 'bg-emerald-50/75 border-emerald-200' : 'bg-[#F7F5EE]/65 border-[#ECE5D8]' }} {{ $hasCoords ? 'cursor-pointer hover:border-[#1A3524] hover:bg-white' : '' }}"
                                        >
                                            <div class="flex flex-wrap items-center justify-between gap-1.5">
                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider {{ $lIdx === 0 ? 'text-emerald-800' : 'text-[#9A7120]' }}">
                                                    @if($lIdx === 0)
                                                        <span class="px-1.5 py-0.5 rounded bg-emerald-700 text-white text-[9px]">Terbaru</span>
                                                    @endif
                                                    <span>{{ $log->stage_label }}</span>
                                                </span>
                                                <span class="text-[10px] font-medium text-[#5B6B60]">
                                                    {{ ($log->logged_at ?? $log->created_at)->translatedFormat('d M Y, H:i') }}
                                                </span>
                                            </div>
                                            <div class="text-xs sm:text-sm font-bold text-[#1A3524] mt-1">{{ $log->title }}</div>
                                            @if($log->location_name)
                                                <div class="text-[11px] font-semibold text-[#45564B] mt-0.5 flex items-center justify-between gap-2">
                                                    <span>📍 {{ $log->location_name }}</span>
                                                    @if($hasCoords)
                                                        <span class="text-[10px] font-bold text-[#1A3524] underline underline-offset-2 shrink-0">Lihat Peta</span>
                                                    @endif
                                                </div>
                                            @endif
                                            @if($log->description)
                                                <p class="text-[11px] sm:text-xs text-[#5B6B60] leading-relaxed mt-1">{{ $log->description }}</p>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <div class="p-4 rounded-2xl bg-[#F7F5EE] text-xs text-[#5B6B60]">
                                Pesanan terdaftar di <strong class="text-[#1A3524]">{{ $origin['label'] }}</strong> dan sedang menunggu pembaruan posisi pengiriman.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- 3. COMPACT ORDER & SHIPMENT DETAILS + 1-TAP BUYER HELP --}}
                <div class="bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-6 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#ECE5D8]">
                        <div class="flex items-center gap-3.5 min-w-0">
                            @if($inquiry->product?->main_image_url)
                                <img src="{{ $inquiry->product->main_image_url }}" alt="{{ $inquiry->product_name }}" class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl object-cover bg-[#ECE5D8] border border-[#E0D8C8] shrink-0">
                            @else
                                <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-[#1A3524] text-[#DFC89F] flex items-center justify-center text-xl shrink-0">📦</div>
                            @endif
                            <div class="min-w-0 space-y-0.5">
                                <div class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#9A7120]">Detail Pesanan Anda</div>
                                <h3 class="font-display text-lg sm:text-xl text-[#1A3524] truncate">{{ $inquiry->product_name }}</h3>
                                <p class="text-xs text-[#5B6B60]">
                                    {{ $inquiry->variant_label ?: 'Kemasan Standar' }} · {{ $inquiry->quantity }} unit
                                    @if($inquiry->estimated_total_kg)
                                        ({{ number_format($inquiry->estimated_total_kg, 0, ',', '.') }} kg)
                                    @endif
                                    · Penerima: <strong class="text-[#1A3524]">{{ $inquiry->masked_customer_name }}</strong>
                                </p>
                            </div>
                        </div>

                        <a
                            href="https://wa.me/{{ $waClean }}?text={{ rawurlencode('Halo Tim Sales PT Borneo Island, saya ingin menanyakan update pengiriman untuk kode pesanan: ' . $inquiry->inquiry_code . ' (' . $inquiry->product_name . ').') }}"
                            target="_blank"
                            rel="noopener"
                            class="btn-primary text-xs !py-2.5 !px-5 shrink-0 self-start sm:self-center"
                        >
                            <span>💬 Hubungi Sales via WhatsApp</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
                        <div class="p-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE] border border-[#ECE5D8]">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-[#5B6B60]">Tujuan</div>
                            <div class="font-bold text-[#1A3524] mt-0.5 truncate">{{ $inquiry->destination_city ?: 'Menunggu konfirmasi' }}</div>
                        </div>
                        <div class="p-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE] border border-[#ECE5D8]">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-[#5B6B60]">Ekspedisi / Kurir</div>
                            <div class="font-bold text-[#1A3524] mt-0.5 truncate">{{ $inquiry->courier_name ?: 'Armada PT Borneo Island' }}</div>
                        </div>
                        <div class="p-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE] border border-[#ECE5D8] flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-[#5B6B60]">No. Resi</div>
                                <div class="font-mono font-bold text-[#1A3524] mt-0.5 truncate">{{ $inquiry->tracking_number ?: '-' }}</div>
                            </div>
                            @if($inquiry->tracking_number)
                                <button type="button" data-copy-text="{{ $inquiry->tracking_number }}" class="copy-resi-btn px-2 py-1 rounded-lg bg-white border border-[#E0D8C8] text-[10px] font-bold text-[#1A3524] hover:bg-[#1A3524] hover:text-white transition cursor-pointer shrink-0">
                                    Salin
                                </button>
                            @endif
                        </div>
                        <div class="p-3 rounded-xl sm:rounded-2xl bg-[#F7F5EE] border border-[#ECE5D8]">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-[#5B6B60]">Estimasi Tiba</div>
                            <div class="font-bold text-[#1A3524] mt-0.5 truncate">{{ $inquiry->estimated_arrival ?: 'Sesuai jadwal kirim' }}</div>
                        </div>
                    </div>
                </div>
            @else
                {{-- Buyer-Friendly Empty State: 1-Click Demo Tracking Samples + Clear Visual Journey Guide --}}
                @if(!empty($sampleCodes) && $sampleCodes->isNotEmpty())
                    <div class="bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-6 shadow-sm space-y-3.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#9A7120]">Coba Lacak Langsung</span>
                                <h2 class="font-display text-lg sm:text-2xl text-[#1A3524]">Lihat Contoh Peta &amp; Status Pengiriman</h2>
                            </div>
                            <span class="text-[11px] text-[#5B6B60]">Klik salah satu kode di bawah untuk melihat tampilan peta</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-3.5">
                            @foreach($sampleCodes as $sample)
                                <a href="{{ route('tracking.index', ['kode' => $sample['code']]) }}" class="group card-lift rounded-2xl bg-[#F7F5EE] hover:bg-white border border-[#E0D8C8] hover:border-[#1A3524] p-3.5 sm:p-4 flex flex-col justify-between gap-2 transition">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-mono text-xs font-bold px-2.5 py-0.5 rounded-full bg-[#1A3524] text-[#DFC89F]">{{ $sample['code'] }}</span>
                                        <span class="text-[10.5px] font-bold text-emerald-800">{{ $sample['status'] }}</span>
                                    </div>
                                    <div class="space-y-0.5">
                                        <div class="text-xs sm:text-sm font-bold text-[#1A3524] truncate">{{ $sample['product'] }}</div>
                                        <div class="text-[11px] text-[#5B6B60] truncate">📍 Tujuan: {{ $sample['city'] }}</div>
                                    </div>
                                    <div class="text-[11px] font-bold text-[#9A7120] group-hover:text-[#1A3524] inline-flex items-center gap-1 pt-1">
                                        <span>Buka Peta Lacak</span>
                                        <span class="transition-transform group-hover:translate-x-1" aria-hidden="true">→</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Clear 4-Milestone Visual Buyer Explainer --}}
                <div class="bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-7 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#9A7120]">Cara Kerja Pelacakan Pembeli</span>
                            <h2 class="font-display text-lg sm:text-2xl text-[#1A3524] mt-0.5">4 Tahap Transparan dari Gudang ke Alamat Anda</h2>
                        </div>
                        <span class="text-[11px] font-semibold text-[#5B6B60]">Titik awal: {{ $origin['label'] }}</span>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
                        @foreach([
                            ['📦', '01 · Pesanan Diterima', 'Setiap order otomatis mendapat kode unik untuk dilacak kapan saja.'],
                            ['🎁', '02 · Dikemas & QC', 'Produk ditimbang, dicek mutu Grade A, dan dikemas kedap lembap.'],
                            ['🚚', '03 · Pantau di Peta', 'Lihat posisi truk, jalur yang dilalui, serta sisa jarak ke alamat Anda.'],
                            ['✅', '04 · Tiba & Selesai', 'Konfirmasi paket tiba lengkap dengan riwayat waktu tiap checkpoint.'],
                        ] as [$ico, $stepTitle, $stepDesc])
                            <div class="rounded-2xl bg-[#F7F5EE] border border-[#ECE5D8] p-3.5 sm:p-4 space-y-1.5">
                                <span class="w-9 h-9 rounded-xl bg-[#1A3524] text-[#DFC89F] inline-flex items-center justify-center text-base">{{ $ico }}</span>
                                <h3 class="font-display text-sm sm:text-base text-[#1A3524]">{{ $stepTitle }}</h3>
                                <p class="text-[11px] sm:text-xs text-[#5B6B60] leading-relaxed">{{ $stepDesc }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    @if($inquiry)
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    @endif
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const RECENT_KEY = 'borneo_recent_track_codes_v1';

            // 1. Save & Render Recent Buyer Tracking Codes (localStorage)
            const readRecentCodes = () => {
                try {
                    const list = JSON.parse(localStorage.getItem(RECENT_KEY) || '[]');
                    return Array.isArray(list) ? list.filter((c) => typeof c === 'string' && c.trim() !== '') : [];
                } catch {
                    return [];
                }
            };

            const saveRecentCode = (codeVal) => {
                const clean = String(codeVal || '').trim().toUpperCase();
                if (!clean) return;
                try {
                    const next = [clean, ...readRecentCodes().filter((c) => c !== clean)].slice(0, 5);
                    localStorage.setItem(RECENT_KEY, JSON.stringify(next));
                } catch {
                    // ignore storage errors
                }
            };

            const recentHost = document.getElementById('recentBuyerTrackCodes');
            if (recentHost) {
                const codes = readRecentCodes();
                if (codes.length > 0) {
                    recentHost.classList.remove('hidden');
                    recentHost.classList.add('flex');
                    codes.forEach((c) => {
                        const a = document.createElement('a');
                        a.href = `${window.location.pathname}?kode=${encodeURIComponent(c)}`;
                        a.className = 'px-2.5 py-1 rounded-full bg-white hover:bg-[#1A3524] text-[#1A3524] hover:text-[#DFC89F] border border-[#E0D8C8] font-mono font-bold transition';
                        a.textContent = c;
                        recentHost.appendChild(a);
                    });
                }
            }

            // 2. Copy Code & Copy Tracking Number Buttons
            document.querySelectorAll('#copyTrackCodeBtn, .copy-resi-btn').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const text = btn.dataset.copyText || '';
                    if (!text) return;
                    const original = btn.textContent;
                    try {
                        await navigator.clipboard.writeText(text);
                        btn.textContent = 'Tersalin ✓';
                        setTimeout(() => { btn.textContent = original; }, 1700);
                    } catch {
                        // ignore
                    }
                });
            });

            // 3. Interactive Buyer Map (Auto-Loads Leaflet if Needed via SPA)
            const mapEl = document.getElementById('orderTrackingMap');
            if (!mapEl) return;

            const payload = JSON.parse(mapEl.dataset.mapPayload || '{}');
            if (payload.code) saveRecentCode(payload.code);

            const ensureLeaflet = () => new Promise((resolve, reject) => {
                if (typeof window.L !== 'undefined') {
                    resolve(window.L);
                    return;
                }
                if (!document.querySelector('link[href*="leaflet@1.9.4"]')) {
                    const link = document.createElement('link');
                    link.rel = 'stylesheet';
                    link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                    link.crossOrigin = '';
                    document.head.appendChild(link);
                }
                const existingScript = document.querySelector('script[src*="leaflet@1.9.4"]');
                if (existingScript) {
                    existingScript.addEventListener('load', () => resolve(window.L), { once: true });
                    existingScript.addEventListener('error', reject, { once: true });
                    return;
                }
                const script = document.createElement('script');
                script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                script.crossOrigin = '';
                script.onload = () => resolve(window.L);
                script.onerror = reject;
                document.head.appendChild(script);
            });

            ensureLeaflet().then((L) => {
                if (!L || !document.body.contains(mapEl)) return;

                const origin = payload.origin;
                const dest = payload.destination;
                const checkpoints = payload.checkpoints || [];

                const latest = checkpoints.length > 0 ? checkpoints[checkpoints.length - 1] : null;
                const currentPoint = latest ? [latest.lat, latest.lng] : [origin.lat, origin.lng];

                const map = L.map(mapEl, {
                    scrollWheelZoom: false,
                    attributionControl: true,
                }).setView(currentPoint, 8);

                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>',
                }).addTo(map);

                const makeLabeledIcon = (pinCls, tagCls, emoji, label, pinSize = 34) => L.divIcon({
                    className: '',
                    html: `<div class="track-pin-wrap"><div class="track-pin ${pinCls}">${emoji}</div><span class="track-pin-tag ${tagCls}">${label}</span></div>`,
                    iconSize: [96, pinSize + 24],
                    iconAnchor: [48, pinSize / 2],
                    popupAnchor: [0, -(pinSize / 2) - 4],
                });

                const calcKm = (aLat, aLng, bLat, bLng) => {
                    const toRad = (deg) => (deg * Math.PI) / 180;
                    const dLat = toRad(bLat - aLat);
                    const dLng = toRad(bLng - aLng);
                    const h = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(aLat)) * Math.cos(toRad(bLat)) * Math.sin(dLng / 2) ** 2;
                    return Math.round(6371 * 2 * Math.atan2(Math.sqrt(h), Math.sqrt(1 - h)));
                };

                const boundsPoints = [[origin.lat, origin.lng]];

                // Origin Warehouse Marker
                L.marker([origin.lat, origin.lng], {
                    icon: makeLabeledIcon('track-pin-origin', 'track-pin-tag-origin', '🏭', 'Gudang Asal', 34),
                }).addTo(map).bindPopup(`<strong>Titik Awal (Gudang)</strong><br>${origin.label}`);

                // Traveled Route Points (Origin -> Checkpoints)
                const traveledPoints = [[origin.lat, origin.lng]];
                const cpMarkers = [];
                checkpoints.forEach((cp, idx) => {
                    const pt = [cp.lat, cp.lng];
                    traveledPoints.push(pt);
                    boundsPoints.push(pt);
                    if (idx < checkpoints.length - 1) {
                        const cm = L.circleMarker(pt, {
                            radius: 6,
                            color: '#1A3524',
                            fillColor: '#DFC89F',
                            fillOpacity: 1,
                            weight: 2.5,
                        }).addTo(map).bindPopup(`<strong>${cp.title}</strong><br>${cp.location}<br><small>${cp.time}</small>`);
                        cpMarkers.push({ lat: cp.lat, lng: cp.lng, marker: cm });
                    }
                });

                if (traveledPoints.length > 1) {
                    // Subtle emerald halo underneath main route line
                    L.polyline(traveledPoints, {
                        color: '#1F8A4C',
                        weight: 9,
                        opacity: 0.18,
                    }).addTo(map);
                    L.polyline(traveledPoints, {
                        color: '#1A3524',
                        weight: 4.5,
                        opacity: 0.95,
                    }).addTo(map);
                }

                let destMarker = null;
                let destPt = null;

                // Destination Marker + Remaining Dashed Line + Total & Remaining Distance
                if (dest && typeof dest.lat === 'number' && typeof dest.lng === 'number') {
                    destPt = [dest.lat, dest.lng];
                    boundsPoints.push(destPt);

                    destMarker = L.marker(destPt, {
                        icon: makeLabeledIcon('track-pin-dest', 'track-pin-tag-dest', '🏠', 'Tujuan Anda', 34),
                    }).addTo(map).bindPopup(`<strong>Tujuan Pengiriman</strong><br>${dest.label}`);

                    const distRemainingDeg = Math.hypot(currentPoint[0] - destPt[0], currentPoint[1] - destPt[1]);
                    const remKm = calcKm(currentPoint[0], currentPoint[1], dest.lat, dest.lng);
                    const totalKm = calcKm(origin.lat, origin.lng, dest.lat, dest.lng);

                    if (distRemainingDeg > 0.002) {
                        L.polyline([currentPoint, destPt], {
                            color: '#C99D44',
                            weight: 3.5,
                            dashArray: '8 8',
                            opacity: 0.95,
                        }).addTo(map);
                    }

                    const badgeEl = document.getElementById('trackDistanceBadge');
                    if (badgeEl && totalKm > 0) {
                        badgeEl.textContent = `~${totalKm.toLocaleString('id-ID')} km · Asal → Tujuan`;
                        badgeEl.classList.remove('hidden');
                    }

                    const remBadge = document.getElementById('trackRemainingBadge');
                    if (remBadge && remKm > 0 && distRemainingDeg > 0.002) {
                        remBadge.textContent = `🚚 Sisa ±${remKm.toLocaleString('id-ID')} km ke tujuan`;
                    }

                    document.getElementById('mapFocusDestBtn')?.classList.remove('hidden');
                }

                // Current Package Position Marker (Pulsing + Labeled!)
                const curMarker = L.marker(currentPoint, {
                    icon: makeLabeledIcon('track-pin-current', 'track-pin-tag-current', '🚚', 'Paket Sekarang', 42),
                    zIndexOffset: 600,
                }).addTo(map);

                const curPopup = latest
                    ? `<strong>${latest.stage}: ${latest.title}</strong><br>${latest.location}<br><small>${latest.time}</small>`
                    : `<strong>Posisi Terkini</strong><br>${origin.label}`;
                curMarker.bindPopup(curPopup).openPopup();

                const fitAllRoute = (animate = true) => {
                    if (boundsPoints.length > 1) {
                        map.fitBounds(boundsPoints, { padding: [54, 54], maxZoom: 13, animate });
                    } else {
                        map.setView(currentPoint, 12, { animate });
                    }
                };

                fitAllRoute(false);

                // Quick Focus Buttons
                document.getElementById('mapFocusCurrentBtn')?.addEventListener('click', () => {
                    map.flyTo(currentPoint, 12, { duration: 0.7 });
                    curMarker.openPopup();
                });

                document.getElementById('mapFocusAllBtn')?.addEventListener('click', () => {
                    fitAllRoute(true);
                });

                document.getElementById('mapFocusDestBtn')?.addEventListener('click', () => {
                    if (!destPt || !destMarker) return;
                    map.flyTo(destPt, 12, { duration: 0.7 });
                    destMarker.openPopup();
                });

                // Fullscreen Map Toggle
                const mapStage = document.getElementById('trackMapStage');
                const fsBtn = document.getElementById('mapFullscreenBtn');
                const setMapFullscreen = (open) => {
                    if (!mapStage || !fsBtn) return;
                    mapStage.classList.toggle('is-map-fullscreen', open);
                    document.body.style.overflow = open ? 'hidden' : '';
                    fsBtn.textContent = open ? '✕ Tutup Full' : '⛶ Full';
                    setTimeout(() => map.invalidateSize(), 120);
                };

                fsBtn?.addEventListener('click', () => {
                    setMapFullscreen(!mapStage?.classList.contains('is-map-fullscreen'));
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && mapStage?.classList.contains('is-map-fullscreen')) {
                        setMapFullscreen(false);
                    }
                });

                // Interactive Timeline Click -> Smoothly Fly Map to Clicked Checkpoint!
                const checkpointCards = Array.from(document.querySelectorAll('[data-track-checkpoint]'));
                checkpointCards.forEach((card) => {
                    const focusCheckpoint = () => {
                        const lat = parseFloat(card.dataset.lat || '');
                        const lng = parseFloat(card.dataset.lng || '');
                        if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;

                        checkpointCards.forEach((c) => c.classList.remove('ring-2', 'ring-[#1A3524]'));
                        card.classList.add('ring-2', 'ring-[#1A3524]');

                        if (window.innerWidth < 1024) {
                            mapStage?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }

                        map.flyTo([lat, lng], 12, { duration: 0.75 });
                        const isCur = Math.abs(lat - currentPoint[0]) < 0.0001 && Math.abs(lng - currentPoint[1]) < 0.0001;
                        if (isCur) {
                            curMarker.openPopup();
                        } else {
                            const match = cpMarkers.find((m) => Math.abs(m.lat - lat) < 0.0001 && Math.abs(m.lng - lng) < 0.0001);
                            if (match) {
                                match.marker.openPopup();
                            } else {
                                L.popup()
                                    .setLatLng([lat, lng])
                                    .setContent(`<strong>${card.dataset.cpTitle || ''}</strong><br>${card.dataset.cpLoc || ''}<br><small>${card.dataset.cpTime || ''}</small>`)
                                    .openOn(map);
                            }
                        }
                    };

                    card.addEventListener('click', focusCheckpoint);
                    card.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            focusCheckpoint();
                        }
                    });
                });
            }).catch(() => {});
        });
    </script>
@endpush

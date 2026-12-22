@extends('layouts.admin')

@section('title', 'Pesanan Masuk')
@section('page_title', 'Pesanan Masuk')
@section('page_subtitle', 'Kelola seluruh pesanan langsung produk yang masuk dari website.')

@section('content')
    {{-- Filters --}}
    <form method="GET" class="bg-white rounded-2xl border border-[#E0D8C8] p-4 flex flex-wrap items-center gap-3">
        <select name="status" class="px-3.5 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-bold text-[#1A3524]">
            <option value="all" @selected($status === 'all')>Semua Status</option>
            <option value="diterima" @selected(in_array($status, ['diterima', 'baru']))>1. Pesanan Diterima</option>
            <option value="penawaran_terkirim" @selected($status === 'penawaran_terkirim')>Penawaran Terkirim</option>
            <option value="dikemas" @selected($status === 'dikemas')>2. Sedang Dikemas</option>
            <option value="dikirim" @selected($status === 'dikirim')>3. Dalam Pengiriman</option>
            <option value="tiba" @selected(in_array($status, ['tiba', 'selesai']))>4. Tiba &amp; Selesai</option>
            <option value="dibatalkan" @selected($status === 'dibatalkan')>Dibatalkan</option>
        </select>
        <select name="type" class="px-3.5 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-bold text-[#1A3524]">
            <option value="all" @selected($type === 'all')>Semua Jenis</option>
            <option value="pesanan" @selected($type === 'pesanan')>Pesanan Langsung</option>
            <option value="penawaran" @selected($type === 'penawaran')>Minta Penawaran</option>
            <option value="sampel" @selected($type === 'sampel')>Minta Sampel</option>
            <option value="pertanyaan" @selected($type === 'pertanyaan')>Pertanyaan</option>
        </select>
        <button type="submit" class="btn-primary !py-2 !px-5 text-xs cursor-pointer">Terapkan</button>
        @if($status !== 'all' || $type !== 'all')
            <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-bold text-[#5B6B60] underline">Reset</a>
        @endif
    </form>

    <div class="space-y-4">
        @forelse($inquiries as $inq)
            <article class="bg-white rounded-3xl border border-[#E0D8C8] p-5 sm:p-6 space-y-4 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#ECE5D8] pb-4">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-xs font-bold px-2.5 py-1 rounded-lg bg-[#ECE5D8] text-[#1A3524]">{{ $inq->inquiry_code }}</span>
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-[#DFC89F]/50 text-[#1A3524]">{{ $inq->type_label }}</span>
                            <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $inq->unified_status_badge_class }}">
                                ● {{ $inq->unified_status_label }}
                            </span>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[#1A3524]/8 text-[#1A3524]">
                                📍 {{ $inq->tracking_logs_count ?? 0 }} titik lacak
                            </span>
                            <span class="text-xs text-[#5B6B60]">{{ $inq->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                        <h3 class="font-display text-2xl text-[#1A3524]">
                            {{ $inq->customer_name }}
                            @if($inq->company_name)
                                <span class="font-sans text-sm font-semibold text-[#5B6B60]">— {{ $inq->company_name }}</span>
                            @endif
                        </h3>
                        <div class="text-xs text-[#5B6B60] flex flex-wrap gap-x-4 gap-y-1">
                            <span>📞 {{ $inq->contact }}</span>
                            @if($inq->email)<span>✉️ {{ $inq->email }}</span>@endif
                            @if($inq->destination_city)<span>📍 Tujuan: {{ $inq->destination_city }}</span>@endif
                            @if($inq->usage_sector)<span>🌾 Sektor: {{ $inq->usage_sector }}</span>@endif
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.inquiries.tracking', $inq) }}" class="px-4 py-2 rounded-full bg-[#1A3524] hover:bg-[#13281B] text-[#DFC89F] text-xs font-bold transition">
                            📍 Kelola Tracking &amp; Peta
                        </a>
                        <a href="{{ route('tracking.index', ['kode' => $inq->inquiry_code]) }}" target="_blank" rel="noopener" class="px-3.5 py-2 rounded-full bg-[#ECE5D8] hover:bg-[#DFC89F] text-[#1A3524] text-xs font-bold transition">
                            Lihat Lacak ↗
                        </a>
                        @if($inq->whatsapp_reply_url)
                            <a href="{{ $inq->whatsapp_reply_url }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                💬 WhatsApp
                            </a>
                        @endif
                        <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST" onsubmit="return confirm('Hapus data {{ $inq->inquiry_code }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-2 rounded-full text-xs font-semibold text-red-700 hover:bg-red-50 cursor-pointer">Hapus</button>
                        </form>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    <div class="lg:col-span-6 bg-[#F7F5EE] rounded-2xl p-4 space-y-1.5 text-xs sm:text-sm">
                        <div class="font-bold text-[#1A3524]">{{ $inq->product_name }}</div>
                        <div class="text-[#5B6B60]">
                            Varian: <strong class="text-[#1A3524]">{{ $inq->variant_label ?: 'Standar' }}</strong> ·
                            Jumlah: <strong class="text-[#1A3524]">{{ $inq->quantity }}</strong>
                            @if($inq->estimated_total_kg)
                                · Total berat: <strong class="text-[#1A3524]">{{ number_format($inq->estimated_total_kg, 0, ',', '.') }} kg</strong>
                            @endif
                        </div>
                        @if($inq->notes)
                            <p class="pt-2 border-t border-[#E0D8C8] text-[#45564B] leading-relaxed">“{{ $inq->notes }}”</p>
                        @endif
                    </div>

                    <form action="{{ route('admin.inquiries.update', $inq) }}" method="POST" class="lg:col-span-6 flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                        @csrf
                        @method('PATCH')
                        <div class="flex-1 space-y-2">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Status Pesanan &amp; Lacak</label>
                                    <select name="status" class="w-full px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs font-bold text-[#1A3524]">
                                        @foreach(\App\Models\Inquiry::adminStatusOptions() as $k => $v)
                                            <option value="{{ $k }}" @selected($inq->unified_status_key === $k)>{{ $v }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#1A3524] mb-1">Catatan Tim Sales</label>
                                    <input type="text" name="admin_notes" value="{{ $inq->admin_notes }}" placeholder="Catatan tindak lanjut..." class="w-full px-3 py-2 rounded-xl bg-[#F7F5EE] border border-[#E0D8C8] text-xs">
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn-primary !py-2.5 !px-5 text-xs shrink-0 cursor-pointer">Simpan</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="bg-white rounded-3xl border border-[#E0D8C8] p-12 text-center text-sm text-[#5B6B60]">
                Belum ada permintaan penawaran dengan filter ini.
            </div>
        @endforelse

        <div>{{ $inquiries->links() }}</div>
    </div>
@endsection


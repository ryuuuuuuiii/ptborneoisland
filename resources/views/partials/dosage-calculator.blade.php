@php
    $calcId = $calcId ?? 'dosageCalc';
    $calcProductSlug = $calcProductSlug ?? 'bubuk-cangkang-kerang';
    $calcProductUrl = route('product.show', $calcProductSlug);
@endphp

<div id="{{ $calcId }}" data-dosage-calc data-product-url="{{ $calcProductUrl }}" class="bg-white rounded-2xl sm:rounded-3xl border border-[#E0D8C8] p-4 sm:p-8 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pb-4 sm:pb-6 border-b border-[#E0D8C8]">
        <div>
            <span class="inline-block text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] text-[#9A7120] mb-0.5 sm:mb-1">Alat Hitung Cepat</span>
            <h3 class="font-display text-xl sm:text-3xl text-[#1A3524]">Kalkulator Kebutuhan Pengapuran</h3>
            <p class="hidden sm:block text-sm text-[#5B6B60] mt-1">Hitung estimasi bubuk cangkang kerang & jumlah karung sesuai luas lahan Anda.</p>
        </div>
        <div class="inline-flex rounded-full bg-[#ECE5D8] p-1 text-[11px] sm:text-xs font-semibold shrink-0 self-start sm:self-auto">
            <button type="button" data-unit="ha" class="px-3 sm:px-3.5 py-1.5 rounded-full bg-[#1A3524] text-[#F7F5EE] transition">Hektar (ha)</button>
            <button type="button" data-unit="m2" class="px-3 sm:px-3.5 py-1.5 rounded-full text-[#1A3524] transition">Meter² (m²)</button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6 pt-4 sm:pt-6 items-center">
        <div class="lg:col-span-7 space-y-4 sm:space-y-5">
            <div>
                <div class="flex items-center justify-between text-xs sm:text-sm mb-2">
                    <label class="font-semibold text-[#1A3524]">Luas Lahan</label>
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <input type="number" data-area-input value="1" min="0.1" step="0.1" class="w-20 sm:w-24 text-right font-bold text-[#1A3524] bg-[#F7F5EE] border border-[#E0D8C8] rounded-xl px-2.5 sm:px-3 py-1.5 text-sm focus:outline-none focus:border-[#1A3524]">
                        <span data-unit-label class="text-xs font-bold text-[#5B6B60] w-7 sm:w-8">ha</span>
                    </div>
                </div>
                <input type="range" data-area-range min="0.5" max="20" step="0.5" value="1" class="w-full accent-[#1A3524] cursor-pointer">
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-semibold text-[#1A3524] mb-1.5 sm:mb-2">Kondisi Keasaman Tanah (pH)</label>
                <div class="grid grid-cols-3 gap-1.5 sm:gap-2.5">
                    <button type="button" data-ph-rate="1000" class="text-left p-2.5 sm:p-3 rounded-xl sm:rounded-2xl border border-[#E0D8C8] hover:border-[#1A3524] transition">
                        <div class="text-[11px] sm:text-xs font-bold text-[#1A3524] leading-tight">Agak Asam</div>
                        <div class="text-[10px] sm:text-[11px] text-[#5B6B60] mt-0.5">pH 5,5–6 · 1t/ha</div>
                    </button>
                    <button type="button" data-ph-rate="1500" class="text-left p-2.5 sm:p-3 rounded-xl sm:rounded-2xl border-2 border-[#1A3524] bg-[#F7F5EE] transition">
                        <div class="text-[11px] sm:text-xs font-bold text-[#1A3524] leading-tight">Asam Sedang</div>
                        <div class="text-[10px] sm:text-[11px] text-[#5B6B60] mt-0.5">pH 4,8–5,5 · 1,5t</div>
                    </button>
                    <button type="button" data-ph-rate="2200" class="text-left p-2.5 sm:p-3 rounded-xl sm:rounded-2xl border border-[#E0D8C8] hover:border-[#1A3524] transition">
                        <div class="text-[11px] sm:text-xs font-bold text-[#1A3524] leading-tight">Sangat Asam</div>
                        <div class="text-[10px] sm:text-[11px] text-[#5B6B60] mt-0.5">pH &lt; 4,8 · 2,2t</div>
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-semibold text-[#1A3524] mb-1.5 sm:mb-2">Ukuran Kemasan</label>
                <div class="grid grid-cols-3 sm:flex sm:flex-wrap gap-1.5 sm:gap-2">
                    <button type="button" data-pack-kg="25" data-pack-name="karung 25 kg" class="px-2.5 sm:px-4 py-2 rounded-full text-[11px] sm:text-xs font-bold bg-[#1A3524] text-[#F7F5EE] transition text-center">Karung 25 kg</button>
                    <button type="button" data-pack-kg="50" data-pack-name="karung 50 kg" class="px-2.5 sm:px-4 py-2 rounded-full text-[11px] sm:text-xs font-bold bg-[#ECE5D8] text-[#1A3524] hover:bg-[#DFC89F] transition text-center">Karung 50 kg</button>
                    <button type="button" data-pack-kg="1000" data-pack-name="Jumbo Bag 1 Ton" class="px-2.5 sm:px-4 py-2 rounded-full text-[11px] sm:text-xs font-bold bg-[#ECE5D8] text-[#1A3524] hover:bg-[#DFC89F] transition text-center">Jumbo 1 Ton</button>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 bg-[#1A3524] text-[#F7F5EE] rounded-2xl sm:rounded-3xl p-4 sm:p-6 space-y-3.5 sm:space-y-5">
            <div class="flex items-end justify-between gap-3 sm:block">
                <div>
                    <div class="text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.14em] text-[#DFC89F]">Estimasi Kebutuhan</div>
                    <div class="mt-1 sm:mt-2 flex items-baseline gap-1.5 sm:gap-2">
                        <span data-out-kg class="font-display text-3xl sm:text-5xl text-white font-semibold">1.500</span>
                        <span class="text-xs sm:text-sm text-[#DFC89F] font-semibold">kg</span>
                    </div>
                </div>
                <div class="text-right sm:hidden">
                    <div class="text-[10px] text-[#F7F5EE]/70">Jumlah Kemasan</div>
                    <div data-out-packs-mobile class="text-sm font-bold text-[#DFC89F]">60 karung 25 kg</div>
                </div>
                <p data-out-ton class="hidden sm:block text-xs text-[#F7F5EE]/70 mt-1">Setara 1,50 ton bubuk cangkang kerang alami</p>
            </div>

            <div class="hidden sm:flex border-t border-white/15 pt-4 items-center justify-between">
                <span class="text-xs text-[#F7F5EE]/75">Perkiraan Jumlah Kemasan</span>
                <span data-out-packs class="text-base font-bold text-[#DFC89F]">60 karung 25 kg</span>
            </div>

            <a data-out-cta href="{{ $calcProductUrl }}?qty=60&pack_kg=25#pesan-produk" class="btn-sand w-full text-xs sm:text-sm !py-2.5 sm:!py-3">
                <span>Pesan Sesuai Hitungan</span>
                <span>→</span>
            </a>
            <p class="text-[10px] sm:text-[11px] text-[#F7F5EE]/60 leading-snug">
                *Estimasi panduan awal; sesuaikan dengan hasil uji pH tanah Anda.
            </p>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-dosage-calc]').forEach((calc) => {
        let unit = 'ha';
        let ratePerHa = 1500;
        let packKg = 25;
        let packName = 'karung 25 kg';

        const areaInput = calc.querySelector('[data-area-input]');
        const areaRange = calc.querySelector('[data-area-range]');
        const unitLabel = calc.querySelector('[data-unit-label]');
        const outKg = calc.querySelector('[data-out-kg]');
        const outTon = calc.querySelector('[data-out-ton]');
        const outPacks = calc.querySelector('[data-out-packs]');
        const outPacksMobile = calc.querySelector('[data-out-packs-mobile]');
        const outCta = calc.querySelector('[data-out-cta]');
        const productUrl = calc.dataset.productUrl;

        const recalc = () => {
            const rawArea = Math.max(0.01, parseFloat(areaInput.value || '1'));
            const areaHa = unit === 'ha' ? rawArea : rawArea / 10000;
            const totalKg = Math.max(1, Math.round(areaHa * ratePerHa));
            const packs = Math.max(1, Math.ceil(totalKg / packKg));

            outKg.textContent = totalKg.toLocaleString('id-ID');
            if (outTon) outTon.textContent = `Setara ${(totalKg / 1000).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} ton bubuk cangkang kerang alami`;
            const packLabel = `${packs.toLocaleString('id-ID')} ${packName}`;
            if (outPacks) outPacks.textContent = packLabel;
            if (outPacksMobile) outPacksMobile.textContent = packLabel;
            outCta.href = `${productUrl}?qty=${packs}&pack_kg=${packKg}#pesan-produk`;
        };

        calc.querySelectorAll('[data-unit]').forEach((btn) => {
            btn.addEventListener('click', () => {
                unit = btn.dataset.unit;
                calc.querySelectorAll('[data-unit]').forEach((b) => {
                    b.className = b === btn
                        ? 'px-3 sm:px-3.5 py-1.5 rounded-full bg-[#1A3524] text-[#F7F5EE] transition'
                        : 'px-3 sm:px-3.5 py-1.5 rounded-full text-[#1A3524] transition';
                });
                unitLabel.textContent = unit;
                if (unit === 'ha') {
                    areaRange.min = 0.5; areaRange.max = 20; areaRange.step = 0.5;
                    areaInput.value = 1; areaRange.value = 1; areaInput.step = 0.1;
                } else {
                    areaRange.min = 100; areaRange.max = 10000; areaRange.step = 100;
                    areaInput.value = 1000; areaRange.value = 1000; areaInput.step = 50;
                }
                recalc();
            });
        });

        calc.querySelectorAll('[data-ph-rate]').forEach((btn) => {
            btn.addEventListener('click', () => {
                ratePerHa = parseInt(btn.dataset.phRate, 10);
                calc.querySelectorAll('[data-ph-rate]').forEach((b) => {
                    b.className = b === btn
                        ? 'text-left p-2.5 sm:p-3 rounded-xl sm:rounded-2xl border-2 border-[#1A3524] bg-[#F7F5EE] transition'
                        : 'text-left p-2.5 sm:p-3 rounded-xl sm:rounded-2xl border border-[#E0D8C8] hover:border-[#1A3524] transition';
                });
                recalc();
            });
        });

        calc.querySelectorAll('[data-pack-kg]').forEach((btn) => {
            btn.addEventListener('click', () => {
                packKg = parseInt(btn.dataset.packKg, 10);
                packName = btn.dataset.packName;
                calc.querySelectorAll('[data-pack-kg]').forEach((b) => {
                    b.className = b === btn
                        ? 'px-2.5 sm:px-4 py-2 rounded-full text-[11px] sm:text-xs font-bold bg-[#1A3524] text-[#F7F5EE] transition text-center'
                        : 'px-2.5 sm:px-4 py-2 rounded-full text-[11px] sm:text-xs font-bold bg-[#ECE5D8] text-[#1A3524] hover:bg-[#DFC89F] transition text-center';
                });
                recalc();
            });
        });

        areaRange.addEventListener('input', () => { areaInput.value = areaRange.value; recalc(); });
        areaInput.addEventListener('input', () => { areaRange.value = areaInput.value; recalc(); });
        recalc();
    });
});
</script>
@endpush
@endonce


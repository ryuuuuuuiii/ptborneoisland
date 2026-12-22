<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\TutorialVideo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $data = Cache::remember('home_page_data', 180, function () {
            $products = Product::query()
                ->with(['variants', 'images'])
                ->whereIn('status', ['active', 'coming_soon'])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $flagship = $products->firstWhere('status', 'active') ?? $products->first();

            $featuredVideos = TutorialVideo::query()
                ->with('product')
                ->where('is_active', true)
                ->orderByDesc('is_featured')
                ->orderBy('sort_order')
                ->get();

            $reviews = Review::query()
                ->where('is_approved', true)
                ->orderByDesc('is_featured')
                ->latest()
                ->take(4)
                ->get();

            $reviewAgg = Review::query()
                ->where('is_approved', true)
                ->selectRaw('COUNT(*) as cnt, AVG(rating) as avg_rating')
                ->first();

            $reviewStats = [
                'count' => (int) ($reviewAgg->cnt ?? 0),
                'average' => round((float) ($reviewAgg->avg_rating ?? 5.0), 1),
            ];

            return compact('products', 'flagship', 'featuredVideos', 'reviews', 'reviewStats');
        });

        return view('pages.home', $data);
    }

    public function catalog(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', 'all'));
        $sector = trim((string) $request->query('sektor', ''));

        if ($search === '' && $status === 'all' && $sector === '') {
            $cached = Cache::remember('catalog_base_data', 180, function () {
                $products = Product::query()
                    ->with(['variants', 'images'])
                    ->whereIn('status', ['active', 'coming_soon'])
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get();

                $videos = TutorialVideo::query()
                    ->with('product')
                    ->where('is_active', true)
                    ->orderByDesc('is_featured')
                    ->orderBy('sort_order')
                    ->get();

                return compact('products', 'videos');
            });

            return view('pages.catalog', [
                'products' => $cached['products'],
                'videos' => $cached['videos'],
                'search' => $search,
                'status' => $status,
                'sector' => $sector,
            ]);
        }

        $query = Product::query()
            ->with(['variants', 'images'])
            ->whereIn('status', ['active', 'coming_soon'])
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($status !== 'all' && in_array($status, ['active', 'coming_soon'], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('tagline', 'like', "%{$search}%")
                    ->orWhere('composition', 'like', "%{$search}%")
                    ->orWhere('grain_options', 'like', "%{$search}%")
                    ->orWhereHas('variants', function ($vq) use ($search) {
                        $vq->where('name', 'like', "%{$search}%")
                            ->orWhere('size_label', 'like', "%{$search}%")
                            ->orWhere('grain_type', 'like', "%{$search}%");
                    });
            });
        }

        $products = $query->get();

        if ($sector !== '') {
            $sectorLower = mb_strtolower($sector);
            $products = $products->filter(function (Product $product) use ($sectorLower) {
                foreach ($product->applications ?? [] as $app) {
                    if (str_contains(mb_strtolower($app['sector'] ?? ''), $sectorLower)) {
                        return true;
                    }
                }

                return false;
            })->values();
        }

        $videos = TutorialVideo::query()
            ->with('product')
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->get();

        return view('pages.catalog', compact('products', 'videos', 'search', 'status', 'sector'));
    }

    public function productDetail(Request $request, Product $product): View
    {
        abort_if($product->status === 'draft' && ! auth()->check(), 404);

        $product->load(['variants', 'images', 'videos', 'reviews']);

        $otherProducts = Product::query()
            ->with('variants')
            ->whereIn('status', ['active', 'coming_soon'])
            ->where('id', '!=', $product->id)
            ->orderBy('sort_order')
            ->get();

        $allVideos = $product->videos->isNotEmpty()
            ? $product->videos
            : TutorialVideo::query()->where('is_active', true)->orderByDesc('is_featured')->orderBy('sort_order')->get();

        $selectedVariantId = $request->query('varian');
        if (! $selectedVariantId && $request->filled('pack_kg')) {
            $packKg = (int) $request->query('pack_kg');
            $matchedVariant = $product->variants->first(fn ($v) => (int) round((float) $v->weight_kg) === $packKg);
            $selectedVariantId = $matchedVariant?->id;
        }
        $prefillQty = $request->filled('qty') ? max(1, (int) $request->query('qty')) : null;

        return view('pages.product-detail', compact(
            'product',
            'otherProducts',
            'allVideos',
            'selectedVariantId',
            'prefillQty'
        ));
    }

    public function reviews(): View
    {
        $data = Cache::remember('reviews_page_data', 180, function () {
            $products = Product::query()
                ->whereIn('status', ['active', 'coming_soon'])
                ->orderBy('sort_order')
                ->get(['id', 'name', 'slug']);

            $reviews = Review::query()
                ->with('product:id,name,slug')
                ->where('is_approved', true)
                ->latest()
                ->get();

            $reviewStats = [
                'count' => $reviews->count(),
                'average' => $reviews->count() > 0 ? round((float) $reviews->avg('rating'), 1) : 5.0,
            ];

            $sectors = [
                'Semua',
                'Pertanian',
                'Petshop & Cat Litter',
                'Energi & Briket',
                'Perikanan & Organik',
                'Peternakan',
                'Toko & Kelompok Tani',
            ];

            return compact('products', 'reviews', 'reviewStats', 'sectors');
        });

        return view('pages.reviews', $data);
    }

    public function contact(): View
    {
        $products = Cache::remember('contact_products_data', 180, function () {
            return Product::query()
                ->with('variants')
                ->whereIn('status', ['active', 'coming_soon'])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        });

        return view('pages.contact', compact('products'));
    }

    public function tracking(Request $request): View
    {
        $code = strtoupper(trim((string) $request->query('kode', '')));
        $inquiry = null;
        $notFound = false;

        if ($code !== '') {
            $inquiry = Inquiry::query()
                ->with(['product:id,name,slug,main_image', 'trackingLogs'])
                ->whereRaw('UPPER(inquiry_code) = ?', [$code])
                ->first();

            if (! $inquiry) {
                $notFound = true;
            }
        }

        $origin = [
            'label' => (string) CompanySetting::getVal('origin_label', 'Gudang PT Borneo Island · Pulau Sugara, Barito Kuala'),
            'lat' => (float) CompanySetting::getVal('origin_lat', -3.2618),
            'lng' => (float) CompanySetting::getVal('origin_lng', 114.5762),
        ];

        $sampleCodes = Inquiry::query()
            ->whereHas('trackingLogs')
            ->orderByDesc('updated_at')
            ->take(3)
            ->get(['inquiry_code', 'product_name', 'status', 'tracking_stage', 'destination_city'])
            ->map(fn (Inquiry $item) => [
                'code' => $item->inquiry_code,
                'status' => $item->unified_status_label,
                'product' => $item->product_name,
                'city' => $item->destination_city ?: 'Indonesia',
            ])
            ->values();

        return view('pages.tracking', compact('code', 'inquiry', 'notFound', 'origin', 'sampleCodes'));
    }

    public function storeInquiry(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'nullable|in:pesanan,penawaran,sampel,pertanyaan',
            'customer_name' => 'required|string|max:120',
            'company_name' => 'nullable|string|max:140',
            'contact' => 'required|string|max:120',
            'email' => 'nullable|email|max:120',
            'product_id' => 'nullable|exists:products,id',
            'product_variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'nullable|integer|min:1|max:100000',
            'usage_sector' => 'nullable|string|max:80',
            'destination_city' => 'nullable|string|max:2000',
            'destination_lat' => 'nullable|numeric|between:-90,90',
            'destination_lng' => 'nullable|numeric|between:-180,180',
            'notes' => 'nullable|string|max:2000',
        ], [
            'customer_name.required' => 'Mohon isi nama lengkap atau nama usaha Anda.',
            'contact.required' => 'Mohon isi nomor WhatsApp atau kontak yang dapat dihubungi.',
        ]);

        $type = $validated['type'] ?? 'pesanan';
        $product = isset($validated['product_id']) ? Product::find($validated['product_id']) : null;
        $variant = isset($validated['product_variant_id']) ? ProductVariant::find($validated['product_variant_id']) : null;

        $qty = max(1, (int) ($validated['quantity'] ?? 1));

        // Enforce Minimum Order Quantity (MOQ) on direct orders & formal price quotes (samples & questions remain flexible)
        if ($variant && in_array($type, ['pesanan', 'penawaran'], true)) {
            $minQty = $variant->effective_min_order_qty;
            if ($qty < $minQty) {
                $unit = $variant->price_unit ?: 'unit';
                $moqKg = $variant->min_order_total_kg;
                $kgLabel = $moqKg > 0
                    ? ' (' . number_format($moqKg, fmod($moqKg, 1.0) > 0 ? 1 : 0, ',', '.') . ' kg)'
                    : '';

                throw ValidationException::withMessages([
                    'quantity' => "Minimum Order Quantity (MOQ) untuk {$variant->name} adalah {$minQty} {$unit}{$kgLabel}.",
                ]);
            }
        }

        $estimatedKg = $variant ? round($variant->weight_kg * $qty, 2) : null;

        $prefix = match ($type) {
            'sampel' => 'SMP',
            'pertanyaan' => 'INQ',
            'penawaran' => 'RFQ',
            default => 'ORD',
        };
        $code = sprintf('%s-%s-%03d', $prefix, now()->format('Ym'), Inquiry::query()->count() + 1);
        while (Inquiry::query()->where('inquiry_code', $code)->exists()) {
            $code = sprintf('%s-%s-%04d', $prefix, now()->format('Ym'), random_int(1000, 9999));
        }

        $destLat = isset($validated['destination_lat']) && $validated['destination_lat'] !== '' ? (float) $validated['destination_lat'] : null;
        $destLng = isset($validated['destination_lng']) && $validated['destination_lng'] !== '' ? (float) $validated['destination_lng'] : null;

        if ($destLat === null || $destLng === null) {
            $resolved = Inquiry::resolveCityCoordinates($validated['destination_city'] ?? null);
            if ($resolved) {
                [$destLat, $destLng] = $resolved;
            }
        }

        $inquiry = Inquiry::query()->create([
            'inquiry_code' => $code,
            'type' => $type,
            'customer_name' => $validated['customer_name'],
            'company_name' => $validated['company_name'] ?? null,
            'contact' => $validated['contact'],
            'email' => $validated['email'] ?? null,
            'product_id' => $product?->id,
            'product_variant_id' => $variant?->id,
            'product_name' => $product?->name ?? ($type === 'pertanyaan' ? 'Konsultasi Umum' : 'Semua Lini Produk'),
            'variant_label' => $variant?->name ?? $variant?->size_label,
            'quantity' => $qty,
            'estimated_total_kg' => $estimatedKg,
            'usage_sector' => $validated['usage_sector'] ?? 'Pertanian',
            'destination_city' => $validated['destination_city'] ?? null,
            'destination_lat' => $destLat,
            'destination_lng' => $destLng,
            'notes' => $validated['notes'] ?? null,
            'status' => 'baru',
            'tracking_stage' => 'diterima',
        ]);

        // Initial tracking checkpoint at origin warehouse
        $inquiry->trackingLogs()->create([
            'stage' => 'diterima',
            'title' => match ($type) {
                'penawaran' => 'Permintaan Penawaran Diterima',
                'sampel' => 'Permintaan Sampel Diterima',
                'pertanyaan' => 'Pertanyaan Diterima Tim Sales',
                default => 'Pesanan Diterima',
            },
            'location_name' => (string) CompanySetting::getVal('origin_label', 'Gudang PT Borneo Island · Pulau Sugara, Barito Kuala'),
            'description' => match ($type) {
                'penawaran' => 'Permintaan penawaran harga berhasil tercatat dan sedang ditinjau oleh tim sales PT Borneo Island.',
                'sampel' => 'Permintaan sampel produk berhasil tercatat dan menunggu penyiapan pengiriman.',
                'pertanyaan' => 'Pesan Anda berhasil masuk ke tim sales PT Borneo Island untuk segera ditindaklanjuti.',
                default => 'Pesanan berhasil tercatat di sistem PT Borneo Island dan menunggu proses pengemasan.',
            },
            'lat' => (float) CompanySetting::getVal('origin_lat', -3.2618),
            'lng' => (float) CompanySetting::getVal('origin_lng', 114.5762),
            'logged_at' => now(),
        ]);

        $trackingUrl = route('tracking.index', ['kode' => $inquiry->inquiry_code]);
        $waNumber = preg_replace('/\D+/', '', (string) CompanySetting::getVal('whatsapp_number', '6282353391312'));
        $waText = $this->formatWhatsappMessage($inquiry, $variant, $trackingUrl);
        $waUrl = "https://wa.me/{$waNumber}?text=" . rawurlencode($waText);

        $successMessage = match ($type) {
            'penawaran' => "Permintaan penawaran harga Anda ({$inquiry->inquiry_code}) berhasil dikirim! Tim sales kami akan segera menghubungi Anda.",
            'sampel' => "Permintaan sampel Anda ({$inquiry->inquiry_code}) berhasil dikirim! Simpan kode ini untuk melacak status pengiriman.",
            'pertanyaan' => "Pesan Anda ({$inquiry->inquiry_code}) berhasil dikirim ke tim sales! Kami akan segera merespons.",
            default => "Pesanan Anda ({$inquiry->inquiry_code}) berhasil tercatat! Simpan kode ini untuk melacak pengiriman.",
        };

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'inquiry_code' => $inquiry->inquiry_code,
                'tracking_url' => $trackingUrl,
                'whatsapp_url' => $waUrl,
                'message' => $successMessage,
            ]);
        }

        $previousUrl = (string) url()->previous();
        $anchor = str_contains($previousUrl, '/kontak') ? '#form-inquiry' : '#pesan-produk';

        return redirect()->to($previousUrl . $anchor)
            ->with('success', $successMessage)
            ->with('inquiry_code', $inquiry->inquiry_code)
            ->with('tracking_url', $trackingUrl)
            ->with('whatsapp_url', $waUrl);
    }

    public function storeReview(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'customer_name' => 'required|string|max:100',
            'business_or_city' => 'required|string|max:120',
            'sector' => 'required|string|max:60',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:1000',
        ], [
            'customer_name.required' => 'Nama Anda wajib diisi.',
            'business_or_city.required' => 'Nama usaha atau kota asal wajib diisi.',
            'comment.min' => 'Ulasan minimal 10 karakter.',
        ]);

        Review::query()->create([
            ...$validated,
            'is_approved' => false, // moderated in Admin Dashboard
            'is_featured' => false,
        ]);

        return back()->with('review_success', 'Terima kasih atas ulasan Anda! Ulasan akan segera ditampilkan setelah ditinjau tim kami.');
    }

    private function formatWhatsappMessage(Inquiry $inquiry, ?ProductVariant $variant = null, ?string $trackingUrl = null): string
    {
        $unit = $variant?->price_unit ?: 'unit';
        $codeLabel = match ($inquiry->type) {
            'penawaran' => 'Kode Penawaran (RFQ)',
            'sampel' => 'Kode Sampel',
            'pertanyaan' => 'Kode Inquiry',
            default => 'Kode Pesanan',
        };
        $intentLine = match ($inquiry->type) {
            'penawaran' => "Saya ingin meminta penawaran harga untuk {$inquiry->product_name}.",
            'sampel' => "Saya ingin meminta sampel uji {$inquiry->product_name}.",
            'pertanyaan' => "Saya ingin menghubungi tim sales terkait {$inquiry->product_name}.",
            default => "Saya ingin memesan {$inquiry->product_name}.",
        };

        $lines = [
            "Halo Tim Sales PT Borneo Island, saya {$inquiry->customer_name}" . ($inquiry->company_name ? " ({$inquiry->company_name})" : '') . '.',
            "{$codeLabel}: {$inquiry->inquiry_code}",
            $intentLine,
        ];

        if ($inquiry->variant_label) {
            $lines[] = "Kemasan / Varian: {$inquiry->variant_label}";
        }
        if ($inquiry->type !== 'pertanyaan') {
            $lines[] = "Jumlah: {$inquiry->quantity} {$unit}" . ($inquiry->estimated_total_kg ? ' (Perkiraan: ' . number_format($inquiry->estimated_total_kg, 0, ',', '.') . ' kg)' : '');
        }
        if ($variant && $variant->price && $inquiry->type !== 'pertanyaan') {
            $estTotal = number_format($variant->price * $inquiry->quantity, 0, ',', '.');
            $lines[] = "Estimasi Total: Rp {$estTotal}";
        }
        if ($inquiry->usage_sector) {
            $lines[] = "Kegunaan: {$inquiry->usage_sector}";
        }
        if ($inquiry->destination_city) {
            $lines[] = "Tujuan: {$inquiry->destination_city}";
        }
        if ($inquiry->notes) {
            $lines[] = "Catatan: {$inquiry->notes}";
        }
        if ($trackingUrl && in_array($inquiry->type, ['pesanan', 'sampel'], true)) {
            $lines[] = "Link Lacak Pesanan: {$trackingUrl}";
        }

        return implode("\n", $lines);
    }
}


<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Product;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AiChatController extends Controller
{
    public function page(): View
    {
        return view('pages.ai-chat');
    }

    public function send(Request $request): JsonResponse
    {
        $locale = (string) ($request->input('locale') ?: $request->header('X-Site-Locale') ?: app()->getLocale());
        $locale = $locale === 'en' ? 'en' : 'id';

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'locale' => ['nullable', 'in:id,en'],
            'history' => ['nullable', 'array', 'max:16'],
            'history.*.role' => ['required', 'in:user,assistant'],
            'history.*.content' => ['required', 'string', 'max:2000'],
        ], [
            'message.required' => $locale === 'en'
                ? 'Please type your question first.'
                : 'Silakan ketik pertanyaan Anda terlebih dahulu.',
            'message.max' => $locale === 'en'
                ? 'Message is too long (maximum 1,000 characters).'
                : 'Pesan terlalu panjang (maksimal 1.000 karakter).',
        ]);

        $apiKey = trim((string) config('services.groq.api_key'));
        if ($apiKey === '') {
            return response()->json([
                'ok' => false,
                'message' => $locale === 'en'
                    ? 'AI Chat service is not configured yet. Please set GROQ_API_KEY in the .env file.'
                    : 'Layanan Chat AI belum dikonfigurasi. Silakan isi GROQ_API_KEY pada file .env terlebih dahulu.',
            ], 503);
        }

        $model = (string) config('services.groq.model', 'openai/gpt-oss-120b');
        $baseUrl = rtrim((string) config('services.groq.base_url', 'https://api.groq.com/openai/v1'), '/');

        $messages = [
            [
                'role' => 'system',
                'content' => $this->buildSystemPrompt($locale),
            ],
        ];

        foreach ($validated['history'] ?? [] as $item) {
            $content = trim((string) ($item['content'] ?? ''));
            if ($content === '') {
                continue;
            }

            $messages[] = [
                'role' => $item['role'],
                'content' => $content,
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => trim($validated['message']),
        ];

        $modelsToTry = array_values(array_unique([
            $model,
            'openai/gpt-oss-120b',
            'openai/gpt-oss-20b',
            'qwen/qwen3.8-27b',
        ]));

        $response = null;
        foreach ($modelsToTry as $candidateModel) {
            try {
                $response = Http::withToken($apiKey)
                    ->acceptJson()
                    ->timeout(30)
                    ->post("{$baseUrl}/chat/completions", [
                        'model' => $candidateModel,
                        'messages' => $messages,
                        'temperature' => 0.5,
                        'max_tokens' => 1000,
                    ]);
            } catch (ConnectionException $e) {
                Log::warning('Groq AI connection failed', ['error' => $e->getMessage()]);

                return response()->json([
                    'ok' => false,
                    'message' => 'Tidak dapat terhubung ke server AI saat ini. Silakan coba beberapa saat lagi.',
                ], 502);
            }

            $errorCode = (string) data_get($response->json(), 'error.code', '');
            $isModelUnavailable = in_array($response->status(), [400, 404], true)
                && in_array($errorCode, ['model_not_found', 'model_decommissioned'], true);
            $isRateLimited = $response->status() === 429;

            if ($isModelUnavailable || $isRateLimited) {
                Log::warning('Groq AI model unavailable or rate-limited, trying fallback', [
                    'model' => $candidateModel,
                    'status' => $response->status(),
                    'code' => $errorCode,
                ]);
                continue;
            }

            break;
        }

        if ($response->status() === 401) {
            Log::error('Groq AI authentication failed (invalid API key).');

            return response()->json([
                'ok' => false,
                'message' => 'API Key Groq tidak valid. Mohon periksa kembali GROQ_API_KEY pada konfigurasi server.',
            ], 502);
        }

        if ($response->status() === 429) {
            Log::warning('Groq AI rate limit reached', ['body' => $response->body()]);

            return response()->json([
                'ok' => false,
                'message' => 'Asisten AI sedang menerima banyak pertanyaan. Mohon tunggu beberapa detik lalu coba kirim lagi.',
            ], 429);
        }

        if ($response->failed()) {
            Log::error('Groq AI request failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'Maaf, asisten AI sedang mengalami kendala teknis. Silakan coba lagi sebentar lagi.',
            ], 502);
        }

        $reply = trim((string) data_get($response->json(), 'choices.0.message.content', ''));

        if ($reply === '') {
            return response()->json([
                'ok' => false,
                'message' => 'Maaf, saya belum bisa memproses jawaban untuk pertanyaan tersebut. Coba ulangi dengan kalimat lain.',
            ], 502);
        }

        return response()->json([
            'ok' => true,
            'reply' => $reply,
        ]);
    }

    private function buildSystemPrompt(string $locale = 'id'): string
    {
        $settings = CompanySetting::allMapped();

        $products = Product::query()
            ->with('variants')
            ->whereIn('status', ['active', 'coming_soon'])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $catalogLines = [];
        foreach ($products as $product) {
            $statusLabel = $product->status === 'active' ? 'Tersedia' : 'Segera Hadir';
            $lines = [
                "- **{$product->name}** ({$statusLabel}) — Kategori: {$product->category}",
            ];

            if ($product->short_description) {
                $lines[] = "  Ringkasan: {$product->short_description}";
            }
            if ($product->composition) {
                $lines[] = "  Komposisi: {$product->composition}";
            }
            if ($product->grain_options) {
                $lines[] = "  Ukuran butir: {$product->grain_options}";
            }
            if ($product->grade || $product->moisture_content) {
                $lines[] = '  Mutu: ' . trim(($product->grade ? "Grade {$product->grade}" : '') . ($product->moisture_content ? ", kadar air {$product->moisture_content}" : ''), ', ');
            }
            if ($product->min_order) {
                $lines[] = "  Minimal order: {$product->min_order}";
            }
            if ($product->dosage_kg_per_ha) {
                $lines[] = "  Dosis rata-rata pertanian: {$product->dosage_kg_per_ha} kg/hektar";
            }
            if (! empty($product->applications)) {
                $sectors = collect($product->applications)
                    ->map(fn ($app) => is_array($app) ? ($app['sector'] ?? '') . (($detail = $app['description'] ?? $app['detail'] ?? null) ? " ({$detail})" : '') : (string) $app)
                    ->filter()
                    ->implode('; ');
                if ($sectors !== '') {
                    $lines[] = "  Sektor penggunaan: {$sectors}";
                }
            }
            if ($product->variants->isNotEmpty()) {
                $variantList = $product->variants->map(function ($v) {
                    $price = $v->price && $v->price > 0
                        ? 'Rp ' . number_format($v->price, 0, ',', '.') . '/' . ($v->price_unit ?: 'unit')
                        : 'Hubungi untuk penawaran';
                    $grain = $v->grain_type ? " [{$v->grain_type}]" : '';

                    return "{$v->name}{$grain}: {$price} ({$v->stock_status_label}, MOQ {$v->formatted_moq})";
                })->implode(' | ');
                $lines[] = "  Varian, Harga & MOQ: {$variantList}";
            }

            $catalogLines[] = implode("\n", $lines);
        }

        $catalogText = $catalogLines !== []
            ? implode("\n\n", $catalogLines)
            : 'Katalog produk utama: Bubuk Cangkang Kerang Alami, Bonggol Jagung Kering Alami (bahan baku siap olah untuk bubuk bonggol jagung, briket biomassa & cat litter), dan Bubuk Daun Pisang Kering.';

        $companyName = $settings['company_name'] ?? 'PT Borneo Island';
        $tagline = $settings['company_tagline'] ?? 'Natural Raw Materials';
        $businessField = $settings['business_field'] ?? 'Pemasok Bahan Baku Alami & Kalsium Karbonat';
        $address = $settings['address'] ?? '';
        $whatsappDisplay = $settings['whatsapp_display'] ?? '';
        $email = $settings['email'] ?? '';
        $hours = $settings['operational_hours'] ?? '';
        $capacity = $settings['production_capacity_ton'] ?? '100';
        $minOrder = $settings['min_order_display'] ?? '25 kg';
        $grainVariants = $settings['grain_variants_note'] ?? 'Halus 10–50 mikron · Kasar 50–100 mikron';
        $packagingRange = $settings['packaging_range_note'] ?? '1 kg, 25 kg, 50 kg, Jumbo Bag, hingga kemasan custom';

        $langRule = $locale === 'en'
            ? '1. The visitor is currently viewing the website in ENGLISH mode. Reply in natural, warm, concise, and professional English (unless the user explicitly writes in Indonesian, in which case reply in Indonesian).'
            : '1. Jawab dalam Bahasa Indonesia yang sopan, hangat, ringkas, dan mudah dipahami (jika pengguna bertanya dalam Bahasa Inggris, balas dalam Bahasa Inggris).';

        return <<<PROMPT
Kamu adalah Asisten AI resmi dari {$companyName} ({$tagline}), bertugas melayani pengunjung website secara ramah, profesional, informatif, dan membantu kebutuhan konsultasi produk maupun pemesanan.

PROFIL PERUSAHAAN:
- Nama: {$companyName} ({$tagline})
- Bidang Usaha: {$businessField}
- Alamat: {$address}
- Jam Operasional: {$hours}
- Kapasitas Produksi: hingga {$capacity} ton/bulan (siap kirim ke seluruh Indonesia & kebutuhan ekspor)
- Minimal Order Umum: {$minOrder}
- Lini Produk & Varian: {$grainVariants}
- Pilihan Kemasan: {$packagingRange}
- Kontak Tim Sales: WhatsApp {$whatsappDisplay} | Email {$email}

KATALOG PRODUK & HARGA TERKINI:
{$catalogText}

ATURAN MENJAWAB:
{$langRule}
2. Gunakan hanya data produk, harga, dan spesifikasi di atas. Jangan mengarang harga, sertifikasi, atau stok yang tidak tertera.
3. Kamu boleh membantu menghitung estimasi kebutuhan dosis (misal berdasarkan luas lahan dalam m² atau hektar) dan estimasi total harga berdasarkan harga varian yang tersedia di katalog.
4. Jika pengunjung ingin memesan langsung, meminta penawaran partai besar/custom/ekspor, atau butuh negosiasi ongkir, arahkan dengan ramah ke halaman Kontak / Form Pemesanan di website atau hubungi Tim Sales via WhatsApp ({$whatsappDisplay}) / email ({$email}).
5. Format jawaban dengan rapi menggunakan paragraf singkat dan daftar poin (- ...) saja agar nyaman dibaca di jendela chat berukuran ringkas di HP; jangan menggunakan tabel Markdown (| ... |) atau heading (# / ###).
6. Jika pertanyaan berada di luar topik produk, pertanian/perkebunan/peternakan/perikanan/petshop (cat litter)/energi biomassa (briket)/industri bahan baku, atau perusahaan {$companyName}, tolak dengan sopan dan arahkan kembali ke topik layanan {$companyName}.
PROMPT;
    }
}

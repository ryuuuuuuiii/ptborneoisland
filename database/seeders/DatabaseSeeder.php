<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Review;
use App\Models\TutorialVideo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Account
        User::query()->updateOrCreate(
            ['email' => 'admin@borneoisland.co.id'],
            [
                'name' => 'Admin PT Borneo Island',
                'role' => 'admin',
                'phone' => '+62 823-5339-1312',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Company Settings (Updated for all 3 natural product lines)
        foreach (CompanySetting::defaults() as $key => $value) {
            CompanySetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'general']
            );
        }
        CompanySetting::clearCache();

        // Remove legacy slugs if present
        Product::query()->whereIn('slug', ['produk-bahan-alami-2', 'produk-bahan-alami-3', 'olahan-bonggol-jagung'])->delete();

        // Helper for photo fallback safety
        $imgOrFallback = fn (string $path, string $fallback) => file_exists(public_path($path)) ? $path : $fallback;

        $corncobRaw = $imgOrFallback('images/products/bonggol-jagung-kering.jpg', 'images/products/bonggol-jagung-utama.jpg');
        $corncobDerivatives = $imgOrFallback('images/products/bonggol-jagung-utama.jpg', $corncobRaw);
        $corncobBriket = $imgOrFallback('images/products/bonggol-jagung-briket.jpg', $corncobDerivatives);
        $corncobLitter = $imgOrFallback('images/products/bonggol-jagung-catlitter.jpg', $corncobDerivatives);
        $bananaLeafMain = $imgOrFallback('images/products/daun-pisang-bubuk.jpg', 'images/products/upcoming-product.jpg');

        // =========================================================================
        // PRODUK 1: BUBUK CANGKANG KERANG ALAMI
        // =========================================================================
        $p1 = Product::query()->updateOrCreate(
            ['slug' => 'bubuk-cangkang-kerang'],
            [
                'name' => 'Bubuk Cangkang Kerang Alami',
                'category' => 'Kapur Pertanian & Mineral Alami',
                'tagline' => '100% Cangkang Kerang Alami · Kaya Kalsium Karbonat · Grade A',
                'badge_text' => 'Produk Unggulan',
                'status' => 'active',
                'is_featured' => true,
                'sort_order' => 1,
                'short_description' => 'Cangkang kerang putih pilihan diolah secara higienis menjadi bubuk halus (10–50 µm) dan kasar (50–100 µm). Kaya kalsium karbonat alami tanpa bahan kimia tambahan untuk menetralkan pH tanah asam, pakan ternak, dan industri.',
                'description' => "Bubuk Cangkang Kerang Alami PT Borneo Island diproduksi dari 100% cangkang kerang pilihan Indonesia melalui proses penyortiran ketat, pencucian, pengeringan terkontrol (kadar air maks. 2%), hingga penggilingan presisi.\n\nDengan kandungan kalsium karbonat (CaCO₃) alami yang tinggi, produk ini menjadi alternatif kapur pertanian ramah lingkungan yang efektif memperbaiki tanah masam di sawah maupun perkebunan, sekaligus menjadi sumber mineral kalsium alami untuk peternakan dan bahan baku produk olahan.",
                'composition' => '100% cangkang kerang alami tanpa bahan kimia tambahan',
                'grain_options' => 'Halus 10–50 mikron & Kasar 50–100 mikron',
                'color' => 'Putih keabu-abuan alami',
                'moisture_content' => 'Maks. 2%',
                'grade' => 'Grade A: bersih, tidak berbau, tanpa kontaminan signifikan',
                'origin' => 'Indonesia (Kalimantan Selatan)',
                'min_order' => 'Mulai 5 pak (1 kg) · 2 karung (25 kg) · 1 karung (50 kg)',
                'shelf_life' => '24 bulan (simpan di tempat kering & tertutup)',
                'lab_test_info' => 'Kandungan Kalsium Karbonat (CaCO₃) alami tinggi — ringkasan & dokumen hasil uji laboratorium tersedia atas permintaan resmi.',
                'certification_info' => 'Kontrol mutu internal Grade A · dokumen legalitas pengiriman & COA disiapkan sesuai kebutuhan pembeli domestik maupun ekspor.',
                'specifications' => [
                    ['label' => 'Kandungan Utama', 'value' => 'Kalsium Karbonat (CaCO₃) Alami'],
                    ['label' => 'Pilihan Ukuran Butir', 'value' => 'Halus (10–50 mikron) & Kasar (50–100 mikron)'],
                    ['label' => 'Kadar Air', 'value' => 'Maksimal 2% (kering, tidak menggumpal)'],
                    ['label' => 'Standar Kebersihan', 'value' => 'Grade A — dicuci, dikeringkan, diayak higienis, tidak berbau'],
                    ['label' => 'Pilihan Kemasan', 'value' => 'Pouch 1 kg, Karung 25 kg, Karung 50 kg, Jumbo Bag 1 Ton & Custom'],
                ],
                'advantages' => [
                    [
                        'title' => '100% Alami Tanpa Kimia',
                        'description' => 'Terbuat murni dari cangkang kerang pilihan tanpa campuran bahan kimia sintetis, aman bagi mikroorganisme tanah.',
                    ],
                    [
                        'title' => 'Kadar Air Maks. 2%',
                        'description' => 'Proses pengeringan terkontrol membuat bubuk tetap kering, tidak menggumpal, mudah disimpan dan akurat saat ditakar.',
                    ],
                    [
                        'title' => 'Dua Ukuran Butir Presisi',
                        'description' => 'Tersedia Halus (10–50 mikron) untuk reaksi cepat di tanah, serta Kasar (50–100 mikron) untuk pelepasan bertahap & peternakan.',
                    ],
                    [
                        'title' => 'Kemasan Fleksibel & Custom',
                        'description' => 'Melayani eceran 1 kg, karung 25–50 kg untuk kelompok tani, hingga Jumbo Bag & kemasan custom untuk industri.',
                    ],
                ],
                'applications' => [
                    [
                        'sector' => 'Pertanian',
                        'description' => 'Membantu menaikkan pH tanah sawah yang masam, meningkatkan ketersediaan unsur hara, dan memperkuat akar tanaman.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Perkebunan',
                        'description' => 'Memperbaiki struktur tanah kebun sawit, karet, hortikultura, serta lahan gambut maupun mineral.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Toko & Kelompok Tani',
                        'description' => 'Pasokan rutin kapur pertanian alami berkualitas stabil untuk distribusi eceran maupun pengadaan partai besar.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Peternakan',
                        'description' => 'Sumber suplemen mineral kalsium alami untuk campuran pakan unggas dan ternak sesuai spesifikasi kebutuhan.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Produk Olahan',
                        'description' => 'Bahan baku mineral kalsium karbonat alami untuk beragam formulasi turunan dan manufaktur.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Bahan Bangunan*',
                        'description' => 'Berpotensi dimanfaatkan sebagai bahan campuran mineral ramah lingkungan.',
                        'note' => '*Setelah memenuhi pengujian dan standar teknis proyek terkait.',
                    ],
                ],
                'usage_steps' => [
                    [
                        'step' => '01',
                        'title' => 'Cek pH Tanah',
                        'description' => 'Ukur keasaman lahan menggunakan pH meter tanah untuk memastikan lahan asam (pH < 6) dan menentukan dosis tepat.',
                    ],
                    [
                        'step' => '02',
                        'title' => 'Tebar Merata di Lahan',
                        'description' => 'Taburkan bubuk cangkang kerang secara merata ke seluruh permukaan lahan sesuai takaran uji tanah (umumnya 1–2 ton/ha).',
                    ],
                    [
                        'step' => '03',
                        'title' => 'Aduk ke Lapisan Olah',
                        'description' => 'Cangkul atau bajak tipis agar bubuk tercampur dengan lapisan tanah sedalam 15–20 cm sehingga bereaksi optimal.',
                    ],
                    [
                        'step' => '04',
                        'title' => 'Diamkan 2–4 Minggu',
                        'description' => 'Tunggu sekitar 2–4 minggu sebelum penanaman atau pemupukan lanjutan agar pH tanah stabil dan unsur hara optimal.',
                    ],
                ],
                'dosage_kg_per_ha' => 1500,
                'main_image' => 'images/products/cangkang-kerang-kemasan-1kg.png',
                'video_title' => 'Tutorial Pemakaian Bubuk Cangkang Kerang untuk Pengapuran Lahan',
                'video_description' => 'Panduan visual langkah demi langkah mulai dari pengecekan pH tanah, penakaran dosis, teknik penebaran merata, hingga masa tunggu tanam agar hasil panen lebih optimal.',
                'video_url' => null,
                'video_thumbnail' => 'images/site/farm-application.jpg',
            ]
        );

        $p1->variants()->delete();
        foreach ([
            ['sku' => 'BI-CKH-01', 'name' => 'Kemasan 1 kg · Bubuk Halus', 'size_label' => '1 kg', 'grain_type' => 'Halus 10–50 mikron', 'packaging_type' => 'Standing Pouch Ziplock', 'weight_kg' => 1, 'price' => 18000, 'price_unit' => 'pak', 'min_order_qty' => 5, 'stock_status' => 'available', 'is_default' => false, 'sort_order' => 1],
            ['sku' => 'BI-CKH-25', 'name' => 'Karung 25 kg · Bubuk Halus', 'size_label' => '25 kg', 'grain_type' => 'Halus 10–50 mikron', 'packaging_type' => 'Karung Woven + Inner Plastik', 'weight_kg' => 25, 'price' => 85000, 'price_unit' => 'karung', 'min_order_qty' => 2, 'stock_status' => 'available', 'is_default' => true, 'sort_order' => 2],
            ['sku' => 'BI-CKH-50', 'name' => 'Karung 50 kg · Bubuk Halus', 'size_label' => '50 kg', 'grain_type' => 'Halus 10–50 mikron', 'packaging_type' => 'Karung Woven + Inner Plastik', 'weight_kg' => 50, 'price' => 155000, 'price_unit' => 'karung', 'min_order_qty' => 1, 'stock_status' => 'available', 'is_default' => false, 'sort_order' => 3],
            ['sku' => 'BI-CKK-25', 'name' => 'Karung 25 kg · Bubuk Kasar', 'size_label' => '25 kg', 'grain_type' => 'Kasar 50–100 mikron', 'packaging_type' => 'Karung Woven + Inner Plastik', 'weight_kg' => 25, 'price' => 82000, 'price_unit' => 'karung', 'min_order_qty' => 2, 'stock_status' => 'available', 'is_default' => false, 'sort_order' => 4],
            ['sku' => 'BI-CKK-50', 'name' => 'Karung 50 kg · Bubuk Kasar', 'size_label' => '50 kg', 'grain_type' => 'Kasar 50–100 mikron', 'packaging_type' => 'Karung Woven + Inner Plastik', 'weight_kg' => 50, 'price' => 150000, 'price_unit' => 'karung', 'min_order_qty' => 1, 'stock_status' => 'available', 'is_default' => false, 'sort_order' => 5],
            ['sku' => 'BI-CKJ-1000', 'name' => 'Jumbo Bag 1 Ton & Kemasan Custom', 'size_label' => 'Jumbo Bag / Custom', 'grain_type' => 'Halus atau Kasar (sesuai pesanan)', 'packaging_type' => 'FIBC Jumbo Bag 500–1.000 kg / Custom', 'weight_kg' => 1000, 'price' => null, 'price_unit' => 'jumbo bag', 'min_order_qty' => 1, 'stock_status' => 'custom', 'is_default' => false, 'sort_order' => 6],
        ] as $variant) {
            $p1->variants()->create($variant);
        }

        $p1->images()->delete();
        foreach ([
            ['image_path' => 'images/products/cangkang-kerang-kemasan-1kg.png', 'caption' => 'Kemasan Resmi PT Borneo Island (1 kg)', 'sort_order' => 1],
            ['image_path' => 'images/products/bubuk-halus-macro.jpg', 'caption' => 'Tekstur Bubuk Cangkang Kerang Halus Grade A', 'sort_order' => 2],
            ['image_path' => 'images/products/cangkang-kerang-label.jpg', 'caption' => 'Detail Label & Informasi Mutu Produk', 'sort_order' => 3],
            ['image_path' => 'images/products/cangkang-kerang-lapangan.jpg', 'caption' => 'Dokumentasi Kemasan di Lapangan', 'sort_order' => 4],
        ] as $img) {
            $p1->images()->create($img);
        }

        // =========================================================================
        // PRODUK 2: BONGGOL JAGUNG KERING ALAMI (BAHAN BAKU SIAP OLAH)
        // =========================================================================
        $p2 = Product::query()->updateOrCreate(
            ['slug' => 'bonggol-jagung-kering'],
            [
                'name' => 'Bonggol Jagung Kering Alami',
                'category' => 'Bahan Baku Biomassa Alami',
                'tagline' => '100% Bonggol Jagung Kering Pilihan · Siap Diolah Menjadi Bubuk, Briket & Cat Litter',
                'badge_text' => 'Bahan Baku Biomassa',
                'status' => 'active',
                'is_featured' => true,
                'sort_order' => 2,
                'short_description' => 'Bonggol jagung kering 100% alami pilihan yang bersih dan berkadar air rendah. Dijual dalam bentuk bahan baku bonggol jagung siap olah yang dapat diproduksi lebih lanjut menjadi bubuk bonggol jagung, briket biomassa, maupun cat litter organik.',
                'description' => "Bonggol Jagung Kering Alami PT Borneo Island merupakan bahan baku biomassa pilihan dari hasil panen jagung Nusantara yang disortir ketat dan dikeringkan optimal sehingga bersih, bebas jamur, dan memiliki kadar air rendah.\n\nKami memasok bahan baku bonggol jagung kering dalam berbagai ukuran kemasan (1 kg hingga Jumbo Bag & partai besar) bagi pelaku usaha, pengrajin energi, produsen pakan, maupun pabrik yang ingin mengolahnya lebih lanjut menjadi produk bernilai tinggi seperti Bubuk Bonggol Jagung, Briket Biomassa, dan Cat Litter (pasir kucing organik).",
                'composition' => '100% bonggol jagung kering alami tanpa campuran bahan kimia',
                'grain_options' => 'Bonggol Jagung Kering Utuh (tersedia opsi cacah sesuai permintaan partai besar)',
                'color' => 'Krem keemasan alami bonggol jagung kering',
                'moisture_content' => 'Rendah terkontrol (kering optimal, bebas jamur & siap simpan)',
                'grade' => 'Grade A — bersih dari sisa biji/kotoran, kering merata, lolos sortir',
                'origin' => 'Indonesia (Kalimantan Selatan)',
                'min_order' => 'Mulai 5 pak (1 kg) · 3 karung (10 kg) · 2 karung (25 kg)',
                'shelf_life' => '18–24 bulan (simpan di tempat kering & berventilasi baik)',
                'lab_test_info' => 'Informasi kadar air dan sampel fisik bonggol jagung kering tersedia atas permintaan resmi tim sales.',
                'certification_info' => 'Kontrol mutu sortir internal Grade A PT Borneo Island · siap pasokan rutin industri pengolahan & UMKM.',
                'specifications' => [
                    ['label' => 'Bentuk Produk Dijual', 'value' => 'Bonggol Jagung Kering Alami (bahan baku siap olah)'],
                    ['label' => 'Potensi Hasil Olahan', 'value' => 'Dapat diolah menjadi Bubuk Bonggol Jagung, Briket Biomassa, dan Cat Litter Organik'],
                    ['label' => 'Kandungan Utama', 'value' => 'Selulosa, hemiselulosa & lignin alami berdaya serap dan nilai kalor tinggi'],
                    ['label' => 'Pilihan Kemasan', 'value' => '1 kg, 10 kg, 25 kg, 50 kg, Jumbo Bag & pengiriman curah partai besar'],
                ],
                'advantages' => [
                    [
                        'title' => 'Bahan Baku Serbaguna',
                        'description' => 'Satu bahan baku kering berkualitas tinggi dapat diolah menjadi Bubuk Bonggol Jagung, Briket Biomassa, maupun Cat Litter organik.',
                    ],
                    [
                        'title' => '100% Alami & Bersih',
                        'description' => 'Disortir bersih dari kotoran, bebas bahan kimia tambahan, dan aman untuk pengolahan pakan, hewan peliharaan, maupun energi.',
                    ],
                    [
                        'title' => 'Kering Optimal & Bebas Jamur',
                        'description' => 'Pengeringan terkontrol menjaga bonggol tetap ringan, tahan simpan lama, dan langsung siap masuk mesin penggiling atau pencetak briket.',
                    ],
                    [
                        'title' => 'Pasokan Stabil Skala Industri',
                        'description' => 'Melayani uji sampel 1–10 kg, karung 25–50 kg, hingga pengiriman rutin partai besar untuk pabrik pengolahan & UMKM.',
                    ],
                ],
                'applications' => [
                    [
                        'sector' => 'Bahan Baku Bubuk Bonggol Jagung',
                        'description' => 'Digiling halus/sedang menjadi bubuk kaya serat untuk campuran pakan ternak, media budidaya jamur, kompos, dan absorben alami.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Bahan Baku Briket Biomassa',
                        'description' => 'Diproses pengarangan & pencetakan menjadi briket energi panas stabil, rendah asap, untuk kuliner BBQ maupun boiler industri.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Bahan Baku Cat Litter Organik',
                        'description' => 'Diolah menjadi granul pasir kucing 100% organik & biodegradable dengan daya serap bau tinggi serta minim debu.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Peternakan & Pertanian',
                        'description' => 'Dapat langsung dicacah sebagai bahan campuran serat pakan ruminansia, mulsa kebun, atau alas kandang penyerap lembap.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Energi & Pengeringan Tani',
                        'description' => 'Bonggol jagung kering juga dapat langsung dimanfaatkan sebagai bahan bakar biomassa tungku pengeringan hasil pertanian.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Industri Pengolahan & Ekspor',
                        'description' => 'Pasokan bahan baku bonggol jagung kering konsisten dalam karung, Jumbo Bag, atau sesuai spesifikasi kontrak mitra.',
                        'note' => null,
                    ],
                ],
                'usage_steps' => [
                    [
                        'step' => '01',
                        'title' => 'Tentukan Target Produk Olahan',
                        'description' => 'Siapkan proses sesuai produk akhir yang ingin dibuat: Bubuk Bonggol Jagung, Briket Biomassa, atau Cat Litter organik.',
                    ],
                    [
                        'step' => '02',
                        'title' => 'Pencacahan / Pengarangan',
                        'description' => 'Cacah atau giling bonggol kering untuk membuat bubuk & granul cat litter, atau lakukan karbonisasi untuk pembuatan briket.',
                    ],
                    [
                        'step' => '03',
                        'title' => 'Pengayakan / Pencetakan',
                        'description' => 'Ayak sesuai ukuran mesh (bubuk/granul) atau cetak padat (briket), lalu keringkan kembali bila diperlukan.',
                    ],
                    [
                        'step' => '04',
                        'title' => 'Simpan Stok di Ruang Kering',
                        'description' => 'Simpan stok bahan baku bonggol jagung kering di atas palet pada gudang kering dan berventilasi agar tetap awet.',
                    ],
                ],
                'dosage_kg_per_ha' => 1000,
                'main_image' => $corncobRaw,
                'video_title' => 'Mengenal Bonggol Jagung Kering & Potensi Olahannya (Bubuk, Briket, Cat Litter)',
                'video_description' => 'Simak standar mutu bahan baku bonggol jagung kering PT Borneo Island serta gambaran pengolahannya menjadi bubuk bonggol jagung, briket biomassa, dan cat litter organik.',
                'video_url' => null,
                'video_thumbnail' => $corncobRaw,
            ]
        );

        $p2->variants()->delete();
        foreach ([
            ['sku' => 'BI-BJK-01', 'name' => 'Bonggol Jagung Kering · 1 kg (Sampel)', 'size_label' => '1 kg', 'grain_type' => 'Bonggol Kering Utuh', 'packaging_type' => 'Pack / Pouch Sampel', 'weight_kg' => 1, 'price' => 12000, 'price_unit' => 'pak', 'min_order_qty' => 5, 'stock_status' => 'available', 'is_default' => false, 'sort_order' => 1],
            ['sku' => 'BI-BJK-10', 'name' => 'Bonggol Jagung Kering · 10 kg', 'size_label' => '10 kg', 'grain_type' => 'Bonggol Kering Utuh', 'packaging_type' => 'Karung Woven', 'weight_kg' => 10, 'price' => 55000, 'price_unit' => 'karung', 'min_order_qty' => 3, 'stock_status' => 'available', 'is_default' => false, 'sort_order' => 2],
            ['sku' => 'BI-BJK-25', 'name' => 'Bonggol Jagung Kering · 25 kg', 'size_label' => '25 kg', 'grain_type' => 'Bonggol Kering Utuh', 'packaging_type' => 'Karung Woven + Inner', 'weight_kg' => 25, 'price' => 120000, 'price_unit' => 'karung', 'min_order_qty' => 2, 'stock_status' => 'available', 'is_default' => true, 'sort_order' => 3],
            ['sku' => 'BI-BJK-50', 'name' => 'Bonggol Jagung Kering · 50 kg', 'size_label' => '50 kg', 'grain_type' => 'Bonggol Kering Utuh', 'packaging_type' => 'Karung Woven + Inner', 'weight_kg' => 50, 'price' => 225000, 'price_unit' => 'karung', 'min_order_qty' => 1, 'stock_status' => 'available', 'is_default' => false, 'sort_order' => 4],
            ['sku' => 'BI-BJK-CUSTOM', 'name' => 'Jumbo Bag & Partai Besar (Custom)', 'size_label' => 'Jumbo / Custom', 'grain_type' => 'Utuh atau Cacah sesuai pesanan', 'packaging_type' => 'FIBC Jumbo Bag / Truk Curah', 'weight_kg' => 500, 'price' => null, 'price_unit' => 'lot', 'min_order_qty' => 1, 'stock_status' => 'custom', 'is_default' => false, 'sort_order' => 5],
        ] as $variant) {
            $p2->variants()->create($variant);
        }

        $p2->images()->delete();
        foreach ([
            ['image_path' => $corncobRaw, 'caption' => 'Bonggol Jagung Kering Alami Grade A (Produk yang Dijual)', 'sort_order' => 1],
            ['image_path' => $corncobDerivatives, 'caption' => 'Potensi Olahan: Bubuk Bonggol Jagung, Briket & Cat Litter', 'sort_order' => 2],
            ['image_path' => $corncobBriket, 'caption' => 'Contoh Hasil Olahan: Briket Biomassa Bonggol Jagung', 'sort_order' => 3],
            ['image_path' => $corncobLitter, 'caption' => 'Contoh Hasil Olahan: Cat Litter Organik Bonggol Jagung', 'sort_order' => 4],
        ] as $img) {
            $p2->images()->create($img);
        }

        // =========================================================================
        // PRODUK 3: BUBUK DAUN PISANG KERING ALAMI
        // =========================================================================
        $p3 = Product::query()->updateOrCreate(
            ['slug' => 'bubuk-daun-pisang-kering'],
            [
                'name' => 'Bubuk Daun Pisang Kering',
                'category' => 'Bahan Baku Organik & Botanikal',
                'tagline' => '100% Daun Pisang Kering Pilihan · Alami, Higienis & Kaya Serat Organik',
                'badge_text' => 'Produk Alami',
                'status' => 'active',
                'is_featured' => true,
                'sort_order' => 3,
                'short_description' => 'Terbuat dari 100% daun pisang kering pilihan yang disortir, dicuci, dikeringkan terkontrol, dan digiling halus higienis. Kaya serat organik & senyawa alami untuk pertanian organik, perikanan, pakan ternak, dan bahan baku produk olahan.',
                'description' => "Bubuk Daun Pisang Kering PT Borneo Island diolah dari daun pisang alami pilihan yang dipanen secara bertanggung jawab di Indonesia. Melalui proses pembersihan, pengeringan suhu terkontrol, dan penggilingan higienis tanpa pengawet maupun pewarna tambahan, bubuk ini mempertahankan sifat organik alaminya dengan kadar air rendah agar tahan lama disimpan.\n\nCocok digunakan sebagai bahan baku campuran kompos dan pupuk organik kaya unsur kalium/serat, bahan alami pendukung budidaya perikanan (sumber tanin alami), campuran pakan ternak, hingga bahan baku formulasi produk olahan ramah lingkungan.",
                'composition' => '100% daun pisang kering alami tanpa pengawet & tanpa bahan kimia',
                'grain_options' => 'Bubuk Halus–Sedang (ukuran mesh dapat disesuaikan permintaan)',
                'color' => 'Hijau kecokelatan alami daun kering',
                'moisture_content' => 'Rendah terkontrol (kering optimal, tidak mudah berjamur)',
                'grade' => 'Grade A — disortir bersih, pengeringan higienis, aroma daun alami',
                'origin' => 'Indonesia (Kalimantan Selatan)',
                'min_order' => 'Mulai 5 pak (1 kg) · 2 karung (10–25 kg) · 1 karung (50 kg)',
                'shelf_life' => '18 bulan (simpan di tempat kering, teduh & tertutup rapat)',
                'lab_test_info' => 'Spesifikasi kadar air, tingkat kehalusan (mesh), dan ringkasan mutu tersedia atas permintaan resmi.',
                'certification_info' => 'Diproses higienis sesuai standar kontrol mutu internal Grade A PT Borneo Island.',
                'specifications' => [
                    ['label' => 'Bahan Baku', 'value' => '100% Daun Pisang Kering Pilihan Nusantara'],
                    ['label' => 'Bentuk & Kehalusan', 'value' => 'Bubuk kering halus–sedang (custom mesh tersedia untuk partai besar)'],
                    ['label' => 'Pengolahan', 'value' => 'Sortir bersih, pengeringan terkontrol, penggilingan & pengayakan higienis'],
                    ['label' => 'Pilihan Kemasan', 'value' => 'Pouch 1 kg, Pack 10 kg, Karung 25 kg, 50 kg, Jumbo Bag & Custom'],
                ],
                'advantages' => [
                    [
                        'title' => '100% Daun Pisang Alami',
                        'description' => 'Murni dari daun pisang kering pilihan tanpa campuran pengawet, pewarna, maupun bahan sintetis.',
                    ],
                    [
                        'title' => 'Pengeringan & Giling Higienis',
                        'description' => 'Kadar air terkontrol rendah sehingga bubuk ringan, tidak menggumpal, bebas jamur, dan awet disimpan.',
                    ],
                    [
                        'title' => 'Kaya Serat & Senyawa Alami',
                        'description' => 'Bermanfaat untuk pupuk organik/kompos, perawatan air budidaya ikan, campuran pakan, dan produk olahan hijau.',
                    ],
                    [
                        'title' => 'Mesh & Kemasan Fleksibel',
                        'description' => 'Tersedia kemasan sampel 1 kg hingga karung 25–50 kg dan penyesuaian ukuran mesh untuk kebutuhan industri.',
                    ],
                ],
                'applications' => [
                    [
                        'sector' => 'Pertanian & Pupuk Organik',
                        'description' => 'Bahan campuran kompos, media tanam, dan pembenah tanah organik kaya serat serta kalium alami.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Perikanan & Budidaya',
                        'description' => 'Sumber ekstrak alami/tanin untuk mendukung kualitas air kolam budidaya ikan secara ramah lingkungan.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Peternakan',
                        'description' => 'Bahan baku serat nabati alami sebagai campuran pakan ternak sesuai takaran nutrisi.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Produk Olahan',
                        'description' => 'Bahan baku botanikal kering untuk formulasi eco-material, bio-komposit, dan produk turunan alami.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Toko & Kelompok Tani',
                        'description' => 'Pasokan bahan baku organik kering berkualitas konsisten untuk distribusi eceran maupun partai besar.',
                        'note' => null,
                    ],
                    [
                        'sector' => 'Industri & Ekspor',
                        'description' => 'Siap memenuhi pesanan skala besar dengan spesifikasi kehalusan mesh dan kemasan sesuai standar mitra.',
                        'note' => null,
                    ],
                ],
                'usage_steps' => [
                    [
                        'step' => '01',
                        'title' => 'Tentukan Kebutuhan Aplikasi',
                        'description' => 'Sesuaikan pemakaian untuk campuran kompos/pertanian organik, perikanan, campuran pakan, atau formulasi produk.',
                    ],
                    [
                        'step' => '02',
                        'title' => 'Takar Sesuai Formula',
                        'description' => 'Timbang takaran bubuk daun pisang kering secara konsisten sesuai kebutuhan lahan, kolam, atau produksi Anda.',
                    ],
                    [
                        'step' => '03',
                        'title' => 'Aduk Merata / Fermentasi',
                        'description' => 'Campurkan merata ke media kompos/tanah atau proses ekstraksi agar unsur organik terserap optimal.',
                    ],
                    [
                        'step' => '04',
                        'title' => 'Simpan Kering & Tertutup',
                        'description' => 'Tutup rapat kembali inner plastik setelah digunakan dan simpan di ruang kering agar mutu tetap terjaga.',
                    ],
                ],
                'dosage_kg_per_ha' => 800,
                'main_image' => $bananaLeafMain,
                'video_title' => 'Panduan Pemanfaatan & Penyimpanan Bubuk Daun Pisang Kering',
                'video_description' => 'Simak cara aplikasi praktis bubuk daun pisang kering untuk campuran kompos/pertanian organik, perikanan, dan tips menjaga kualitas selama penyimpanan.',
                'video_url' => null,
                'video_thumbnail' => $bananaLeafMain,
            ]
        );

        $p3->variants()->delete();
        foreach ([
            ['sku' => 'BI-DPK-01', 'name' => 'Kemasan 1 kg · Bubuk Daun Pisang Kering', 'size_label' => '1 kg', 'grain_type' => 'Bubuk Halus–Sedang', 'packaging_type' => 'Standing Pouch Ziplock', 'weight_kg' => 1, 'price' => 24000, 'price_unit' => 'pak', 'min_order_qty' => 5, 'stock_status' => 'available', 'is_default' => false, 'sort_order' => 1],
            ['sku' => 'BI-DPK-10', 'name' => 'Kemasan 10 kg · Bubuk Daun Pisang Kering', 'size_label' => '10 kg', 'grain_type' => 'Bubuk Halus–Sedang', 'packaging_type' => 'Karung Inner Plastik', 'weight_kg' => 10, 'price' => 185000, 'price_unit' => 'karung', 'min_order_qty' => 2, 'stock_status' => 'available', 'is_default' => false, 'sort_order' => 2],
            ['sku' => 'BI-DPK-25', 'name' => 'Karung 25 kg · Bubuk Daun Pisang Kering', 'size_label' => '25 kg', 'grain_type' => 'Bubuk Halus–Sedang', 'packaging_type' => 'Karung Woven + Inner Plastik', 'weight_kg' => 25, 'price' => 420000, 'price_unit' => 'karung', 'min_order_qty' => 2, 'stock_status' => 'available', 'is_default' => true, 'sort_order' => 3],
            ['sku' => 'BI-DPK-50', 'name' => 'Karung 50 kg · Bubuk Daun Pisang Kering', 'size_label' => '50 kg', 'grain_type' => 'Bubuk Halus–Sedang', 'packaging_type' => 'Karung Woven + Inner Plastik', 'weight_kg' => 50, 'price' => 790000, 'price_unit' => 'karung', 'min_order_qty' => 1, 'stock_status' => 'available', 'is_default' => false, 'sort_order' => 4],
            ['sku' => 'BI-DPK-CUSTOM', 'name' => 'Jumbo Bag & Custom Mesh (Partai Besar)', 'size_label' => 'Jumbo / Custom', 'grain_type' => 'Custom Mesh sesuai permintaan', 'packaging_type' => 'FIBC Jumbo Bag / Custom Export', 'weight_kg' => 500, 'price' => null, 'price_unit' => 'lot', 'min_order_qty' => 1, 'stock_status' => 'custom', 'is_default' => false, 'sort_order' => 5],
        ] as $variant) {
            $p3->variants()->create($variant);
        }

        $p3->images()->delete();
        foreach ([
            ['image_path' => $bananaLeafMain, 'caption' => 'Tekstur Bubuk Daun Pisang Kering Alami Grade A', 'sort_order' => 1],
            ['image_path' => 'images/site/facility.jpg', 'caption' => 'Proses Pengayakan & Kontrol Mutu PT Borneo Island', 'sort_order' => 2],
            ['image_path' => 'images/site/farm-application.jpg', 'caption' => 'Aplikasi Bahan Organik untuk Pertanian Berkelanjutan', 'sort_order' => 3],
        ] as $img) {
            $p3->images()->create($img);
        }

        // =========================================================================
        // 4. TUTORIAL VIDEOS (1 per product line!)
        // =========================================================================
        TutorialVideo::query()->delete();
        TutorialVideo::query()->create([
            'product_id' => $p1->id,
            'title' => 'Cara Pengapuran Lahan Sawah & Kebun dengan Bubuk Cangkang Kerang',
            'subtitle' => 'Panduan 4 langkah praktis menaikkan pH tanah asam secara alami',
            'description' => 'Pelajari cara mengecek pH tanah, menghitung dosis ideal sesuai luas lahan, menebar merata pada lapisan olah, hingga jeda waktu tanam 2–4 minggu agar akar menyerap nutrisi secara maksimal.',
            'category' => 'Pengapuran Lahan',
            'duration_label' => '03:20',
            'video_url' => null,
            'thumbnail_path' => 'images/site/farm-application.jpg',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        TutorialVideo::query()->create([
            'product_id' => $p2->id,
            'title' => 'Potensi Pengolahan Bonggol Jagung Kering: Bubuk, Briket & Cat Litter',
            'subtitle' => 'Cara memanfaatkan bahan baku bonggol jagung kering menjadi 3 produk bernilai tinggi',
            'description' => 'Pelajari standar mutu bonggol jagung kering PT Borneo Island serta gambaran pengolahannya menjadi bubuk bonggol jagung, briket biomassa rendah asap, dan cat litter organik.',
            'category' => 'Bonggol Jagung Kering',
            'duration_label' => '02:45',
            'video_url' => null,
            'thumbnail_path' => $corncobRaw,
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        TutorialVideo::query()->create([
            'product_id' => $p3->id,
            'title' => 'Cara Aplikasi & Penyimpanan Bubuk Daun Pisang Kering',
            'subtitle' => 'Memaksimalkan manfaat serat & unsur organik untuk pertanian dan perikanan',
            'description' => 'Tips pencampuran bubuk daun pisang kering untuk kompos, pupuk organik, perikanan, serta cara penyimpanan kedap lembap agar mutu tetap terjaga.',
            'category' => 'Daun Pisang Kering',
            'duration_label' => '02:10',
            'video_url' => null,
            'thumbnail_path' => $bananaLeafMain,
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // =========================================================================
        // 5. VERIFIED CUSTOMER REVIEWS ACROSS ALL 3 PRODUCTS
        // =========================================================================
        Review::query()->delete();
        $reviews = [
            [
                'product_id' => $p1->id,
                'customer_name' => 'H. Ahmad Fauzi',
                'business_or_city' => 'Kelompok Tani Harapan · Barito Kuala',
                'sector' => 'Pertanian',
                'rating' => 5,
                'comment' => 'Bubuk cangkang kerangnya sangat halus, kering, dan tidak berbau amis. Setelah pengapuran lahan rawa kami, pH tanah naik stabil dan pertumbuhan padi jauh lebih seragam.',
                'is_approved' => true,
                'is_featured' => true,
            ],
            [
                'product_id' => $p2->id,
                'customer_name' => 'Nadia Kartika',
                'business_or_city' => 'Produsen Cat Litter Organik · Banjarmasin',
                'sector' => 'Petshop & Cat Litter',
                'rating' => 5,
                'comment' => 'Bahan baku bonggol jagung keringnya sangat bersih, kering merata, dan bebas jamur. Hasil olahan cat litter organik kami jadi jauh lebih minim debu dan cepat menyerap bau.',
                'is_approved' => true,
                'is_featured' => true,
            ],
            [
                'product_id' => $p2->id,
                'customer_name' => 'Wahyu Pratama',
                'business_or_city' => 'Sentra Briket Biomassa Nusantara · Balikpapan',
                'sector' => 'Energi & Briket',
                'rating' => 5,
                'comment' => 'Pasokan bonggol jagung kering dari PT Borneo Island kadar airnya rendah dan konsisten, sangat hemat waktu pengeringan saat kami olah menjadi briket biomassa.',
                'is_approved' => true,
                'is_featured' => true,
            ],
            [
                'product_id' => $p3->id,
                'customer_name' => 'Darmawan Putra',
                'business_or_city' => 'Agro Organik & Budidaya Ikan · Pontianak',
                'sector' => 'Perikanan & Organik',
                'rating' => 5,
                'comment' => 'Bubuk daun pisang keringnya bersih, kering merata, dan aroma daun alaminya masih segar. Sangat praktis untuk campuran kompos organik dan kolam budidaya kami.',
                'is_approved' => true,
                'is_featured' => true,
            ],
            [
                'product_id' => $p1->id,
                'customer_name' => 'Budi Santoso',
                'business_or_city' => 'Toko Tani Sumber Makmur · Banjarmasin',
                'sector' => 'Toko & Kelompok Tani',
                'rating' => 5,
                'comment' => 'Kemasan karung 25 kg dan 50 kg sangat rapi pakai inner plastik, jadi aman disimpan di toko. Respons tim sales cepat dan pengiriman selalu tepat waktu.',
                'is_approved' => true,
                'is_featured' => false,
            ],
            [
                'product_id' => $p1->id,
                'customer_name' => 'Rina Wulandari',
                'business_or_city' => 'Peternakan Unggas Mandiri · Banjarbaru',
                'sector' => 'Peternakan',
                'rating' => 5,
                'comment' => 'Kami pakai bubuk cangkang kerang kasar untuk kalsium unggas sekaligus bubuk bonggol jagung untuk campuran media kandang. Bersih dan kualitasnya konsisten.',
                'is_approved' => true,
                'is_featured' => false,
            ],
        ];

        foreach ($reviews as $review) {
            Review::query()->create($review);
        }

        // =========================================================================
        // 6. DEMO INQUIRIES
        // =========================================================================
        if (Inquiry::query()->count() === 0) {
            $vShell = $p1->variants()->where('sku', 'BI-CKH-25')->first();
            $vCorncob = $p2->variants()->where('sku', 'BI-BJK-25')->first();
            $vLeaf = $p3->variants()->where('sku', 'BI-DPK-25')->first();

            $inq1 = Inquiry::query()->create([
                'inquiry_code' => 'RFQ-202612-001',
                'type' => 'penawaran',
                'customer_name' => 'Slamet Riyadi',
                'company_name' => 'Kelompok Tani Karya Subur',
                'contact' => '081251092233',
                'email' => 'karyasubur.tani@example.com',
                'product_id' => $p1->id,
                'product_variant_id' => $vShell?->id,
                'product_name' => $p1->name,
                'variant_label' => $vShell?->name ?? 'Karung 25 kg · Bubuk Halus',
                'quantity' => 40,
                'estimated_total_kg' => 1000,
                'usage_sector' => 'Pertanian',
                'destination_city' => 'Palangkaraya, Kalimantan Tengah',
                'destination_lat' => -2.2136000,
                'destination_lng' => 113.9108000,
                'notes' => 'Mohon info harga grosir untuk 1 ton (40 karung @25 kg) berikut estimasi ongkir ke Palangkaraya.',
                'status' => 'baru',
                'courier_name' => 'Armada Borneo Express',
                'estimated_arrival' => '2–3 Hari Kerja',
                'tracking_stage' => 'dikemas',
            ]);

            $inq1->trackingLogs()->createMany([
                [
                    'stage' => 'diterima',
                    'title' => 'Pesanan Diterima',
                    'location_name' => 'Gudang PT Borneo Island · Pulau Sugara, Barito Kuala',
                    'description' => 'Pesanan 40 karung (1.000 kg) telah terdaftar di sistem dan diverifikasi tim sales.',
                    'lat' => -3.2618000,
                    'lng' => 114.5762000,
                    'logged_at' => now()->subHours(18),
                ],
                [
                    'stage' => 'dikemas',
                    'title' => 'Sedang Dikemas & QC Grade A',
                    'location_name' => 'Gudang PT Borneo Island · Pulau Sugara, Barito Kuala',
                    'description' => 'Karung woven + inner plastik sedang ditimbang dan disiapkan di area muat.',
                    'lat' => -3.2618000,
                    'lng' => 114.5762000,
                    'logged_at' => now()->subHours(6),
                ],
            ]);

            $inq2 = Inquiry::query()->create([
                'inquiry_code' => 'SMP-202612-002',
                'type' => 'sampel',
                'customer_name' => 'Dewi Lestari',
                'company_name' => 'Borneo Pet Care & Distributor',
                'contact' => '081348871120',
                'email' => 'procurement@borneopet.example.com',
                'product_id' => $p2->id,
                'product_variant_id' => $vCorncob?->id,
                'product_name' => $p2->name,
                'variant_label' => $vCorncob?->name ?? 'Bonggol Jagung Kering · 25 kg',
                'quantity' => 20,
                'estimated_total_kg' => 500,
                'usage_sector' => 'Energi & Briket Biomassa',
                'destination_city' => 'Balikpapan, Kalimantan Timur',
                'destination_lat' => -1.2379270,
                'destination_lng' => 116.8528530,
                'notes' => 'Tertarik mengajukan sampel dan harga partai besar bahan baku bonggol jagung kering untuk produksi briket dan cat litter.',
                'status' => 'diproses',
                'courier_name' => 'Kalimantan Cargo Lintas Timur',
                'tracking_number' => 'KCL-8829104',
                'estimated_arrival' => 'Besok sore (estimasi)',
                'tracking_stage' => 'transit',
                'admin_notes' => 'Paket sudah berangkat via jalur darat lintas Kalsel–Kaltim.',
            ]);

            $inq2->trackingLogs()->createMany([
                [
                    'stage' => 'diterima',
                    'title' => 'Pesanan Diterima',
                    'location_name' => 'Gudang PT Borneo Island · Pulau Sugara, Barito Kuala',
                    'description' => 'Pesanan 20 karung bonggol jagung kering tercatat dan dijadwalkan pengiriman.',
                    'lat' => -3.2618000,
                    'lng' => 114.5762000,
                    'logged_at' => now()->subDays(2),
                ],
                [
                    'stage' => 'dikirim',
                    'title' => 'Berangkat dari Gudang Asal',
                    'location_name' => 'Martapura · Jalur Lintas Kalimantan Selatan',
                    'description' => 'Muatan telah meninggalkan gudang PT Borneo Island menuju arah Kalimantan Timur.',
                    'lat' => -3.4106000,
                    'lng' => 114.8475000,
                    'logged_at' => now()->subHours(28),
                ],
                [
                    'stage' => 'transit',
                    'title' => 'Transit Jalur Tengah (Tanjung / Tabalong)',
                    'location_name' => 'Tanjung, Kab. Tabalong, Kalimantan Selatan',
                    'description' => 'Armada sedang transit pengecekan muatan sebelum melanjutkan perjalanan ke Balikpapan.',
                    'lat' => -2.1620000,
                    'lng' => 115.3820000,
                    'logged_at' => now()->subHours(5),
                ],
            ]);

            $inq3 = Inquiry::query()->create([
                'inquiry_code' => 'RFQ-202612-003',
                'type' => 'penawaran',
                'customer_name' => 'Hendra Wijaya',
                'company_name' => 'CV Agro Organik Khatulistiwa',
                'contact' => '085245018899',
                'email' => 'agro@khatulistiwa.example.com',
                'product_id' => $p3->id,
                'product_variant_id' => $vLeaf?->id,
                'product_name' => $p3->name,
                'variant_label' => $vLeaf?->name ?? 'Karung 25 kg · Bubuk Daun Pisang Kering',
                'quantity' => 10,
                'estimated_total_kg' => 250,
                'usage_sector' => 'Pertanian & Pupuk Organik',
                'destination_city' => 'Pontianak, Kalimantan Barat',
                'destination_lat' => -0.0263300,
                'destination_lng' => 109.3425040,
                'notes' => 'Mohon penawaran harga untuk 250 kg bubuk daun pisang kering dan info kehalusan mesh yang tersedia.',
                'status' => 'selesai',
                'courier_name' => 'Borneo Laut Logistics',
                'tracking_number' => 'BLL-550192',
                'estimated_arrival' => 'Tiba di Tujuan',
                'tracking_stage' => 'tiba',
            ]);

            $inq3->trackingLogs()->createMany([
                [
                    'stage' => 'diterima',
                    'title' => 'Pesanan Diterima',
                    'location_name' => 'Gudang PT Borneo Island · Pulau Sugara, Barito Kuala',
                    'description' => 'Pesanan 10 karung bubuk daun pisang kering diterima.',
                    'lat' => -3.2618000,
                    'lng' => 114.5762000,
                    'logged_at' => now()->subDays(4),
                ],
                [
                    'stage' => 'dikirim',
                    'title' => 'Pengiriman Menuju Kalimantan Barat',
                    'location_name' => 'Sampit · Jalur Lintas Selatan Kalimantan',
                    'description' => 'Paket sedang dalam perjalanan darat menuju Pontianak.',
                    'lat' => -2.5318000,
                    'lng' => 112.9535000,
                    'logged_at' => now()->subDays(2),
                ],
                [
                    'stage' => 'tiba',
                    'title' => 'Pesanan Tiba & Diterima Pembeli',
                    'location_name' => 'Pontianak, Kalimantan Barat',
                    'description' => 'Pesanan telah diterima dengan kondisi baik oleh penerima.',
                    'lat' => -0.0263300,
                    'lng' => 109.3425040,
                    'logged_at' => now()->subHours(8),
                ],
            ]);
        }
    }
}

/**
 * Zero-Reload Bilingual Engine (ID <-> EN) for PT Borneo Island
 * - Persists choice in localStorage + cookie + Laravel /bahasa/{locale} session.
 * - Losslessly translates DOM text & attributes on initial load, SPA swaps, and dynamic UI updates.
 * - Zero overhead when running in default Indonesian ('id') mode.
 */

const STORAGE_KEY = 'borneo_site_lang_v1';

const EXACT_EN = {
    // --- Navbar, Dropdown, Mobile Nav & Global Controls ---
    'Beranda': 'Home',
    'Produk': 'Products',
    'Semua Produk': 'All Products',
    'Bandingkan varian & hitung dosis': 'Compare variants & calculate dosage',
    '📍 Lacak Pesanan': '📍 Track Order',
    'Lacak Pesanan': 'Track Order',
    'Cek posisi pengiriman dengan kode': 'Check shipment location with code',
    'Tersedia': 'Available',
    'Segera': 'Soon',
    'Segera Hadir': 'Coming Soon',
    'Ulasan': 'Reviews',
    'Kontak': 'Contact',
    'Cari produk / varian...': 'Search products / variants...',
    'Pesan Sekarang': 'Order Now',
    'Pesan': 'Order',
    'Kembali': 'Back',
    'Kembali ke Halaman Produk': 'Back to Products',
    'Chat AI': 'AI Chat',
    'Tanya Produk': 'Ask AI',
    'Tutup Chat': 'Close Chat',
    'Buka Chat AI': 'Open AI Chat',
    'Tutorial Pemakaian': 'Usage Tutorial',
    'Video Panduan': 'Guide Video',
    'Tutup video': 'Close video',

    // --- Footer ---
    'Pemasok bahan baku alami Indonesia: bubuk cangkang kerang, bonggol jagung kering, dan bubuk daun pisang kering Grade A.': 'Indonesian natural raw materials supplier: Grade A seashell powder, dried corncobs, and dried banana leaf powder.',
    'Alami · Lokal · Terpercaya': 'Natural · Local · Trusted',
    'Navigasi': 'Navigation',
    'Profil Perusahaan': 'Company Profile',
    'Produsen & Developer': 'Producers & Developers',
    'Ulasan & Rating': 'Reviews & Ratings',
    'Produk Kami': 'Our Products',
    'Hubungi Tim Sales': 'Contact Sales Team',

    // --- Hero Section & Company Settings ---
    'Bahan Baku Alami Nusantara': 'Indonesian Natural Raw Materials',
    'Bahan Baku Alami, Nilai Guna Berkelanjutan.': 'Natural Raw Materials, Sustainable Value.',
    'PT Borneo Island memasok 3 lini bahan baku alami Grade A bebas bahan kimia tambahan: Bubuk Cangkang Kerang, Bonggol Jagung Kering (bahan baku bubuk, briket & cat litter), dan Bubuk Daun Pisang Kering.': 'PT Borneo Island supplies 3 Grade A chemical-free natural raw material lines: Seashell Powder, Dried Corncobs (raw material for powder, briquettes & cat litter), and Dried Banana Leaf Powder.',
    'Lihat Produk': 'View Products',
    'Lihat Produk →': 'View Products →',
    'Profil Usaha': 'Company Profile',
    'Tonton Tutorial Pemakaian': 'Watch Usage Tutorials',
    '3 Lini': '3 Lines',
    'Bahan Alami': 'Natural Materials',
    'Tanpa Kimia': 'Chemical-Free',
    'Kapasitas/Bln': 'Capacity/Mo',
    'Klik untuk mengganti produk': 'Click to switch product',
    'Grade A · Bersih': 'Grade A · Clean',
    'Kadar air maks. 2% · siap tebar': 'Max. 2% moisture · ready to apply',
    'Pilihan Kemasan': 'Packaging Options',
    '1 kg · 25 kg · 50 kg · Jumbo Bag': '1 kg · 25 kg · 50 kg · Jumbo Bag',
    'Siap Diolah: Bubuk · Briket · Cat Litter': 'Ready to Process: Powder · Briquettes · Cat Litter',
    'Siap diolah: Bubuk · Briket · Cat Litter': 'Ready to process: Powder · Briquettes · Cat Litter',
    '100% Daun Pisang Pilihan': '100% Selected Banana Leaves',
    '100% Daun Pisang Kering': '100% Dried Banana Leaves',
    'Higienis · Kaya Serat & Tanin Alami': 'Hygienic · Rich in Natural Fiber & Tannins',
    '1 kg · 10 kg · 25 kg · Custom Mesh': '1 kg · 10 kg · 25 kg · Custom Mesh',
    '1 kg · 10 kg · 25 kg · 50 kg · Jumbo': '1 kg · 10 kg · 25 kg · 50 kg · Jumbo',

    // --- Product Showcase & Catalog ---
    'Produk Unggulan': 'Featured Products',
    'Lini Produk Bahan Baku Alami': 'Natural Raw Material Product Lines',
    'Geser ke samping untuk menelusuri 3 lini produk bahan baku alami kami beserta pilihan kemasan dan harganya.': 'Swipe sideways to explore our 3 natural raw material lines with packaging options and pricing.',
    'Tiga lini bahan baku alami Grade A siap pasok dari kemasan 1 kg hingga partai besar industri.': 'Three Grade A natural raw material lines ready to supply from 1 kg packs to bulk industrial scale.',
    'Semua →': 'All →',
    'Semua Produk →': 'All Products →',
    'Harga mulai': 'Starting from',
    'Hubungi Sales': 'Contact Sales',
    'Hubungi untuk Penawaran': 'Contact for Quote',
    'Min. Order (MOQ)': 'Min. Order (MOQ)',
    'Detail': 'Details',
    '100% Alami Grade A': '100% Natural Grade A',
    'Tanpa bahan kimia tambahan': 'No added synthetic chemicals',
    '1 kg hingga Jumbo Bag': '1 kg to Jumbo Bag',
    'Siap eceran, grosir & custom B2B': 'Ready for retail, wholesale & custom B2B',
    'Kirim Seluruh Indonesia': 'Nationwide & Export Shipping',
    'Tersedia sampel uji & pasokan rutin': 'Test samples & routine supply available',
    'Bandingkan & Hitung Dosis': 'Compare & Calculate Dosage',
    'Produk Pilihan Nusantara': 'Indonesian Selected Materials',
    'Produk Bahan Baku Alami PT Borneo Island': 'PT Borneo Island Natural Raw Materials',
    'Jelajahi 3 lini produk bahan baku alami lengkap dengan foto, pilihan ukuran kemasan (1 kg hingga Jumbo Bag), spesifikasi teknis, dan estimasi pemakaian.': 'Explore 3 natural raw material lines complete with photos, packaging sizes (1 kg to Jumbo Bag), technical specifications, and dosage estimates.',
    'Tampilkan Semua ✕': 'Show All ✕',
    'Tampilkan Semua Produk': 'Show All Products',
    'Produk tidak ditemukan': 'No products found',
    'Coba gunakan kata kunci lain atau reset filter pencarian Anda.': 'Try another keyword or reset your search filters.',
    'Komposisi': 'Composition',
    'Kadar Air': 'Moisture Content',
    'Asal': 'Origin',
    'Pilih Kemasan:': 'Choose Packaging:',
    'Pesan Varian': 'Order Variant',
    'Detail Produk': 'Product Details',
    'Spesifikasi & Cara Pakai': 'Specs & Usage Guide',
    'Ringkasan 3 Lini Produk': '3 Product Lines Summary',
    'Perbandingan Bahan Baku': 'Raw Materials Comparison',
    'Geser →': 'Swipe →',
    'Kemasan: 1 kg – Jumbo Bag': 'Packaging: 1 kg – Jumbo Bag',
    'Kemasan: 1 kg – Jumbo': 'Packaging: 1 kg – Jumbo',
    'Kemasan: 1 kg – Custom': 'Packaging: 1 kg – Custom',
    'Halus 10–50 µm · Kasar 50–100 µm': 'Fine 10–50 µm · Coarse 50–100 µm',
    'Bahan Baku Siap Olah': 'Ready-to-Process Raw Material',
    'Kaya kalsium karbonat (CaCO₃) alami, kadar air maks. 2%. Ideal untuk pengapuran tanah masam, perkebunan, peternakan, dan industri.': 'Rich in natural calcium carbonate (CaCO₃), max. 2% moisture. Ideal for acidic soil liming, plantations, livestock, and industry.',
    'Bahan baku bonggol jagung kering alami pilihan — dapat diolah menjadi Bubuk Bonggol Jagung, Briket Biomassa, maupun Cat Litter organik.': 'Selected natural dried corncob raw material — ready to process into Corncob Powder, Biomass Briquettes, or Organic Cat Litter.',
    'Kering higienis & kaya serat/tanin alami untuk campuran pupuk organik, budidaya perikanan, pakan ternak, hingga formulasi bio-material.': 'Hygienically dried & rich in natural fiber/tannins for organic fertilizer, aquaculture, animal feed, and bio-material formulations.',

    // --- DB Product Names, Categories, Badges, Taglines & Descriptions ---
    'Bubuk Cangkang Kerang Alami': 'Natural Seashell Powder',
    'Bubuk Cangkang Kerang': 'Seashell Powder',
    'Cangkang Kerang': 'Seashell',
    'Kapur Pertanian & Mineral Alami': 'Agricultural Lime & Natural Mineral',
    '100% Cangkang Kerang Alami · Kaya Kalsium Karbonat · Grade A': '100% Natural Seashells · Rich in Calcium Carbonate · Grade A',
    'Cangkang kerang putih pilihan diolah secara higienis menjadi bubuk halus (10–50 µm) dan kasar (50–100 µm). Kaya kalsium karbonat alami tanpa bahan kimia tambahan untuk menetralkan pH tanah asam, pakan ternak, dan industri.': 'Selected white seashells hygienically processed into fine (10–50 µm) and coarse (50–100 µm) powder. Rich in natural calcium carbonate with zero synthetic chemicals for soil pH neutralization, livestock feed, and industrial use.',
    '100% cangkang kerang alami tanpa bahan kimia tambahan': '100% natural seashells with zero added chemicals',
    'Halus 10–50 mikron & Kasar 50–100 mikron': 'Fine 10–50 microns & Coarse 50–100 microns',
    'Putih keabu-abuan alami': 'Natural off-white / light grey',
    'Maks. 2%': 'Max. 2%',
    'Grade A: bersih, tidak berbau, tanpa kontaminan signifikan': 'Grade A: clean, odorless, free of significant contaminants',
    'Indonesia (Kalimantan Selatan)': 'Indonesia (South Kalimantan)',
    '24 bulan (simpan di tempat kering & tertutup)': '24 months (store in a dry, sealed place)',
    'Kandungan Kalsium Karbonat (CaCO₃) alami tinggi — ringkasan & dokumen hasil uji laboratorium tersedia atas permintaan resmi.': 'High natural Calcium Carbonate (CaCO₃) content — lab test summary & documentation available upon formal request.',
    'Kontrol mutu internal Grade A · dokumen legalitas pengiriman & COA disiapkan sesuai kebutuhan pembeli domestik maupun ekspor.': 'Internal Grade A quality control · shipping legality & COA documents prepared for domestic and export buyers.',
    'Kandungan Utama': 'Main Content',
    'Kalsium Karbonat (CaCO₃) Alami': 'Natural Calcium Carbonate (CaCO₃)',
    'Pilihan Ukuran Butir': 'Particle Size Options',
    'Halus (10–50 mikron) & Kasar (50–100 mikron)': 'Fine (10–50 microns) & Coarse (50–100 microns)',
    'Maksimal 2% (kering, tidak menggumpal)': 'Max. 2% (dry, non-clumping)',
    'Standar Kebersihan': 'Hygiene Standard',
    'Grade A — dicuci, dikeringkan, diayak higienis, tidak berbau': 'Grade A — washed, dried, hygienically sieved, odorless',
    'Pouch 1 kg, Karung 25 kg, Karung 50 kg, Jumbo Bag 1 Ton & Custom': '1 kg Pouch, 25 kg Sack, 50 kg Sack, 1-Ton Jumbo Bag & Custom',

    'Bonggol Jagung Kering Alami': 'Natural Dried Corncobs',
    'Bonggol Jagung Kering': 'Dried Corncobs',
    'Bonggol Jagung': 'Corncobs',
    'Bahan Baku Biomassa Alami': 'Natural Biomass Raw Material',
    'Bahan Baku Biomassa': 'Biomass Raw Material',
    '100% Bonggol Jagung Kering Pilihan · Siap Diolah Menjadi Bubuk, Briket & Cat Litter': '100% Selected Dried Corncobs · Ready to Process into Powder, Briquettes & Cat Litter',
    'Bonggol jagung kering 100% alami pilihan yang bersih dan berkadar air rendah. Dijual dalam bentuk bahan baku bonggol jagung siap olah yang dapat diproduksi lebih lanjut menjadi bubuk bonggol jagung, briket biomassa, maupun cat litter organik.': '100% selected natural dried corncobs, clean and low moisture. Supplied as ready-to-process raw corncobs suitable for corncob powder, biomass briquettes, and organic cat litter.',
    '100% bonggol jagung kering alami tanpa campuran bahan kimia': '100% natural dried corncobs with zero added chemicals',
    'Bonggol Jagung Kering Utuh (tersedia opsi cacah sesuai permintaan partai besar)': 'Whole Dried Corncobs (crushed option available for bulk orders)',
    'Krem keemasan alami bonggol jagung kering': 'Natural golden cream dried corncob color',
    'Rendah terkontrol (kering optimal, bebas jamur & siap simpan)': 'Controlled low moisture (optimally dried, mold-free & storage-ready)',
    'Grade A — bersih dari sisa biji/kotoran, kering merata, lolos sortir': 'Grade A — free of kernels/impurities, evenly dried, strictly sorted',
    '18–24 bulan (simpan di tempat kering & berventilasi baik)': '18–24 months (store in a dry, well-ventilated place)',
    'Bentuk Produk Dijual': 'Supplied Product Form',
    'Bonggol Jagung Kering Alami (bahan baku siap olah)': 'Natural Dried Corncobs (ready-to-process raw material)',
    'Potensi Hasil Olahan': 'Processing Potential',
    'Dapat diolah menjadi Bubuk Bonggol Jagung, Briket Biomassa, dan Cat Litter Organik': 'Can be processed into Corncob Powder, Biomass Briquettes, and Organic Cat Litter',
    'Selulosa, hemiselulosa & lignin alami berdaya serap dan nilai kalor tinggi': 'Natural cellulose, hemicellulose & lignin with high absorbency and calorific value',
    '1 kg, 10 kg, 25 kg, 50 kg, Jumbo Bag & pengiriman curah partai besar': '1 kg, 10 kg, 25 kg, 50 kg, Jumbo Bag & bulk delivery',

    'Bubuk Daun Pisang Kering': 'Dried Banana Leaf Powder',
    'Daun Pisang Kering': 'Dried Banana Leaf',
    'Daun Pisang': 'Banana Leaf',
    'Bahan Baku Organik & Botanikal': 'Organic & Botanical Raw Material',
    'Produk Alami': 'Natural Product',
    '100% Daun Pisang Kering Pilihan · Alami, Higienis & Kaya Serat Organik': '100% Selected Dried Banana Leaves · Natural, Hygienic & Rich in Organic Fiber',
    'Terbuat dari 100% daun pisang kering pilihan yang disortir, dicuci, dikeringkan terkontrol, dan digiling halus higienis. Kaya serat organik & senyawa alami untuk pertanian organik, perikanan, pakan ternak, dan bahan baku produk olahan.': 'Made from 100% selected dried banana leaves — sorted, washed, controlled-dried, and hygienically milled. Rich in organic fiber & natural compounds for organic farming, aquaculture, animal feed, and eco-materials.',
    '100% daun pisang kering alami tanpa pengawet & tanpa bahan kimia': '100% natural dried banana leaves with no preservatives or chemicals',
    'Bubuk Halus–Sedang (ukuran mesh dapat disesuaikan permintaan)': 'Fine–Medium Powder (custom mesh sizes available on request)',
    'Hijau kecokelatan alami daun kering': 'Natural brownish-green dried leaf color',
    'Rendah terkontrol (kering optimal, tidak mudah berjamur)': 'Controlled low moisture (optimally dried, mold-resistant)',
    'Grade A — disortir bersih, pengeringan higienis, aroma daun alami': 'Grade A — cleanly sorted, hygienically dried, natural leaf aroma',
    '18 bulan (simpan di tempat kering, teduh & tertutup rapat)': '18 months (store in a dry, shaded, tightly sealed place)',
    'Bahan Baku': 'Raw Material',
    '100% Daun Pisang Kering Pilihan Nusantara': '100% Selected Indonesian Dried Banana Leaves',
    'Bentuk & Kehalusan': 'Form & Fineness',
    'Bubuk kering halus–sedang (custom mesh tersedia untuk partai besar)': 'Fine–medium dry powder (custom mesh available for bulk orders)',
    'Pengolahan': 'Processing',
    'Sortir bersih, pengeringan terkontrol, penggilingan & pengayakan higienis': 'Clean sorting, controlled drying, hygienic milling & sieving',
    'Pouch 1 kg, Pack 10 kg, Karung 25 kg, 50 kg, Jumbo Bag & Custom': '1 kg Pouch, 10 kg Pack, 25 kg & 50 kg Sacks, Jumbo Bag & Custom',

    // --- Company Profile & Production Capacity ---
    'Skala & Kesiapan Pasokan': 'Scale & Supply Readiness',
    'Kapasitas Produksi': 'Production Capacity',
    'Kapasitas produksi maksimal per bulan lintas 3 lini produk alami (tergantung spesifikasi), siap kirim ke seluruh Indonesia & kebutuhan ekspor.': 'Maximum monthly production capacity across 3 natural product lines (spec-dependent), ready for nationwide Indonesia and export shipping.',
    'Kapasitas / Bulan': 'Capacity / Month',
    'Rutin domestik & siap ekspor': 'Routine domestic & export-ready',
    'Minimal Order': 'Minimum Order',
    'Atau sesuai kesepakatan (tersedia paket 1 kg & 5 kg untuk sampel/eceran)': 'Or by agreement (1 kg & 5 kg packs available for samples/retail)',
    'Lini Produk': 'Product Lines',
    '3 lini produk': '3 product lines',
    'Cangkang Kerang · Bonggol Jagung Kering · Daun Pisang Kering': 'Seashell · Dried Corncobs · Dried Banana Leaves',
    'Kemasan': 'Packaging',
    '1 kg, 5 kg, 10 kg, 25 kg, 50 kg, Jumbo Bag, hingga kemasan custom OEM': '1 kg, 5 kg, 10 kg, 25 kg, 50 kg, Jumbo Bag, up to custom OEM packaging',
    'Mengolah potensi alam lokal menjadi bahan baku bernilai tinggi.': 'Transforming local natural resources into high-value raw materials.',
    'PT Borneo Island mengolah hasil samping pesisir dan pertanian Nusantara — cangkang kerang putih, bonggol jagung, serta daun pisang kering pilihan — secara higienis menjadi bahan baku alami Grade A yang bersih, rendah kadar air, dan ramah lingkungan untuk pertanian, perkebunan, peternakan, hewan peliharaan, energi biomassa, dan industri.': 'PT Borneo Island hygienically processes Indonesian coastal and agricultural by-products — white seashells, dried corncobs, and selected banana leaves — into clean, low-moisture, eco-friendly Grade A raw materials for agriculture, plantations, livestock, pet care, biomass energy, and industry.',
    'Nama Usaha': 'Company Name',
    'Berdiri': 'Established',
    'Bidang Usaha': 'Business Field',
    'Pengolahan & Pemasok Bahan Baku Alami Berkelanjutan': 'Sustainable Natural Raw Materials Processing & Supply',
    'Produk Utama': 'Core Products',
    'Bubuk Cangkang Kerang Alami, Bonggol Jagung Kering Alami, dan Bubuk Daun Pisang Kering': 'Natural Seashell Powder, Natural Dried Corncobs, and Dried Banana Leaf Powder',
    'Alamat Operasional': 'Operational Address',
    'Lihat bidang usaha & alamat lengkap': 'View business field & full address',
    'Tutup detail profil': 'Hide profile details',
    '100% Alami Tanpa Kimia': '100% Natural Chemical-Free',
    'Mutu Grade A': 'Grade A Quality',
    'Asli Indonesia': 'Authentic Indonesian',
    'Siap Kirim Nasional & Ekspor': 'Nationwide & Export Ready',

    // --- Team Section (Produsen & Developer) ---
    'Di Balik PT Borneo Island': 'Behind PT Borneo Island',
    'Tim Produsen & Developer': 'Producers & Developers Team',
    'Pilih tab di samping untuk mengenal pihak yang memproduksi bahan baku alami sekaligus pengembang website ini.': 'Select a tab to meet the producers behind our natural raw materials as well as the web development team.',
    'Produsen': 'Producers',
    'Developer': 'Developers',
    'Tim Produsen': 'Producers Team',
    'Tim Developer': 'Developers Team',
    'Ketuk untuk info lengkap': 'Tap for full details',
    'Tugas Utama': 'Key Tasks',
    'Tanggung Jawab Utama': 'Key Responsibilities',
    'Klik profil anggota di atas untuk melihat detail lainnya': 'Click any member profile above to view full details',
    '← Geser ke samping atau ketuk kartu untuk detail →': '← Swipe sideways or tap a card for details →',
    'Tim Produksi · Kalimantan Selatan': 'Production Team · South Kalimantan',
    'Dikelola Langsung dari Sortir Hingga Pengiriman': 'Managed Directly from Sorting to Delivery',
    'Seluruh lini bahan baku alami PT Borneo Island—Bubuk Cangkang Kerang, Bonggol Jagung Kering, dan Bubuk Daun Pisang Kering—diolah langsung oleh tim kami dengan sortir bahan murni, pengeringan kadar air rendah, serta pengemasan higienis siap kirim ke seluruh Indonesia.': 'All PT Borneo Island natural raw material lines—Seashell Powder, Dried Corncobs, and Dried Banana Leaf Powder—are processed directly by our team with strict purity sorting, low-moisture drying, and hygienic packaging ready for nationwide delivery.',
    'Sortir Grade A': 'Grade A Sorting',
    'Kadar Air ≤ 2%': 'Moisture ≤ 2%',
    'Kapasitas 100 Ton/Bln': '100 Tons/Mo Capacity',
    'Tim Digital · Pengembangan Website': 'Digital Team · Web Development',
    'Katalog Interaktif untuk Kemudahan Pemesanan': 'Interactive Catalog for Seamless Ordering',
    'Website katalog resmi PT Borneo Island dirancang agar petani, UMKM, toko tani, hingga mitra industri dapat melihat spesifikasi 3 lini produk, menghitung kebutuhan dosis, bertanya ke Asisten AI, dan memesan langsung via WhatsApp dengan nyaman di HP maupun desktop.': 'The official PT Borneo Island catalog website is designed so farmers, SMEs, agri-shops, and industrial partners can inspect specifications across 3 product lines, calculate dosages, ask our AI Assistant, and order directly via WhatsApp effortlessly on mobile or desktop.',
    'Ringan di HP & Desktop': 'Fast on Mobile & Desktop',
    'Kalkulator & Asisten AI': 'Calculator & AI Assistant',
    'Pemesanan Langsung WA': 'Direct WhatsApp Ordering',
    'Leader · Kepala Produksi & Mutu': 'Leader · Head of Production & Quality',
    'Memimpin tim produksi, menjaga standar Grade A, dan koordinasi pemasok.': 'Leads the production team, maintains Grade A standards, and coordinates suppliers.',
    'Sortir & Pengolahan': 'Sorting & Processing',
    'Menjaga pencucian, pengeringan kadar air rendah, dan kehalusan giling.': 'Oversees washing, low-moisture drying, and precision grinding fineness.',
    'Penjualan & Layanan Mitra': 'Sales & Partner Services',
    'Melayani pemesanan langsung, konsultasi kemasan, dan grosir B2B.': 'Handles direct orders, packaging consultation, and B2B wholesale accounts.',
    'Quality Control & Administrasi': 'Quality Control & Administration',
    'Memeriksa mutu akhir produk, pencatatan stok, dan administrasi pesanan.': 'Conducts final product QC, inventory tracking, and order administration.',
    'Pengemasan & Logistik': 'Packaging & Logistics',
    'Menangani kemasan 1 kg hingga Jumbo Bag & pengiriman seluruh Indonesia.': 'Manages 1 kg to Jumbo Bag packaging and nationwide Indonesia logistics.',
    'Lead Web Developer': 'Lead Web Developer',
    'Merancang arsitektur website, backend Laravel, dan fitur pemesanan.': 'Architects the web platform, Laravel backend, and ordering workflow.',
    'UI/UX & Frontend': 'UI/UX & Frontend',
    'Mendesain antarmuka, katalog interaktif, dan tampilan mobile ringkas.': 'Designs the interface, interactive catalog, and compact mobile layout.',
    'AI & Integrasi Sistem': 'AI & System Integration',
    'Mengembangkan Asisten AI, kalkulator dosis, dan panel admin.': 'Develops the AI Assistant, dosage calculator, and admin dashboard.',
    'Konten & Quality Assurance': 'Content & Quality Assurance',
    'Mengelola data katalog produk, uji tampilan HP, dan kelancaran alur.': 'Manages product catalog data, mobile UI testing, and user flow QA.',
    'Kalimantan Selatan': 'South Kalimantan',
    'Banjarmasin, Kalsel': 'Banjarmasin, South Kalimantan',

    // --- Advantages & 4-Step Processing Flow ---
    '✦ 3 Lini Bahan Baku Alami Indonesia': '✦ 3 Indonesian Natural Raw Material Lines',
    'Cangkang Kerang, Bonggol Jagung Kering, dan Daun Pisang Kering — seluruhnya diproses higienis standar mutu Grade A oleh PT Borneo Island.': 'Seashells, Dried Corncobs, and Dried Banana Leaves — all hygienically processed to Grade A standards by PT Borneo Island.',
    'Keunggulan Bisnis Kami': 'Our Business Advantages',
    'Alami, higienis, siap skala kecil hingga industri.': 'Natural, hygienic, ready from retail to industrial scale.',
    'Cangkang kerang, bonggol jagung, dan daun pisang kering murni dari alam Indonesia.': 'Pure seashells, corncobs, and dried banana leaves sourced from Indonesian nature.',
    'Kadar Air Rendah & Higienis': 'Low Moisture & Hygienic',
    'Pengeringan terkontrol agar tetap kering, tidak menggumpal, bebas jamur, dan awet disimpan.': 'Controlled drying keeps materials dry, non-clumping, mold-free, and long-lasting.',
    'Standar Mutu Grade A': 'Grade A Quality Standard',
    'Setiap produk melewati sortir ketat, penggilingan presisi, dan QC sebelum dikemas.': 'Every product passes strict sorting, precision milling, and QC before packaging.',
    'Kemasan Fleksibel & OEM': 'Flexible & OEM Packaging',
    'Tersedia 1 kg, 10 kg, karung 25–50 kg, hingga Jumbo Bag & private label B2B.': 'Available in 1 kg, 10 kg, 25–50 kg sacks, up to Jumbo Bags & B2B private label.',
    'Solusi Lintas Sektor': 'Cross-Sector Solutions',
    'Pertanian, perkebunan, peternakan, perikanan, briket biomassa, cat litter, & industri.': 'Agriculture, plantations, livestock, aquaculture, biomass briquettes, cat litter & industry.',
    'Transparansi Bukti Mutu': 'Transparent Quality Proof',
    'Ringkasan spesifikasi teknis, sampel uji, dan dukungan dokumen tersedia atas permintaan.': 'Technical spec summaries, test samples, and quality documentation available on request.',
    'Lihat 4 keunggulan lainnya': 'View 4 more advantages',
    'Tampilkan lebih ringkas': 'Show less',
    'Alur Pengolahan Higienis': 'Hygienic Processing Flow',
    'Dari Nusantara hingga Siap Kirim': 'From Indonesia to Ready-to-Ship',
    'Sortir Bahan Baku': 'Raw Material Sorting',
    'Memilih cangkang kerang, bonggol jagung, dan daun pisang pilihan dari pemasok lokal Nusantara.': 'Selecting quality seashells, corncobs, and banana leaves from local Indonesian suppliers.',
    'Cuci & Pengeringan': 'Washing & Drying',
    'Dibersihkan menyeluruh lalu dikeringkan terkontrol agar kadar air rendah & bebas jamur.': 'Thoroughly cleaned and controlled-dried for low moisture and zero mold.',
    'Giling & Proses Presisi': 'Precision Milling & Processing',
    'Diproses sesuai spesifikasi kehalusan bubuk maupun bahan baku siap olah.': 'Processed to exact powder mesh fineness or ready-to-process raw material specs.',
    'QC Grade A & Kemas': 'Grade A QC & Packaging',
    'Cek mutu ketat lalu dikemas kedap lembap mulai 1 kg, karung 25–50 kg, hingga Jumbo Bag.': 'Strict QC inspection followed by moisture-sealed packing from 1 kg and 25–50 kg sacks to Jumbo Bags.',

    // --- Video Tutorial Theater ---
    'Video Tutorial & Panduan': 'Video Tutorials & Guides',
    'Video Panduan Pemakaian': 'Usage Guide Videos',
    'Panduan Praktis Pemakaian': 'Practical Usage Guides',
    'Tonton tutorial pemakaian untuk pengapuran lahan, pengolahan bonggol jagung kering, hingga aplikasi bubuk daun pisang kering.': 'Watch practical usage tutorials for soil liming, dried corncob processing, and dried banana leaf powder application.',
    'Pilih salah satu dari 3 video produk di bawah untuk memutar langsung di tempat atau perbesar layar penuh.': 'Select one of the 3 product videos below to play inline or expand to fullscreen.',
    'Buka Kalkulator Dosis →': 'Open Dosage Calculator →',
    'Ringkasan Cepat': 'Quick Summary',
    'Lihat Detail & Pesan Produk': 'View Details & Order Product',
    '▶ Putar di Sini': '▶ Play Inline',
    '▶ Putar Video Tutorial': '▶ Play Tutorial Video',
    '⏹ Kembali ke Sampul': '⏹ Back to Cover',
    '▶ Aktif': '▶ Active',
    '● Diputar': '● Playing',
    '⏸ Jeda': '⏸ Pause',
    '▶ Lanjut': '▶ Resume',
    '✕ Tutup': '✕ Close',
    'Keluar': 'Exit',
    'Ketuk untuk putar langsung di sini': 'Tap to play right here',
    '4 Langkah': '4 Steps',
    '4 Langkah Pengapuran Lahan': '4 Steps to Soil Liming',
    '4 Langkah Olah Bonggol Jagung': '4 Steps to Process Corncobs',
    '4 Langkah Aplikasi Daun Pisang': '4 Steps to Apply Banana Leaf Powder',
    'Pengapuran Lahan': 'Soil Liming',
    'Cara Pengapuran Lahan Sawah & Kebun dengan Bubuk Cangkang Kerang': 'How to Lime Rice Fields & Plantations with Seashell Powder',
    'Panduan 4 langkah praktis menaikkan pH tanah asam secara alami': 'Practical 4-step guide to raise acidic soil pH naturally',
    'Potensi Pengolahan Bonggol Jagung Kering: Bubuk, Briket & Cat Litter': 'Dried Corncob Processing Potential: Powder, Briquettes & Cat Litter',
    'Cara memanfaatkan bahan baku bonggol jagung kering menjadi 3 produk bernilai tinggi': 'How to turn dried corncobs into 3 high-value derivative products',
    'Cara Aplikasi & Penyimpanan Bubuk Daun Pisang Kering': 'How to Apply & Store Dried Banana Leaf Powder',
    'Memaksimalkan manfaat serat & unsur organik untuk pertanian dan perikanan': 'Maximizing organic fiber & natural tannins for farming and aquaculture',
    'Cek pH Tanah': 'Check Soil pH',
    'Ukur keasaman lahan menggunakan pH meter tanah untuk memastikan lahan asam (pH < 6) dan menentukan dosis tepat.': 'Measure soil acidity with a soil pH meter to confirm acidic soil (pH < 6) and determine the exact dosage.',
    'Tebar Merata di Lahan': 'Spread Evenly Across Land',
    'Taburkan bubuk cangkang kerang secara merata ke seluruh permukaan lahan sesuai takaran uji tanah (umumnya 1–2 ton/ha).': 'Spread seashell powder evenly across the field surface according to soil test dosage (typically 1–2 tons/ha).',
    'Aduk ke Lapisan Olah': 'Mix into Topsoil Layer',
    'Cangkul atau bajak tipis agar bubuk tercampur dengan lapisan tanah sedalam 15–20 cm sehingga bereaksi optimal.': 'Till lightly so the powder blends 15–20 cm into the topsoil layer for optimal neutralization.',
    'Diamkan 2–4 Minggu': 'Rest for 2–4 Weeks',
    'Tunggu sekitar 2–4 minggu sebelum penanaman atau pemupukan lanjutan agar pH tanah stabil dan unsur hara optimal.': 'Wait 2–4 weeks before planting or fertilizing so soil pH stabilizes and nutrient uptake peaks.',
    'Tentukan Target Produk Olahan': 'Choose Target Derivative Product',
    'Pencacahan / Pengarangan': 'Crushing / Carbonization',
    'Pengayakan / Pencetakan': 'Sieving / Molding',
    'Simpan Stok di Ruang Kering': 'Store Stock in a Dry Room',
    'Tentukan Kebutuhan Aplikasi': 'Define Application Need',
    'Takar Sesuai Formula': 'Measure by Formula',
    'Aduk Merata / Fermentasi': 'Mix Evenly / Ferment',
    'Simpan Kering & Tertutup': 'Store Dry & Sealed',

    // --- Cross Sectors & Reviews ---
    'Aplikasi Lintas Sektor': 'Cross-Sector Applications',
    'Cocok untuk Berbagai Sektor': 'Built for Diverse Industries',
    'Pertanian & Perkebunan': 'Agriculture & Plantations',
    'Bahan Baku Cat Litter': 'Cat Litter Raw Material',
    'Bahan Baku Briket Biomassa': 'Biomass Briquette Raw Material',
    'Perikanan & Pupuk Organik': 'Aquaculture & Organic Fertilizer',
    'Peternakan & Pakan': 'Livestock & Animal Feed',
    'Industri & Custom OEM': 'Industrial & Custom OEM',
    'Kata Pelanggan Kami': 'What Our Customers Say',
    'Kata pelanggan tentang kami.': 'What customers say about us.',
    'Pengalaman nyata petani, kelompok tani, peternak, toko pertanian, dan mitra usaha yang menggunakan produk bahan baku alami PT Borneo Island.': 'Real experiences from farmers, farming groups, breeders, agri-shops, and business partners using PT Borneo Island natural raw materials.',
    'Lihat Semua & Tulis Ulasan →': 'View All & Write a Review →',
    '✎ Tulis': '✎ Write',
    '✎ Tulis Ulasan': '✎ Write a Review',
    'Semua': 'All',
    'Pertanian': 'Agriculture',
    'Perkebunan': 'Plantations',
    'Petshop & Cat Litter': 'Petshop & Cat Litter',
    'Energi & Briket': 'Energy & Briquettes',
    'Energi & Briket Biomassa': 'Energy & Biomass Briquettes',
    'Perikanan & Organik': 'Aquaculture & Organic',
    'Peternakan': 'Livestock',
    'Toko & Kelompok Tani': 'Agri-Shops & Farmer Groups',
    'Produk Olahan': 'Processed Products',
    'Distributor / Toko Tani': 'Distributor / Agri-Shop',
    'Industri & B2B': 'Industrial & B2B',
    'Bahan Bangunan': 'Building Materials',
    'Lainnya': 'Others',
    'Bagikan Pengalaman Anda': 'Share Your Experience',
    'Tulis Ulasan Pelanggan': 'Write a Customer Review',
    'Nama Lengkap *': 'Full Name *',
    'Usaha / Kota *': 'Business / City *',
    'Sektor Penggunaan *': 'Usage Sector *',
    'Rating *': 'Rating *',
    'Produk yang Digunakan': 'Product Used',
    'Ulasan Anda *': 'Your Review *',
    'Ulasan akan ditinjau admin sebelum ditampilkan di halaman ulasan.': 'Reviews are moderated by admin before being published.',
    'Batal': 'Cancel',
    'Kirim Ulasan': 'Submit Review',
    'Belum ada ulasan': 'No reviews yet',

    // --- CTA Banner ---
    'Pemesanan Langsung': 'Direct Ordering',
    'Kebutuhan bahan baku alami Anda siap dipesan langsung.': 'Your natural raw material supply is ready to order directly.',
    'Tersedia 1 kg hingga Jumbo Bag — bubuk cangkang kerang, bonggol jagung kering, dan bubuk daun pisang kering siap kirim ke seluruh Indonesia.': 'Available from 1 kg to Jumbo Bags — seashell powder, dried corncobs, and dried banana leaf powder ready to ship nationwide & export.',
    'Chat WhatsApp': 'WhatsApp Chat',
    'Hubungi via WhatsApp': 'Contact via WhatsApp',

    // --- Dosage Calculator ---
    'Alat Hitung Cepat': 'Quick Estimator',
    'Kalkulator Kebutuhan Pengapuran': 'Soil Liming Dosage Calculator',
    'Hitung estimasi bubuk cangkang kerang & jumlah karung sesuai luas lahan Anda.': 'Estimate seashell powder quantity & required sacks for your land area.',
    'Hektar (ha)': 'Hectares (ha)',
    'Meter² (m²)': 'Square Meters (m²)',
    'Luas Lahan': 'Land Area',
    'Kondisi Keasaman Tanah (pH)': 'Soil Acidity Level (pH)',
    'Agak Asam': 'Slightly Acidic',
    'Asam Sedang': 'Moderately Acidic',
    'Sangat Asam': 'Highly Acidic',
    'Ukuran Kemasan': 'Packaging Size',
    'Karung 25 kg': '25 kg Sack',
    'Karung 50 kg': '50 kg Sack',
    'Jumbo 1 Ton': '1-Ton Jumbo',
    'Estimasi Kebutuhan': 'Estimated Requirement',
    'Jumlah Kemasan': 'Pack Count',
    'Perkiraan Jumlah Kemasan': 'Estimated Pack Count',
    'Pesan Sesuai Hitungan': 'Order Calculated Amount',
    '*Estimasi panduan awal; sesuaikan dengan hasil uji pH tanah Anda.': '*Initial guideline estimate; adjust based on your soil pH test.',

    // --- Product Detail Page ---
    'Pilih Produk Lainnya': 'Switch Other Products',
    '● Sedang dilihat': '● Currently viewing',
    'Lihat detail →': 'View details →',
    'Perbesar ⤢': 'Zoom ⤢',
    'Pesan Produk Ini': 'Order This Product',
    'Pre-Order Produk Ini': 'Pre-Order This Product',
    'Siap Kirim': 'Ready to Ship',
    '● Siap Kirim': '● Ready to Ship',
    '● Pre-Order': '● Pre-Order',
    '● Sesuai Pesanan': '● Made to Order',
    'Kemasan / Varian': 'Packaging / Variant',
    '✓ Memenuhi MOQ': '✓ Meets MOQ',
    'Pilih cepat:': 'Quick pick:',
    'Sesuaikan MOQ': 'Match MOQ',
    'No. WhatsApp / Telepon *': 'WhatsApp / Phone Number *',
    'Kota / Alamat Tujuan': 'Destination City / Full Address',
    'Lacak Lokasi Saya': 'Detect My Location',
    'Tulis alamat lengkap pengiriman atau klik Lacak Lokasi Saya...': 'Enter full delivery address or click Detect My Location...',
    '+ Tambah perusahaan, kegunaan & catatan (opsional)': '+ Add company, usage & notes (optional)',
    '− Sembunyikan kolom opsional': '− Hide optional fields',
    'Perusahaan / Kelompok Tani': 'Company / Farmer Group',
    'Kegunaan': 'Usage Sector',
    'Catatan Pesanan': 'Order Notes',
    'Jadwal pengiriman atau catatan tambahan...': 'Preferred shipping schedule or extra notes...',
    'Total berat': 'Total weight',
    'Estimasi harga': 'Estimated price',
    'Pesan via WhatsApp': 'Order via WhatsApp',
    'Pesanan otomatis tercatat di sistem dengan kode lacak & langsung dilanjutkan ke WhatsApp.': 'Orders are automatically recorded with a tracking code & opened directly in WhatsApp.',
    'Spesifikasi & Kandungan': 'Specifications & Contents',
    'Bentuk / Varian': 'Form / Variants',
    'Warna': 'Color',
    'Lihat spesifikasi & deskripsi lengkap': 'View full specifications & description',
    'Tutup detail spesifikasi': 'Hide specification details',
    'Keunggulan Produk': 'Product Advantages',
    'Aplikasi & Penggunaan': 'Applications & Uses',
    'Bukti Mutu & Kualitas': 'Quality Proof & Assurance',
    'Hasil Uji Laboratorium': 'Laboratory Test Info',
    'Sertifikasi & Kontrol Mutu': 'Certification & Quality Control',
    'Masa Simpan': 'Shelf Life',
    'Lihat sertifikasi & masa simpan': 'View certification & shelf life',
    'Ringkas bukti mutu': 'Hide quality details',
    '🌽 Potensi Pengolahan Bahan Baku': '🌽 Raw Material Processing Potential',
    'Dapat Diolah Menjadi 3 Produk Bernilai Tinggi': 'Processable into 3 High-Value Products',
    'Pesan Bahan Baku →': 'Order Raw Material →',
    'Potensi Olahan 01': 'Derivative Potential 01',
    'Potensi Olahan 02': 'Derivative Potential 02',
    'Potensi Olahan 03': 'Derivative Potential 03',
    'Bubuk Bonggol Jagung': 'Corncob Powder',
    'Briket Bonggol Jagung': 'Corncob Briquettes',
    'Cat Litter (Pasir Kucing)': 'Organic Cat Litter',
    'Spesifikasi Khusus & Partai Besar': 'Custom Specifications & Bulk Orders',
    'Butuh Kehalusan Mesh atau Kemasan Custom?': 'Need Custom Mesh Fineness or Packaging?',
    'Melayani penyesuaian mesh bubuk daun pisang kering, sampel 1 kg, hingga pasokan rutin industri.': 'We accommodate custom banana leaf powder mesh sizes, 1 kg samples, and regular industrial supply.',
    'Pesan Sampel & Custom →': 'Order Samples & Custom →',
    'Pengalaman Pembeli': 'Buyer Experiences',
    'Ulasan Pembeli': 'Customer Reviews',
    'Semua Ulasan →': 'All Reviews →',
    'Salin Kode': 'Copy Code',
    'Tersalin ✓': 'Copied ✓',
    '📍 Lacak Pesanan →': '📍 Track Order →',
    'Buka WhatsApp →': 'Open WhatsApp →',

    // --- Buyer Order Tracking Page (Redesigned!) ---
    'Pelacakan Pengiriman Real-Map': 'Real-Map Shipment Tracking',
    'Pelacakan Langsung Aktif': 'Live Tracking Active',
    'Lacak Posisi Pesanan Anda': 'Track Your Order Location',
    'Pantau lokasi terkini, sisa jarak tempuh, dan riwayat perjalanan paket Anda di peta.': 'Monitor your package\'s live location, remaining distance, and full journey timeline on the map.',
    'Masukkan kode pesanan Anda untuk melihat posisi paket saat ini di peta, estimasi sisa jarak, dan status pengantaran secara transparan.': 'Enter your order code to view your live package location on the map, remaining distance, and transparent delivery progress.',
    'Masukkan kode pesanan, misal: SMP-202612-002': 'Enter order code, e.g. SMP-202612-002',
    'Cek kode lain, misal: SMP-202612-002': 'Check another code, e.g. SMP-202612-002',
    'Lacak Sekarang': 'Track Now',
    'Lacak': 'Track',
    'Kode terakhir Anda:': 'Your recent codes:',
    'Coba Kode Lain': 'Try Another Code',
    'Tanya via WhatsApp →': 'Ask via WhatsApp →',
    'Pesanan Anda Sudah Tiba & Selesai': 'Your Order Has Arrived & Completed',
    'Paket Sedang Transit Mendekati Lokasi Anda': 'Package in Transit Approaching Your Area',
    'Paket Sedang Dalam Perjalanan ke Alamat Anda': 'Package is On the Way to Your Address',
    'Pesanan Sedang Dikemas & Dicek Mutu Grade A': 'Order is Being Packed & Grade A QC Checked',
    'Pesanan Ini Telah Dibatalkan': 'This Order Has Been Cancelled',
    'Pesanan Anda Telah Diterima di Gudang Kami': 'Your Order Has Been Received at Our Warehouse',
    'Posisi terkini:': 'Current location:',
    'Estimasi Tiba': 'Estimated Arrival',
    'Sesuai jadwal kirim': 'Per delivery schedule',
    '↻ Refresh': '↻ Refresh',
    'Pesanan Diterima': 'Order Received',
    'Sedang Dikemas': 'Being Packed',
    'Dalam Pengiriman': 'In Transit',
    'Transit / Menuju Tujuan': 'Transit / Heading to Destination',
    'Tiba & Selesai': 'Delivered & Completed',
    'Dibatalkan': 'Cancelled',
    'Pesanan Dibatalkan': 'Order Cancelled',
    'Diterima': 'Received',
    'Pesanan tercatat': 'Order recorded',
    'Dikemas': 'Packed',
    'Sortir & QC Grade A': 'Sorting & Grade A QC',
    'Dikirim': 'Shipped',
    'Dalam perjalanan': 'On the way',
    'Diterima pembeli': 'Received by buyer',
    'Dari Gudang': 'From Warehouse',
    'Tujuan Anda': 'Your Destination',
    'Menunggu konfirmasi alamat': 'Awaiting address confirmation',
    'Menunggu konfirmasi': 'Awaiting confirmation',
    'Peta Lokasi Paket': 'Live Package Map',
    'Posisi Paket Terkini': 'Current Package Position',
    '🚚 Posisi Paket': '🚚 Package',
    '🗺️ Semua Rute': '🗺️ Full Route',
    '📍 Tujuan': '📍 Destination',
    '⛶ Full': '⛶ Fullscreen',
    '✕ Tutup Full': '✕ Exit Full',
    'Gudang Asal': 'Origin Warehouse',
    'Titik Awal (Gudang)': 'Origin Point (Warehouse)',
    'Tujuan Pengiriman': 'Delivery Destination',
    'Posisi Terkini': 'Current Position',
    'Paket Sekarang': 'Current Package',
    'Menyimpan & menyiapkan WhatsApp...': 'Saving & opening WhatsApp...',
    'Pastikan penulisan kode pesanan sudah benar (cek pesan WhatsApp konfirmasi Anda), atau hubungi tim sales kami untuk bantuan.': 'Please double-check your order code (from your WhatsApp confirmation message), or contact our sales team for help.',
    'Ketuk titik riwayat untuk fokus peta': 'Tap any timeline point to focus map',
    'Riwayat Perjalanan': 'Delivery Journey',
    'Detail Checkpoint': 'Checkpoint Details',
    'Terbaru': 'Latest',
    'Lihat Peta': 'View on Map',
    'Detail Pesanan Anda': 'Your Order Details',
    '💬 Hubungi Sales via WhatsApp': '💬 Contact Sales via WhatsApp',
    'Tujuan': 'Destination',
    'Ekspedisi / Kurir': 'Courier / Carrier',
    'No. Resi': 'Tracking Number',
    'Salin': 'Copy',
    'Coba Lacak Langsung': 'Try Live Tracking',
    'Lihat Contoh Peta & Status Pengiriman': 'Explore Sample Map & Delivery Status',
    'Klik salah satu kode di bawah untuk melihat tampilan peta': 'Click any code below to preview the live map tracking view',
    'Buka Peta Lacak': 'Open Tracking Map',
    'Cara Kerja Pelacakan Pembeli': 'How Buyer Tracking Works',
    '4 Tahap Transparan dari Gudang ke Alamat Anda': '4 Transparent Stages from Warehouse to Your Door',
    '01 · Pesanan Diterima': '01 · Order Received',
    'Setiap order otomatis mendapat kode unik untuk dilacak kapan saja.': 'Every order automatically receives a unique code you can track anytime.',
    '02 · Dikemas & QC': '02 · Packed & QC',
    'Produk ditimbang, dicek mutu Grade A, dan dikemas kedap lembap.': 'Products are weighed, Grade A QC checked, and moisture-sealed.',
    '03 · Pantau di Peta': '03 · Track on Live Map',
    'Lihat posisi truk, jalur yang dilalui, serta sisa jarak ke alamat Anda.': 'See the truck position, route traveled, and remaining distance to your address.',
    '04 · Tiba & Selesai': '04 · Arrived & Done',
    'Konfirmasi paket tiba lengkap dengan riwayat waktu tiap checkpoint.': 'Delivery arrival confirmed with complete timestamped checkpoint history.',

    // --- Contact & Inquiry (RFQ) Page ---
    'Hubungi Kami & Penawaran Harga': 'Contact Us & Price Quote (RFQ)',
    'Kontak PT Borneo Island': 'Contact PT Borneo Island',
    'Ajukan permintaan penawaran harga (RFQ) atau konsultasi langsung dengan tim sales kami.': 'Submit a price quotation request (RFQ) or consult directly with our sales team.',
    'Form Inquiry & Penawaran (RFQ)': 'Inquiry & Quotation Form (RFQ)',
    'Minta Penawaran Harga atau Hubungi Tim Sales': 'Request a Price Quote or Contact Sales',
    'Jenis Keperluan': 'Inquiry Type',
    'Penawaran Harga': 'Price Quote (RFQ)',
    'Tanya Tim Sales': 'Ask Sales Team',
    'Tanya Sales': 'Ask Sales',
    'Perusahaan / Usaha / Kelompok Tani': 'Company / Business / Farmer Group',
    'Email (Opsional)': 'Email (Optional)',
    'Produk yang Diminta': 'Requested Product',
    'Topik / Produk Terkait (Opsional)': 'Related Topic / Product (Optional)',
    'Semua Lini Produk / Konsultasi': 'All Product Lines / Consultation',
    'Kemasan / Varian (Opsional)': 'Packaging / Variant (Optional)',
    'Sesuai rekomendasi tim sales': 'As recommended by sales team',
    'Semua kemasan / konsultasi dengan sales': 'All packaging / consult with sales',
    'Sektor / Kegunaan': 'Sector / Usage',
    'Alamat Lengkap': 'Full Address',
    'Alamat Lengkap / Kota Tujuan': 'Full Address / Destination City',
    'Alamat / Kota (Opsional)': 'Address / City (Optional)',
    'Detail Permintaan Penawaran / Pesan': 'Quotation Request Details / Message',
    'Detail Permintaan Penawaran Harga': 'Price Quotation Details',
    'Pertanyaan untuk Tim Sales': 'Question for Sales Team',
    'Perkiraan total berat': 'Estimated total weight',
    'Estimasi awal (sebelum diskon grosir)': 'Initial estimate (before wholesale discount)',
    'Kirim & Hubungi Tim Sales (WA)': 'Send & Contact Sales (WhatsApp)',
    'Otomatis tercatat di sistem dengan kode referensi resmi & langsung terhubung ke WhatsApp Tim Sales.': 'Automatically logged with an official reference code & connected directly to Sales WhatsApp.',
    'WhatsApp Tim Sales': 'Sales Team WhatsApp',
    'Respons cepat untuk negosiasi harga grosir, stok, dan jadwal pengiriman.': 'Fast response for wholesale pricing, stock checks, and shipping schedules.',
    'Chat via WhatsApp': 'Chat on WhatsApp',
    'Email Resmi Penawaran': 'Official Quotation Email',
    'Untuk surat penawaran resmi B2B, dokumen COA/uji lab, dan kerja sama distribusi.': 'For official B2B quotations, COA/lab test documents, and distribution partnerships.',
    'Kirim Email': 'Send Email',
    'Alamat & Jam Layanan': 'Address & Service Hours',
    'Pesan Produk Sekarang': 'Order Products Directly',
    'Sudah menentukan varian kemasan? Pilih produk di bawah untuk langsung memesan di halaman produk.': 'Already picked a packaging variant? Select a product below to order directly.',
    'Pesan langsung →': 'Order directly →',
    'Pre-order →': 'Pre-order →',
    'Sesuaikan': 'Adjust',
    'Buka WhatsApp Sales →': 'Open Sales WhatsApp →',
    'Lanjut ke WhatsApp Sales →': 'Continue to Sales WhatsApp →',
    'Penawaran khusus tim sales': 'Custom quote from sales team',

    // --- AI Chat Page ---
    'Asisten AI PT Borneo Island': 'PT Borneo Island AI Assistant',
    'Siap membantu produk, dosis & harga': 'Ready to help with products, dosage & pricing',
    '3 Produk & harga': '3 Products & pricing',
    'Potensi bonggol jagung': 'Corncob potential',
    'Dosis cangkang kerang': 'Seashell dosage',
    'Tulis pertanyaan Anda di sini...': 'Type your question here...',
    'Mulai percakapan baru': 'Start new conversation',
    'Kirim pesan': 'Send message',
    'Produk apa saja yang tersedia dan berapa harganya?': 'What products are available and what are the prices?',
    'Bonggol jagung kering dari PT Borneo Island bisa diolah menjadi apa saja?': 'What can PT Borneo Island dried corncobs be processed into?',
    'Apa kegunaan dan pilihan kemasan bubuk daun pisang kering?': 'What are the uses and packaging options for dried banana leaf powder?',
    'Bagaimana cara menghitung dosis bubuk cangkang kerang untuk lahan saya?': 'How do I calculate seashell powder dosage for my land?',
};

const PATTERN_RULES = [
    [/^Kode\s+([A-Z0-9-]+)\s+Tidak Ditemukan$/i, 'Code $1 Not Found'],
    [/^(\d+)\s+Varian$/i, '$1 Variants'],
    [/^Produk #(\d+)$/i, 'Product #$1'],
    [/^Anggota (\d+) dari (\d+)$/i, 'Member $1 of $2'],
    [/^Langkah (\d+)\s*\/\s*(\d+)$/i, 'Step $1 / $2'],
    [/^Langkah (\d+) dari (\d+)$/i, 'Step $1 of $2'],
    [/^(\d+)% selesai$/i, '$1% complete'],
    [/^(\d+) titik$/i, '$1 checkpoints'],
    [/^dari 5 · (\d+) ulasan$/i, 'out of 5 · $1 reviews'],
    [/^(\d+) ulasan terverifikasi$/i, '$1 verified reviews'],
    [/^Hingga (\d+) ton\/bln$/i, 'Up to $1 tons/mo'],
    [/^Kode:\s*(.+)$/i, 'Code: $1'],
    [/^Diperbarui\s+(.+)$/i, 'Updated $1'],
    [/^~([\d.,]+)\s*km · Asal → Tujuan$/i, '~$1 km · Origin → Destination'],
    [/^🚚 Sisa ±([\d.,]+)\s*km ke tujuan$/i, '🚚 ~$1 km left to destination'],
    [/^🚚 Sampai di tujuan$/i, '🚚 Arrived at destination'],
    [/^Setara ([\d.,]+) ton bubuk cangkang kerang alami$/i, 'Equivalent to $1 tons of natural seashell powder'],
    [/^([\d.,]+)\s+karung\s+(\d+\s*kg)$/i, '$1 sacks ($2)'],
    [/^([\d.,]+)\s+Jumbo Bag 1 Ton$/i, '$1 × 1-Ton Jumbo Bags'],
    [/^Kadar air:\s*(.+)$/i, 'Moisture: $1'],
    [/^Produk:\s*(.+?)\s*→$/i, 'Product: $1 →'],
    [/^📍 Tujuan:\s*(.+)$/i, '📍 Destination: $1'],
    [/^Titik awal:\s*(.+)$/i, 'Origin: $1'],
    [/^Jam layanan:\s*(.+)$/i, 'Service hours: $1'],
    [/^Filter aktif:\s*(.+)$/i, 'Active filter: $1'],
    [/^Di bawah MOQ \((.+)\)\.$/i, 'Below MOQ ($1).'],
    [/^Jumlah di bawah batas minimum \((.+)\)\.$/i, 'Quantity below minimum order ($1).'],
    [/^Set ke (\d+) (.+)$/i, 'Set to $1 $2'],
    [/^Set (\d+) (.+)$/i, 'Set $1 $2'],
    [/^Min\.\s*(\d+)\s+pak(.*)$/i, 'Min. $1 packs$2'],
    [/^Min\.\s*(\d+)\s+karung(.*)$/i, 'Min. $1 sacks$2'],
    [/^Min\.\s*(\d+)\s+unit(.*)$/i, 'Min. $1 units$2'],
    [/^Karung (\d+\s*kg) · Bubuk Halus$/i, '$1 Sack · Fine Powder'],
    [/^Karung (\d+\s*kg) · Bubuk Kasar$/i, '$1 Sack · Coarse Powder'],
    [/^Kemasan (\d+\s*kg) · Bubuk Halus$/i, '$1 Pack · Fine Powder'],
    [/^Kemasan (\d+\s*kg) · Bubuk Daun Pisang Kering$/i, '$1 Pack · Dried Banana Leaf Powder'],
    [/^Karung (\d+\s*kg) · Bubuk Daun Pisang Kering$/i, '$1 Sack · Dried Banana Leaf Powder'],
    [/^Bonggol Jagung Kering · (\d+\s*kg)(.*)$/i, 'Dried Corncobs · $1$2'],
    [/^Jumbo Bag 1 Ton & Kemasan Custom$/i, '1-Ton Jumbo Bag & Custom Packaging'],
    [/^Jumbo Bag & Partai Besar \(Custom\)$/i, 'Jumbo Bag & Bulk Orders (Custom)'],
    [/^Jumbo Bag & Custom Mesh \(Partai Besar\)$/i, 'Jumbo Bag & Custom Mesh (Bulk)'],
    [/^Karung Woven \+ Inner Plastik$/i, 'Woven Sack + Plastic Inner'],
    [/^Karung Woven \+ Inner$/i, 'Woven Sack + Inner'],
    [/^Karung Woven$/i, 'Woven Sack'],
    [/^Karung Inner Plastik$/i, 'Plastic-Lined Sack'],
    [/^Halus (\d+[–-]\d+) mikron$/i, 'Fine $1 microns'],
    [/^Kasar (\d+[–-]\d+) mikron$/i, 'Coarse $1 microns'],
    [/^Bonggol Kering Utuh$/i, 'Whole Dried Cobs'],
    [/^Bubuk Halus–Sedang$/i, 'Fine–Medium Powder'],
    [/^Utuh atau Cacah sesuai pesanan$/i, 'Whole or Crushed to order'],
    [/^Halus atau Kasar \(sesuai pesanan\)$/i, 'Fine or Coarse (to order)'],
    [/^Custom Mesh sesuai permintaan$/i, 'Custom Mesh on request'],
    [/^Estimasi Jumlah \((.+)\)$/i, 'Estimated Quantity ($1)'],
    [/^Jumlah \((.+)\)$/i, 'Quantity ($1)'],
    [/^karung \/ unit$/i, 'sacks / units'],
    [/^karung$/i, 'sacks'],
    [/^pak$/i, 'packs'],
    [/^Senin – Sabtu,\s*(.+)$/i, 'Mon – Sat, $1'],
    [/^(\d+\s*kg)\s*·\s*Halus$/i, '$1 · Fine'],
    [/^(\d+\s*kg)\s*·\s*Kasar$/i, '$1 · Coarse'],
    [/^(\d+)\s*–\s*(\d+)\s*Hari Kerja$/i, '$1–$2 Business Days'],
];

const INLINE_REPLACEMENTS = [
    [/\bSenin – Sabtu\b/g, 'Mon – Sat'],
    [/\bPengiriman nasional & siap ekspor\./g, 'Nationwide & export-ready shipping.'],
    [/\bGudang PT Borneo Island\b/g, 'PT Borneo Island Warehouse'],
    [/\bKemasan Standar\b/g, 'Standard Packaging'],
    [/\bPenerima:/g, 'Recipient:'],
    [/\bSampel\b/g, 'Sample'],
];

const TRANSLATABLE_ATTRS = [
    'placeholder',
    'title',
    'aria-label',
    'data-label-open',
    'data-label-closed',
    'data-iv-label-play',
    'data-iv-label-stop',
    'data-ai-prompt',
];

const SKIP_TAGS = new Set(['SCRIPT', 'STYLE', 'NOSCRIPT', 'SVG', 'PATH', 'CODE', 'PRE', 'TEXTAREA']);

const textMeta = new WeakMap();
const attrMeta = new WeakMap();

let currentLang = 'id';
let originalDocTitle = '';
let observer = null;
let isApplying = false;
let pendingFrame = 0;

function readCookie(name) {
    const m = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
    return m ? decodeURIComponent(m[1]) : '';
}

export function getCurrentLang() {
    return currentLang;
}

export function translateStringToEn(raw) {
    if (typeof raw !== 'string') return raw;
    const trimmed = raw.replace(/\s+/g, ' ').trim();
    if (!trimmed) return raw;

    let translated = EXACT_EN[trimmed];
    if (!translated) {
        for (const [re, rep] of PATTERN_RULES) {
            if (re.test(trimmed)) {
                translated = trimmed.replace(re, rep);
                break;
            }
        }
    }

    if (!translated) {
        let work = trimmed;
        let changed = false;
        for (const [re, rep] of INLINE_REPLACEMENTS) {
            const next = work.replace(re, rep);
            if (next !== work) {
                work = next;
                changed = true;
            }
        }
        if (changed) {
            translated = work;
        }
    }

    if (!translated) return raw;

    const lead = raw.match(/^\s*/)?.[0] || '';
    const trail = raw.match(/\s*$/)?.[0] || '';
    return `${lead}${translated}${trail}`;
}

function shouldSkipElement(el) {
    if (!el || el.nodeType !== Node.ELEMENT_NODE) return true;
    if (SKIP_TAGS.has(el.tagName)) return true;
    if (el.hasAttribute('data-no-i18n')) return true;
    return false;
}

function processElementAttrs(el, lang) {
    if (el.hasAttribute('data-no-i18n')) return;
    let map = attrMeta.get(el);

    for (const attr of TRANSLATABLE_ATTRS) {
        if (!el.hasAttribute(attr)) continue;
        const curVal = el.getAttribute(attr);
        if (curVal === null || curVal === '') continue;

        if (!map) {
            map = {};
            attrMeta.set(el, map);
        }

        if (lang === 'en') {
            const entry = map[attr];
            if (entry && curVal === entry.translated) continue;
            const orig = curVal;
            const enVal = translateStringToEn(orig);
            if (enVal !== orig) {
                map[attr] = { orig, translated: enVal };
                el.setAttribute(attr, enVal);
            }
        } else {
            const entry = map[attr];
            if (entry && curVal === entry.translated) {
                el.setAttribute(attr, entry.orig);
                entry.translated = null;
            }
        }
    }
}

export function applyLanguageToSubtree(root = document.body, lang = currentLang) {
    if (!root || document.getElementById('adminSidebar')) return;

    isApplying = true;
    try {
        // Translate document title cleanly
        if (root === document.body || root === document) {
            const curTitle = document.title || '';
            if (lang === 'en') {
                if (!originalDocTitle || (curTitle && curTitle !== translateTitle(originalDocTitle))) {
                    originalDocTitle = curTitle;
                }
                document.title = translateTitle(originalDocTitle);
            } else if (originalDocTitle) {
                document.title = originalDocTitle;
            }
        }

        const walker = document.createTreeWalker(root, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT, {
            acceptNode(node) {
                if (node.nodeType === Node.ELEMENT_NODE) {
                    return shouldSkipElement(node) ? NodeFilter.FILTER_REJECT : NodeFilter.FILTER_ACCEPT;
                }
                if (node.nodeType === Node.TEXT_NODE) {
                    const p = node.parentElement;
                    if (!p || shouldSkipElement(p)) return NodeFilter.FILTER_REJECT;
                    if (!node.nodeValue || !node.nodeValue.trim()) return NodeFilter.FILTER_REJECT;
                    return NodeFilter.FILTER_ACCEPT;
                }
                return NodeFilter.FILTER_SKIP;
            },
        });

        let node = walker.currentNode;
        if (node && node.nodeType === Node.ELEMENT_NODE && !shouldSkipElement(node)) {
            processElementAttrs(node, lang);
        }

        while ((node = walker.nextNode())) {
            if (node.nodeType === Node.ELEMENT_NODE) {
                processElementAttrs(node, lang);
                continue;
            }

            const cur = node.nodeValue;
            let meta = textMeta.get(node);

            if (lang === 'en') {
                if (meta && cur === meta.translated) continue;
                const enVal = translateStringToEn(cur);
                if (enVal !== cur) {
                    meta = { orig: cur, translated: enVal };
                    textMeta.set(node, meta);
                    node.nodeValue = enVal;
                }
            } else if (meta && cur === meta.translated) {
                node.nodeValue = meta.orig;
                meta.translated = null;
            }
        }
    } finally {
        isApplying = false;
    }
}

function translateTitle(title) {
    if (!title) return title;
    return title
        .replace('Profil Perusahaan & Pengenalan Produk Bahan Baku Alami', 'Company Profile & Natural Raw Materials')
        .replace('Bahan Baku Alami Nusantara', 'Indonesian Natural Raw Materials')
        .replace('Lacak Pesanan', 'Track Order')
        .replace('Ulasan & Rating Pelanggan', 'Customer Reviews & Ratings')
        .replace('Bubuk Cangkang Kerang Alami', 'Natural Seashell Powder')
        .replace('Bonggol Jagung Kering Alami', 'Natural Dried Corncobs')
        .replace('Bubuk Daun Pisang Kering', 'Dried Banana Leaf Powder')
        .replace('Asisten AI', 'AI Assistant')
        .replace(/^Produk\s*—/, 'Products —')
        .replace(/^Kontak\s*—/, 'Contact —');
}

function syncLangToggleButtons(lang) {
    document.querySelectorAll('[data-lang-switch]').forEach((btn) => {
        const isActive = btn.dataset.langSwitch === lang;
        btn.classList.toggle('is-active', isActive);
        btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });

    document.querySelectorAll('[data-lang-cycle]').forEach((btn) => {
        const label = btn.querySelector('[data-lang-cycle-label]');
        if (label) {
            label.textContent = lang === 'en' ? 'EN' : 'ID';
        }
        btn.setAttribute('aria-label', lang === 'en' ? 'Switch language to Indonesian' : 'Switch language to English');
    });
}

function syncMutationObserver(lang) {
    if (lang !== 'en') {
        observer?.disconnect();
        observer = null;
        return;
    }

    if (observer || !('MutationObserver' in window) || document.getElementById('adminSidebar')) return;

    observer = new MutationObserver(() => {
        if (isApplying || currentLang !== 'en') return;
        if (pendingFrame) return;
        pendingFrame = requestAnimationFrame(() => {
            pendingFrame = 0;
            if (currentLang === 'en') {
                applyLanguageToSubtree(document.body, 'en');
            }
        });
    });

    observer.observe(document.body, {
        childList: true,
        subtree: true,
        characterData: true,
    });
}

export function setSiteLanguage(nextLang, { persistServer = true } = {}) {
    const lang = nextLang === 'en' ? 'en' : 'id';
    currentLang = lang;
    document.documentElement.lang = lang;

    try {
        localStorage.setItem(STORAGE_KEY, lang);
    } catch {
        // ignore storage restrictions
    }
    document.cookie = `site_locale=${lang}; path=/; max-age=31536000; SameSite=Lax`;

    syncLangToggleButtons(lang);
    applyLanguageToSubtree(document.body, lang);
    syncMutationObserver(lang);

    window.dispatchEvent(new CustomEvent('borneo:langchange', { detail: { lang } }));

    if (persistServer && window.location.protocol !== 'file:') {
        fetch(`/bahasa/${lang}`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        }).catch(() => {});
    }
}

export function initSiteLanguage() {
    if (document.getElementById('adminSidebar')) return;

    let stored = '';
    try {
        stored = localStorage.getItem(STORAGE_KEY) || '';
    } catch {
        stored = '';
    }
    const cookieLang = readCookie('site_locale');
    const htmlLang = (document.documentElement.lang || '').toLowerCase();

    currentLang = [stored, cookieLang, htmlLang].find((v) => v === 'en' || v === 'id') || 'id';
    document.documentElement.lang = currentLang;

    // Delegate clicks on all ID/EN switcher buttons across header, mobile bar, and AI page
    document.addEventListener('click', (e) => {
        const directBtn = e.target?.closest?.('[data-lang-switch]');
        if (directBtn) {
            e.preventDefault();
            const targetLang = directBtn.dataset.langSwitch;
            if (targetLang && targetLang !== currentLang) {
                setSiteLanguage(targetLang, { persistServer: true });
            }
            return;
        }

        const cycleBtn = e.target?.closest?.('[data-lang-cycle]');
        if (cycleBtn) {
            e.preventDefault();
            setSiteLanguage(currentLang === 'en' ? 'id' : 'en', { persistServer: true });
        }
    });

    syncLangToggleButtons(currentLang);
    if (currentLang === 'en') {
        applyLanguageToSubtree(document.body, 'en');
        syncMutationObserver('en');
    }
}

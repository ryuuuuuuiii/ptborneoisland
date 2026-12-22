<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogAndAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_load_successfully(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Profil Perusahaan')
            ->assertSee('Kapasitas Produksi')
            ->assertSee('Bubuk Cangkang Kerang Alami')
            ->assertSee('Bonggol Jagung Kering Alami')
            ->assertSee('Bubuk Daun Pisang Kering')
            ->assertSee('Muhammad Rifki')
            ->assertSee('Hafifatun Nida')
            ->assertSee('Vera Sapitri')
            ->assertSee('Sipa Para Dila')
            ->assertSee('Dwi Shinta Fitriani')
            ->assertSee('produsen-5.svg')
            ->assertSee('produsen-6.svg')
            ->assertSee('data-team-panel="produsen" data-team-initial="0"', false)
            ->assertSee('data-team-panel="developer" data-team-initial="0"', false);

        $this->get('/profil-perusahaan')->assertRedirect(route('home') . '#profil-perusahaan');
        $this->get('/katalog')->assertOk()
            ->assertSee('Produk Bahan Baku Alami')
            ->assertSee('Bonggol Jagung Kering Alami')
            ->assertSee('Bubuk Daun Pisang Kering');
        $this->get('/katalog?q=briket')->assertOk()->assertSee('Bonggol Jagung Kering Alami');
        $this->get('/katalog?q=daun')->assertOk()->assertSee('Bubuk Daun Pisang Kering');

        $this->get('/produk/bubuk-cangkang-kerang')->assertOk()->assertSee('Spesifikasi & Kandungan', false);
        $this->get('/produk/bonggol-jagung-kering')->assertOk()
            ->assertSee('Bonggol Jagung Kering Alami')
            ->assertSee('Bubuk Bonggol Jagung')
            ->assertSee('Briket Bonggol Jagung')
            ->assertSee('Cat Litter (Pasir Kucing)');
        $this->get('/produk/bubuk-daun-pisang-kering')->assertOk()->assertSee('Bubuk Daun Pisang Kering');

        $this->get('/ulasan')->assertOk()->assertSee('Kata pelanggan tentang kami.');
        $this->get('/kontak')->assertOk()
            ->assertSee('Kontak PT Borneo Island')
            ->assertSee('Minta Penawaran Harga atau Hubungi Tim Sales');
        $this->get('/lacak')->assertOk()
            ->assertSee('Lacak Posisi Pesanan Anda')
            ->assertSee('Coba Lacak Langsung');
        $this->get('/lacak?kode=SMP-202612-002')->assertOk()
            ->assertSee('SMP-202612-002')
            ->assertSee('orderTrackingMap', false)
            ->assertSee('mapFocusCurrentBtn', false)
            ->assertSee('mapFullscreenBtn', false)
            ->assertSee('data-track-checkpoint', false);
    }

    public function test_language_switcher_persists_english_and_indonesian_locale(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-lang-switch="en"', false)
            ->assertSee('<html lang="id"', false);

        $this->getJson('/bahasa/en')
            ->assertOk()
            ->assertJson(['ok' => true, 'locale' => 'en'])
            ->assertCookie('site_locale', 'en');

        $this->withSession(['locale' => 'en'])
            ->get('/')
            ->assertOk()
            ->assertSee('<html lang="en"', false);

        $this->getJson('/bahasa/id')
            ->assertOk()
            ->assertJson(['ok' => true, 'locale' => 'id'])
            ->assertCookie('site_locale', 'id');
    }

    public function test_visitor_can_submit_inquiry_and_json_rfq(): void
    {
        $product = Product::where('slug', 'bonggol-jagung-kering')->firstOrFail();
        $variant = $product->variants()->firstOrFail();

        $resp = $this->postJson('/kontak', [
            'type' => 'pesanan',
            'customer_name' => 'Pak Joko',
            'company_name' => 'Borneo Pet Care',
            'contact' => '081234567890',
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 10,
            'usage_sector' => 'Petshop & Cat Litter',
            'destination_city' => 'Banjarmasin',
            'destination_lat' => -3.319437,
            'destination_lng' => 114.590752,
            'notes' => 'Butuh pengiriman minggu depan',
        ]);

        $resp->assertOk()->assertJson(['ok' => true])->assertJsonStructure(['inquiry_code', 'tracking_url']);
        $this->assertDatabaseHas('inquiries', [
            'customer_name' => 'Pak Joko',
            'destination_city' => 'Banjarmasin',
            'quantity' => 10,
            'tracking_stage' => 'diterima',
        ]);

        $code = $resp->json('inquiry_code');
        $this->get('/lacak?kode=' . $code)->assertOk()
            ->assertSee($code)
            ->assertSee('Pesanan Diterima');

        // Test MOQ enforcement: submitting below variant's min_order_qty is rejected with 422
        $belowMoqResp = $this->postJson('/kontak', [
            'type' => 'pesanan',
            'customer_name' => 'Pak Kurang',
            'contact' => '081299998888',
            'product_id' => $product->id,
            'product_variant_id' => $variant->id, // 1 kg variant has MOQ = 5
            'quantity' => 2,
        ]);

        $belowMoqResp->assertStatus(422)->assertJsonValidationErrors(['quantity']);
        $this->assertDatabaseMissing('inquiries', [
            'customer_name' => 'Pak Kurang',
        ]);

        // Sample requests remain flexible even when qty < bulk variant MOQ
        $sampleResp = $this->postJson('/kontak', [
            'type' => 'sampel',
            'customer_name' => 'Bu Sampel',
            'contact' => '081277776666',
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);
        $sampleResp->assertOk()->assertJson(['ok' => true]);

        // Also test submitting a Price Quote (RFQ / penawaran) from the Contact Us page
        $rfqResp = $this->from('/kontak')->post('/kontak', [
            'type' => 'penawaran',
            'customer_name' => 'Ibu Rina',
            'company_name' => 'CV Subur Makmur',
            'contact' => '081355551234',
            'email' => 'rina@suburmakmur.id',
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'quantity' => 50,
            'usage_sector' => 'Distributor / Toko Tani',
            'destination_city' => 'Surabaya',
            'notes' => 'Mohon penawaran harga grosir untuk 50 karung.',
        ]);

        $rfqResp->assertRedirect(url('/kontak') . '#form-inquiry');
        $this->assertDatabaseHas('inquiries', [
            'type' => 'penawaran',
            'customer_name' => 'Ibu Rina',
            'company_name' => 'CV Subur Makmur',
            'destination_city' => 'Surabaya',
            'quantity' => 50,
        ]);
    }

    public function test_admin_can_manage_order_tracking_checkpoints(): void
    {
        $admin = User::where('email', 'admin@borneoisland.co.id')->firstOrFail();
        $inquiry = Inquiry::where('inquiry_code', 'RFQ-202612-001')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.inquiries.tracking', $inquiry))
            ->assertOk()
            ->assertSee('Kelola Tracking');

        $this->actingAs($admin)
            ->post(route('admin.inquiries.tracking.store', $inquiry), [
                'stage' => 'dikirim',
                'title' => 'Berangkat Menuju Palangkaraya',
                'location_name' => 'Kuala Kapuas, Kalimantan Tengah',
                'description' => 'Truk pengiriman melintasi jalur Trans Kalimantan.',
                'lat' => -3.0091,
                'lng' => 114.3876,
                'courier_name' => 'Armada Borneo Express',
                'tracking_number' => 'BEX-10023',
                'estimated_arrival' => 'Besok siang',
            ])->assertRedirect();

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'tracking_stage' => 'dikirim',
            'tracking_number' => 'BEX-10023',
        ]);
        $this->assertDatabaseHas('inquiry_tracking_logs', [
            'inquiry_id' => $inquiry->id,
            'title' => 'Berangkat Menuju Palangkaraya',
        ]);

        $this->get('/lacak?kode=' . $inquiry->inquiry_code)
            ->assertOk()
            ->assertSee('Berangkat Menuju Palangkaraya')
            ->assertSee('Kuala Kapuas, Kalimantan Tengah');
    }

    public function test_visitor_can_submit_customer_review(): void
    {
        $product = Product::where('slug', 'bubuk-daun-pisang-kering')->firstOrFail();

        $this->post('/ulasan', [
            'product_id' => $product->id,
            'customer_name' => 'Ibu Sari',
            'business_or_city' => 'Kebun Organik · Banjarbaru',
            'sector' => 'Perikanan & Organik',
            'rating' => 5,
            'comment' => 'Bubuk daun pisang keringnya bersih, wangi alami, dan sangat mudah digunakan.',
        ])->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'customer_name' => 'Ibu Sari',
            'is_approved' => false,
        ]);
    }

    public function test_admin_pages_and_crud_operations_work(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $admin = User::where('email', 'admin@borneoisland.co.id')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Ringkasan Katalog');
        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/admin/products/create')->assertOk();
        $this->actingAs($admin)->get('/admin/videos')->assertOk();
        $this->actingAs($admin)->get('/admin/inquiries')->assertOk();
        $this->actingAs($admin)->get('/admin/reviews')->assertOk();
        $this->actingAs($admin)->get('/admin/settings')->assertOk();

        // Test updating Product #2 variants
        $p2 = Product::where('slug', 'bonggol-jagung-kering')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.products.update', $p2), [
            'name' => 'Bonggol Jagung Kering Alami',
            'category' => 'Bahan Baku Biomassa Alami',
            'status' => 'active',
            'short_description' => 'Bonggol jagung kering alami siap diolah menjadi bubuk, briket, dan cat litter.',
            'variants' => [
                [
                    'name' => 'Bonggol Jagung Kering · 25 kg',
                    'size_label' => '25 kg',
                    'grain_type' => 'Bonggol Kering Utuh',
                    'packaging_type' => 'Karung Woven + Inner',
                    'weight_kg' => 25,
                    'price' => 120000,
                    'price_unit' => 'karung',
                    'min_order_qty' => 3,
                    'stock_status' => 'available',
                    'is_default' => 1,
                ],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $p2->id,
            'name' => 'Bonggol Jagung Kering Alami',
            'status' => 'active',
        ]);
        $this->assertDatabaseHas('product_variants', [
            'product_id' => $p2->id,
            'size_label' => '25 kg',
            'min_order_qty' => 3,
        ]);

        // Test updating inquiry status syncs directly with public tracking page
        $inquiry = Inquiry::firstOrFail();
        $this->actingAs($admin)->patch(route('admin.inquiries.update', $inquiry), [
            'status' => 'penawaran_terkirim',
            'admin_notes' => 'Konfirmasi pesanan sudah dikirim lewat WA',
        ])->assertRedirect();

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'penawaran_terkirim',
        ]);

        // Updating status to 'tiba' (or 'selesai') syncs both status & tracking_stage + public /lacak
        $this->actingAs($admin)->patch(route('admin.inquiries.update', $inquiry), [
            'status' => 'tiba',
            'admin_notes' => 'Pesanan sudah diterima pembeli',
        ])->assertRedirect();

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'selesai',
            'tracking_stage' => 'tiba',
        ]);

        $this->get('/lacak?kode=' . $inquiry->inquiry_code)
            ->assertOk()
            ->assertSee('Tiba &amp; Selesai', false);

        // Test approving a review
        $review = Review::firstOrFail();
        $wasApproved = $review->is_approved;
        $this->actingAs($admin)->patch(route('admin.reviews.toggle-approve', $review))->assertRedirect();
        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'is_approved' => ! $wasApproved,
        ]);
    }
}

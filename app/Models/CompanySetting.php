<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class CompanySetting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    public static function defaults(): array
    {
        return [
            'company_name' => 'PT Borneo Island',
            'company_tagline' => 'Natural Raw Materials',
            'brand_motto' => 'Alami · Lokal · Terpercaya',
            'business_field' => 'Pengolahan & Pemasok Bahan Baku Alami Berkelanjutan',
            'main_product_summary' => 'Bubuk Cangkang Kerang Alami, Bonggol Jagung Kering Alami, dan Bubuk Daun Pisang Kering',
            'founded_year' => '2024',
            'origin_country' => 'Indonesia',
            'address' => 'Jl. Pulau Sugara, Pulau Sugara, Kec. Alalak, Kab. Barito Kuala, Kalimantan Selatan 70126',
            'whatsapp_number' => '6282353391312',
            'whatsapp_display' => '+62 823-5339-1312',
            'email' => 'sales@borneoisland.co.id',
            'instagram' => '@ptborneoisland',
            'facebook' => 'PT Borneo Island Official',
            'operational_hours' => 'Senin – Sabtu, 08.00 – 17.00 WITA',
            'production_capacity_ton' => '100',
            'production_capacity_note' => 'Kapasitas produksi maksimal per bulan lintas 3 lini produk alami (tergantung spesifikasi), siap kirim ke seluruh Indonesia & kebutuhan ekspor.',
            'min_order_display' => '25 kg',
            'min_order_note' => 'Atau sesuai kesepakatan (tersedia paket 1 kg & 5 kg untuk sampel/eceran)',
            'grain_variants_display' => '3 lini produk',
            'grain_variants_note' => 'Cangkang Kerang · Bonggol Jagung Kering · Daun Pisang Kering',
            'packaging_range_display' => '1 kg – Jumbo',
            'packaging_range_note' => '1 kg, 5 kg, 10 kg, 25 kg, 50 kg, Jumbo Bag, hingga kemasan custom OEM',
            'hero_eyebrow' => 'Bahan Baku Alami Nusantara',
            'hero_title' => 'Bahan Baku Alami, Nilai Guna Berkelanjutan.',
            'hero_subtitle' => 'PT Borneo Island memasok 3 lini bahan baku alami Grade A bebas bahan kimia tambahan: Bubuk Cangkang Kerang, Bonggol Jagung Kering (bahan baku bubuk, briket & cat litter), dan Bubuk Daun Pisang Kering.',
            'about_title' => 'Mengolah potensi alam lokal menjadi bahan baku bernilai tinggi.',
            'about_description' => 'PT Borneo Island mengolah hasil samping pesisir dan pertanian Nusantara — cangkang kerang putih, bonggol jagung, serta daun pisang kering pilihan — secara higienis menjadi bahan baku alami Grade A yang bersih, rendah kadar air, dan ramah lingkungan untuk pertanian, perkebunan, peternakan, hewan peliharaan, energi biomassa, dan industri.',
            'facility_image' => 'images/site/facility.jpg',
            'origin_label' => 'Gudang PT Borneo Island · Pulau Sugara, Barito Kuala',
            'origin_lat' => '-3.2618000',
            'origin_lng' => '114.5762000',
        ];
    }

    public static function allMapped(): array
    {
        return Cache::remember('company_settings_map', 300, function () {
            $stored = static::query()->pluck('value', 'key')->toArray();

            return array_merge(static::defaults(), $stored);
        });
    }

    public static function getVal(string $key, mixed $default = null): mixed
    {
        $map = static::allMapped();

        return $map[$key] ?? $default;
    }

    public static function setVal(string $key, mixed $value, string $group = 'general'): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
        Cache::forget('company_settings_map');
    }

    public static function clearCache(): void
    {
        Cache::forget('company_settings_map');
    }
}

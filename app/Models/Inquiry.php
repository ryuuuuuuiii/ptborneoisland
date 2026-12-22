<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inquiry extends Model
{
    protected $fillable = [
        'inquiry_code',
        'type',
        'customer_name',
        'company_name',
        'contact',
        'email',
        'product_id',
        'product_variant_id',
        'product_name',
        'variant_label',
        'quantity',
        'estimated_total_kg',
        'usage_sector',
        'destination_city',
        'destination_lat',
        'destination_lng',
        'notes',
        'status',
        'courier_name',
        'tracking_number',
        'estimated_arrival',
        'tracking_stage',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'estimated_total_kg' => 'float',
            'destination_lat' => 'float',
            'destination_lng' => 'float',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function trackingLogs(): HasMany
    {
        return $this->hasMany(InquiryTrackingLog::class)
            ->orderBy('logged_at')
            ->orderBy('id');
    }

    public static function trackingStages(): array
    {
        return [
            'diterima' => ['label' => 'Pesanan Diterima', 'step' => 1, 'progress' => 25],
            'dikemas' => ['label' => 'Sedang Dikemas', 'step' => 2, 'progress' => 50],
            'dikirim' => ['label' => 'Dalam Pengiriman', 'step' => 3, 'progress' => 75],
            'transit' => ['label' => 'Transit / Menuju Tujuan', 'step' => 3, 'progress' => 88],
            'tiba' => ['label' => 'Tiba & Selesai', 'step' => 4, 'progress' => 100],
            'dibatalkan' => ['label' => 'Dibatalkan', 'step' => 0, 'progress' => 0],
        ];
    }

    public static function adminStatusOptions(): array
    {
        return [
            'diterima' => '1. Pesanan Diterima (Baru)',
            'penawaran_terkirim' => 'Penawaran Terkirim (B2B)',
            'dikemas' => '2. Sedang Dikemas',
            'dikirim' => '3. Dalam Pengiriman',
            'transit' => '3b. Transit / Menuju Tujuan',
            'tiba' => '4. Tiba & Selesai',
            'dibatalkan' => '✕ Dibatalkan',
        ];
    }

    public function getEffectiveTrackingStageAttribute(): string
    {
        if ($this->status === 'dibatalkan' || $this->tracking_stage === 'dibatalkan') {
            return 'dibatalkan';
        }
        if ($this->status === 'selesai' || $this->tracking_stage === 'tiba') {
            return 'tiba';
        }

        return $this->tracking_stage ?: 'diterima';
    }

    public function getUnifiedStatusKeyAttribute(): string
    {
        if ($this->status === 'penawaran_terkirim' && ($this->tracking_stage ?: 'diterima') === 'diterima') {
            return 'penawaran_terkirim';
        }

        return $this->effective_tracking_stage;
    }

    public function getUnifiedStatusLabelAttribute(): string
    {
        return match ($this->unified_status_key) {
            'penawaran_terkirim' => 'Penawaran Terkirim',
            default => static::trackingStageLabel($this->effective_tracking_stage),
        };
    }

    public function getUnifiedStatusBadgeClassAttribute(): string
    {
        return match ($this->unified_status_key) {
            'diterima' => 'bg-amber-100 text-amber-900',
            'penawaran_terkirim' => 'bg-sky-100 text-sky-900',
            'dikemas' => 'bg-indigo-100 text-indigo-900',
            'dikirim', 'transit' => 'bg-blue-100 text-blue-900',
            'tiba' => 'bg-emerald-100 text-emerald-900',
            'dibatalkan' => 'bg-red-100 text-red-800',
            default => 'bg-[#ECE5D8] text-[#1A3524]',
        };
    }

    public static function trackingStageLabel(?string $stage): string
    {
        $stages = static::trackingStages();

        return $stages[$stage]['label'] ?? 'Pesanan Diterima';
    }

    public static function cityCoordinatePresets(): array
    {
        return [
            'banjarmasin' => [-3.319437, 114.590752],
            'banjarbaru' => [-3.440893, 114.830437],
            'barito kuala' => [-3.081500, 114.619000],
            'martapura' => [-3.410600, 114.847500],
            'palangkaraya' => [-2.213600, 113.910800],
            'palangka raya' => [-2.213600, 113.910800],
            'sampit' => [-2.531800, 112.953500],
            'balikpapan' => [-1.237927, 116.852853],
            'samarinda' => [-0.502106, 117.153709],
            'bontang' => [0.133300, 117.500000],
            'pontianak' => [-0.026330, 109.342504],
            'singkawang' => [0.906200, 108.984400],
            'tarakan' => [3.327400, 117.578500],
            'jakarta' => [-6.208763, 106.845599],
            'surabaya' => [-7.257472, 112.752090],
            'semarang' => [-6.966667, 110.416664],
            'bandung' => [-6.917464, 107.619123],
            'yogyakarta' => [-7.795580, 110.369490],
            'makassar' => [-5.147665, 119.432732],
            'medan' => [3.595196, 98.672226],
            'denpasar' => [-8.670458, 115.212629],
        ];
    }

    public static function resolveCityCoordinates(?string $city): ?array
    {
        if (! filled($city)) {
            return null;
        }
        $lower = mb_strtolower($city);
        foreach (static::cityCoordinatePresets() as $keyword => $coords) {
            if (str_contains($lower, $keyword)) {
                return $coords;
            }
        }

        return null;
    }

    public function getTrackingStageLabelAttribute(): string
    {
        return static::trackingStageLabel($this->effective_tracking_stage);
    }

    public function getTrackingStepAttribute(): int
    {
        $stages = static::trackingStages();

        return $stages[$this->effective_tracking_stage]['step'] ?? 1;
    }

    public function getMaskedCustomerNameAttribute(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->customer_name)) ?: [];
        if (count($parts) <= 1) {
            return $this->customer_name;
        }
        $first = array_shift($parts);
        $lastInitial = mb_strtoupper(mb_substr(end($parts), 0, 1));

        return "{$first} {$lastInitial}.";
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'pesanan' => 'Pesanan Langsung',
            'penawaran' => 'Minta Penawaran',
            'sampel' => 'Minta Sampel',
            'pertanyaan' => 'Pertanyaan Umum',
            default => ucfirst($this->type),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'baru' => 'Baru Masuk',
            'diproses' => 'Diproses',
            'penawaran_terkirim' => 'Penawaran Terkirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getWhatsappReplyUrlAttribute(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->contact);
        if (strlen($digits) < 8) {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }
        $kind = $this->type === 'pesanan' ? 'pesanan' : 'permintaan';
        $msg = "Halo {$this->customer_name}, kami dari tim sales PT Borneo Island menindaklanjuti {$kind} {$this->inquiry_code} terkait {$this->product_name}" . ($this->variant_label ? " ({$this->variant_label})" : '') . '.';

        return "https://wa.me/{$digits}?text=" . rawurlencode($msg);
    }
}

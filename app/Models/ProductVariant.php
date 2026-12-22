<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'size_label',
        'grain_type',
        'packaging_type',
        'weight_kg',
        'price',
        'price_unit',
        'min_order_qty',
        'stock_status',
        'sku',
        'is_default',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'weight_kg' => 'float',
            'min_order_qty' => 'integer',
            'is_default' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getEffectiveMinOrderQtyAttribute(): int
    {
        return max(1, (int) ($this->min_order_qty ?? 1));
    }

    public function getMinOrderTotalKgAttribute(): float
    {
        return round((float) $this->weight_kg * $this->effective_min_order_qty, 2);
    }

    public function getFormattedMoqAttribute(): string
    {
        $qty = $this->effective_min_order_qty;
        $unit = $this->price_unit ?: 'unit';
        $totalKg = $this->min_order_total_kg;
        $kgStr = $totalKg > 0 ? ' (' . number_format($totalKg, fmod($totalKg, 1.0) > 0 ? 1 : 0, ',', '.') . ' kg)' : '';

        return "Min. {$qty} {$unit}{$kgStr}";
    }

    public function getFormattedPriceAttribute(): string
    {
        if (is_null($this->price) || $this->price <= 0) {
            return 'Hubungi untuk Penawaran';
        }

        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getStockStatusLabelAttribute(): string
    {
        return match ($this->stock_status) {
            'available' => 'Siap Kirim',
            'preorder' => 'Pre-Order',
            'custom' => 'Sesuai Pesanan',
            default => ucfirst($this->stock_status),
        };
    }
}


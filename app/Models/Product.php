<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'tagline',
        'badge_text',
        'status',
        'is_featured',
        'sort_order',
        'short_description',
        'description',
        'composition',
        'grain_options',
        'color',
        'moisture_content',
        'grade',
        'origin',
        'min_order',
        'shelf_life',
        'lab_test_info',
        'certification_info',
        'specifications',
        'advantages',
        'applications',
        'usage_steps',
        'dosage_kg_per_ha',
        'main_image',
        'video_title',
        'video_description',
        'video_url',
        'video_file',
        'video_thumbnail',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'specifications' => 'array',
            'advantages' => 'array',
            'applications' => 'array',
            'usage_steps' => 'array',
        ];
    }

    protected static array $webpAvailability = [];

    protected static function booted(): void
    {
        $flush = static function (): void {
            Cache::forget('nav_products_list');
            Cache::forget('home_page_data');
            Cache::forget('catalog_base_data');
            Cache::forget('reviews_page_data');
            Cache::forget('contact_products_data');
        };

        static::saved($flush);
        static::deleted($flush);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order')->orderBy('weight_kg');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(TutorialVideo::class)->where('is_active', true)->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_approved', true)->latest();
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public static function resolveAssetUrl(?string $path, string $fallback = 'images/products/cangkang-kerang-kemasan-1kg.png'): string
    {
        if (blank($path)) {
            $path = $fallback;
        }
        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        $relative = Str::startsWith($path, ['images/', 'storage/'])
            ? $path
            : 'storage/' . ltrim($path, '/');

        if (Str::startsWith($relative, 'images/') && preg_match('/\.(jpe?g|png)$/i', $relative)) {
            $webpRelative = preg_replace('/\.(jpe?g|png)$/i', '.webp', $relative);
            if (! array_key_exists($webpRelative, static::$webpAvailability)) {
                static::$webpAvailability[$webpRelative] = is_file(public_path($webpRelative));
            }
            if (static::$webpAvailability[$webpRelative]) {
                return asset($webpRelative);
            }
        }

        return asset($relative);
    }

    public function getMainImageUrlAttribute(): string
    {
        return static::resolveAssetUrl($this->main_image);
    }

    public function getVideoThumbnailUrlAttribute(): string
    {
        if (filled($this->video_thumbnail)) {
            return static::resolveAssetUrl($this->video_thumbnail);
        }
        if ($ytId = TutorialVideo::extractYoutubeId($this->video_url)) {
            return "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg";
        }

        return static::resolveAssetUrl('images/site/farm-application.jpg');
    }

    public function getVideoEmbedUrlAttribute(): ?string
    {
        return TutorialVideo::buildEmbedUrl($this->video_url);
    }

    public function getVideoFileUrlAttribute(): ?string
    {
        return filled($this->video_file) ? static::resolveAssetUrl($this->video_file) : null;
    }

    public function getHasVideoAttribute(): bool
    {
        return filled($this->video_file) || filled($this->video_embed_url);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'active' => 'Tersedia',
            'coming_soon' => 'Segera Hadir',
            'draft' => 'Draft',
            default => ucfirst($this->status),
        };
    }

    public function getStartingPriceAttribute(): ?int
    {
        $prices = $this->variants->pluck('price')->filter(fn ($p) => ! is_null($p) && $p > 0);

        return $prices->isNotEmpty() ? (int) $prices->min() : null;
    }

    public function getLowestMoqLabelAttribute(): string
    {
        if ($this->variants->isEmpty()) {
            return filled($this->min_order) ? Str::limit($this->min_order, 26) : 'Sesuai kesepakatan';
        }

        $lowest = $this->variants
            ->sortBy(fn (ProductVariant $v) => $v->min_order_total_kg > 0 ? $v->min_order_total_kg : PHP_FLOAT_MAX)
            ->first();

        if (! $lowest) {
            return 'Min. 1 unit';
        }

        $qty = $lowest->effective_min_order_qty;
        $unit = $lowest->price_unit ?: 'unit';
        $kg = $lowest->min_order_total_kg;
        $kgStr = $kg > 0 ? ' (' . number_format($kg, fmod($kg, 1.0) > 0 ? 1 : 0, ',', '.') . ' kg)' : '';

        return "{$qty} {$unit}{$kgStr}";
    }

    public function getThemeConfigAttribute(): array
    {
        $haystack = strtolower(($this->slug ?? '') . ' ' . ($this->name ?? ''));

        if (str_contains($haystack, 'jagung') || str_contains($haystack, 'corncob') || str_contains($haystack, 'briket') || str_contains($haystack, 'litter')) {
            return [
                'key' => 'corncob',
                'label' => 'Bahan Baku Biomassa',
                'short_label' => 'Bonggol Jagung',
                'icon' => '🌽',
                'hero_bg' => static::resolveAssetUrl('images/products/bonggol-jagung-kering.jpg'),
                'band_bg' => static::resolveAssetUrl('images/products/bonggol-jagung-utama.jpg'),
                'page_bg' => '#FAF5E8',
                'page_gradient' => 'radial-gradient(circle at 14% 8%, rgba(235, 193, 104, 0.34), transparent 46%), radial-gradient(circle at 88% 18%, rgba(164, 106, 36, 0.13), transparent 44%), #FAF5E8',
                'card_stage_bg' => 'linear-gradient(145deg, rgba(244, 228, 193, 0.90), rgba(250, 245, 232, 0.92))',
                'stone_bg' => '#F2E5C9',
                'deep_bg' => '#2B2014',
                'deep_overlay' => 'linear-gradient(125deg, rgba(35, 24, 13, 0.94), rgba(62, 43, 21, 0.84))',
                'accent_badge_bg' => '#5C3B14',
                'accent_badge_text' => '#F7DFAC',
                'glow_rgba' => 'rgba(218, 165, 68, 0.36)',
                'hero_tint' => 'linear-gradient(100deg, rgba(250, 245, 232, 0.96) 28%, rgba(246, 234, 205, 0.84) 58%, rgba(250, 245, 232, 0.42) 100%)',
            ];
        }

        if (str_contains($haystack, 'pisang') || str_contains($haystack, 'daun') || str_contains($haystack, 'banana')) {
            return [
                'key' => 'banana',
                'label' => 'Serat Organik Alami',
                'short_label' => 'Daun Pisang Kering',
                'icon' => '🍃',
                'hero_bg' => static::resolveAssetUrl('images/products/daun-pisang-bubuk.jpg'),
                'band_bg' => static::resolveAssetUrl('images/site/farm-application.jpg'),
                'page_bg' => '#F3F6EE',
                'page_gradient' => 'radial-gradient(circle at 12% 8%, rgba(154, 182, 124, 0.30), transparent 46%), radial-gradient(circle at 86% 18%, rgba(36, 74, 46, 0.11), transparent 44%), #F3F6EE',
                'card_stage_bg' => 'linear-gradient(145deg, rgba(223, 234, 210, 0.92), rgba(243, 246, 238, 0.92))',
                'stone_bg' => '#E3ECD9',
                'deep_bg' => '#162E1F',
                'deep_overlay' => 'linear-gradient(125deg, rgba(16, 38, 24, 0.94), rgba(29, 61, 39, 0.83))',
                'accent_badge_bg' => '#1F4229',
                'accent_badge_text' => '#DCE7C3',
                'glow_rgba' => 'rgba(128, 165, 96, 0.34)',
                'hero_tint' => 'linear-gradient(100deg, rgba(243, 246, 238, 0.96) 28%, rgba(232, 240, 222, 0.84) 58%, rgba(243, 246, 238, 0.42) 100%)',
            ];
        }

        return [
            'key' => 'shell',
            'label' => 'Kalsium Alami Grade A',
            'short_label' => 'Cangkang Kerang',
            'icon' => '🐚',
            'hero_bg' => static::resolveAssetUrl('images/site/hero-shells-bg.jpg'),
            'band_bg' => static::resolveAssetUrl('images/products/bubuk-halus-macro.jpg'),
            'page_bg' => '#F7F5EE',
            'page_gradient' => 'radial-gradient(circle at 12% 8%, rgba(223, 200, 159, 0.32), transparent 46%), radial-gradient(circle at 88% 18%, rgba(26, 53, 36, 0.09), transparent 42%), #F7F5EE',
            'card_stage_bg' => 'linear-gradient(145deg, rgba(236, 229, 216, 0.90), rgba(247, 245, 238, 0.92))',
            'stone_bg' => '#ECE5D8',
            'deep_bg' => '#183428',
            'deep_overlay' => 'linear-gradient(125deg, rgba(16, 40, 30, 0.94), rgba(26, 53, 36, 0.84))',
            'accent_badge_bg' => '#1A3524',
            'accent_badge_text' => '#DFC89F',
            'glow_rgba' => 'rgba(223, 200, 159, 0.42)',
            'hero_tint' => 'linear-gradient(100deg, rgba(247, 245, 238, 0.96) 28%, rgba(247, 245, 238, 0.84) 58%, rgba(247, 245, 238, 0.36) 100%)',
        ];
    }
}


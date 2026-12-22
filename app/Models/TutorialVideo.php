<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class TutorialVideo extends Model
{
    protected $fillable = [
        'product_id',
        'title',
        'subtitle',
        'description',
        'category',
        'duration_label',
        'video_url',
        'video_file',
        'thumbnail_path',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        $flush = static function (): void {
            Cache::forget('home_page_data');
            Cache::forget('catalog_base_data');
        };

        static::saved($flush);
        static::deleted($flush);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public static function extractYoutubeId(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $url, $m)) {
            return $m[1];
        }

        return null;
    }

    public static function buildEmbedUrl(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }
        if ($ytId = static::extractYoutubeId($url)) {
            return "https://www.youtube-nocookie.com/embed/{$ytId}?rel=0&modestbranding=1";
        }
        if (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $url, $m)) {
            return "https://player.vimeo.com/video/{$m[1]}";
        }

        return null;
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return static::buildEmbedUrl($this->video_url);
    }

    public function getVideoFileUrlAttribute(): ?string
    {
        return filled($this->video_file) ? Product::resolveAssetUrl($this->video_file) : null;
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (filled($this->thumbnail_path)) {
            return Product::resolveAssetUrl($this->thumbnail_path, 'images/site/farm-application.jpg');
        }
        if ($ytId = static::extractYoutubeId($this->video_url)) {
            return "https://img.youtube.com/vi/{$ytId}/hqdefault.jpg";
        }

        return Product::resolveAssetUrl('images/site/farm-application.jpg');
    }

    public function getSourceTypeAttribute(): string
    {
        if (filled($this->video_file)) {
            return 'file';
        }
        if (filled($this->embed_url)) {
            return 'embed';
        }

        return 'placeholder';
    }
}


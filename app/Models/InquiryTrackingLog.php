<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InquiryTrackingLog extends Model
{
    protected $fillable = [
        'inquiry_id',
        'stage',
        'title',
        'location_name',
        'description',
        'lat',
        'lng',
        'logged_at',
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'float',
            'lng' => 'float',
            'logged_at' => 'datetime',
        ];
    }

    public function inquiry(): BelongsTo
    {
        return $this->belongsTo(Inquiry::class);
    }

    public function getStageLabelAttribute(): string
    {
        return Inquiry::trackingStageLabel($this->stage);
    }
}

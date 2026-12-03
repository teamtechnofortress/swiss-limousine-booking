<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripTranslation extends Model
{
    protected $fillable = [
        'trip_id',
        'locale',
        'title',
        'subtitle',
        'summary',
        'meta_title',
        'meta_description',
        'content_data',
        'description_html',
    ];

    protected function casts(): array
    {
        return [
            'content_data' => 'array',
        ];
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}

<?php

namespace App\Models;

use App\Services\Cache\TripCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripHighlight extends Model
{
    use HasFactory;

    protected $fillable = ['agency_id', 'description'];
    protected $casts = [
        'agency_id' => 'integer',
        'description' => 'json'
    ];
    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }
    protected static function booted()
    {
        static::saved(function ($model) {
            TripCacheService::clearCacheByTripHighlight($model);
        });
        static::deleted(function ($model) {
            TripCacheService::clearCacheByTripHighlight($model);
        });
    }
}

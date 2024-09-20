<?php

namespace App\Models;

use App\Services\Cache\TripCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserTripInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'infoable_id',
        'infoable_type',
        'order',
        'value',
    ];

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function infoable(): BelongsTo
    {
        return $this->morphTo();
    }
    protected static function booted()
    {
        static::saved(function ($model) {
            TripCacheService::clearCacheByTrip($model->trip);
        });
        static::deleted(function ($model) {
            TripCacheService::clearCacheByTrip($model->trip);
        });
    }
}

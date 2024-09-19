<?php

namespace App\Models;

use App\Services\Cache\TripCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class CustomTripInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'order',
        'icon',
        'user_id',
        'agency_id',
        'status'
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tripinfo(): MorphOne
    {
        return $this->morphOne(UserTripInfo::class, 'infoable');
    }
    protected static function booted()
    {
        static::saved(function ($model) {
            TripCacheService::clearCacheByCustomTripInfo($model);
        });
        static::deleted(function ($model) {
            TripCacheService::clearCacheByCustomTripInfo($model);
        });
    }
}

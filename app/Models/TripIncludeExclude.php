<?php

namespace App\Models;

use App\Services\Cache\TripCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripIncludeExclude extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id', 'includes_title', 'includes_list', 'excludes_title', 'excludes_list'
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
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

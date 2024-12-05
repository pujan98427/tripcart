<?php

namespace App\Models;

use App\Services\Cache\TripCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class TripMap extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'iframe',
        'map_type',
        'trip_id'
    ];

    public function galleries(): MorphToMany
    {
        return $this->morphToMany(Gallery::class, 'galleryable');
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

<?php

namespace App\Models;

use App\Services\Cache\TripCacheService;
use App\Traits\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class TripItinerary extends Model
{
    use HasFactory, Sluggable;

    protected $table = 'trip_itineraries';

    protected $fillable = [
        'title',
        'slug',
        'day',
        'accommodation',
        'description',
        'trip_id',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function meals(): BelongsToMany
    {
        return $this->belongsToMany(TripMeal::class,'trip_itinerary_trip_meal','itinerary_id','meal_id');
    }

    public function galleries(): MorphToMany
    {
        return $this->morphToMany(Gallery::class, 'galleryable');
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

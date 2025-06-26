<?php

namespace App\Models;

use App\Models\Tour\TourAltitudeChart;
use App\Models\Tour\TripItineraryInfo;
use App\Traits\Cacheable;
use App\Traits\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class TripItinerary extends Model
{
    use HasFactory, Sluggable, Cacheable;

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
        return $this->morphToMany(Gallery::class, 'galleryable')->withPivot('thumbnail_path')->withTimestamps();
    }

    public function info(): HasOne
    {
        return $this->hasOne(TripItineraryInfo::class);
    }
    public function infos(): HasMany
    {
        return $this->hasMany(TripItineraryInfo::class);
    }

    public function itineraryInfos()
    {
        return $this->belongsToMany(TripItineraryInfo::class, 'trip_itinerary_infos', 'trip_itinerary_id', 'itinerary_info_id')
            ->withPivot('value')
            ->withTimestamps();
    }

    public function altitudeChart(): HasOne
    {
        return $this->hasOne(TourAltitudeChart::class);
    }
}

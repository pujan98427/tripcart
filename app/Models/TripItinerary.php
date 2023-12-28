<?php

namespace App\Models;

use App\Traits\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
}

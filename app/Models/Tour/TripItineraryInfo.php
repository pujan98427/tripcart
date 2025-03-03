<?php

namespace App\Models\Tour;

use App\Models\TripItinerary;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripItineraryInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'trip_itinerary_id',
        'trek_distance',
        'highest_altitude',
        'trek_duration',
        'transportation',
    ];

    public function tripItinerary(): BelongsTo
    {
        return $this->belongsTo(TripItinerary::class);
    }
}

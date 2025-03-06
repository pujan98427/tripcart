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
        'itinerary_info_id',
        'value',
    ];

    public function tripItinerary(): BelongsTo
    {
        return $this->belongsTo(TripItinerary::class);
    }

    public function itineraryInfo(): BelongsTo
    {
        return $this->belongsTo(ItineraryInfo::class);
    }
}

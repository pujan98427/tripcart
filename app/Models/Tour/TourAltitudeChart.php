<?php

namespace App\Models\Tour;

use App\Models\TripItinerary;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TourAltitudeChart extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'trip_id',
        'trip_itinerary_id',
        'locations',
    ];

    protected $casts = [
        'locations' => 'array',
    ];

    public function itinerary()
    {
        return $this->belongsTo(TripItinerary::class, 'trip_itinerary_id');
    }
}

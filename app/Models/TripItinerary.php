<?php

namespace App\Models;

use App\Traits\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripItinerary extends Model
{
    use HasFactory, Sluggable;

    protected $guarded = ['id'];
    protected $table = 'trip_itineraries';

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}

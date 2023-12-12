<?php

namespace App\Models;

use App\Traits\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripItinerary extends Model
{
    use HasFactory, Sluggable;

    protected $table = 'trip_itineraries';

    protected $fillable = [
        'title',
        'slug',
        'day',
        'meals',
        'duration',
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
}

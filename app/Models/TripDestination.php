<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TripDestination extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'is_active',
        'user_id',
        'parent_id',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function trips(): BelongsToMany
    {
        return $this->belongsToMany(Trip::class, 'trip_destination_trip', 'trip_destination_id', 'trip_id');
    }

    public function parentDestination(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'parent_id');
    }

    public function childDestinations(): HasMany
    {
        return $this->hasMany(__CLASS__, 'parent_id')->where('is_active', true);
    }

    public function trip_destination_trips(): HasMany
    {
        return $this->hasMany(TripDestinationTrip::class);
    }
}

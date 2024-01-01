<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Trip extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia;

    protected $fillable = [
        'name',
        'slug',
        'duration_type',
        'duration_value_day',
        'starting_date_time',
        'age_range',
        'description',
        'is_active',
        'video_url',
        'itinerary_title',
        'user_id',
        'difficulty_level_id',
        'initial_factory'
    ];

    protected $hidden = [
        'initial_factory'
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(TripItinerary::class);
    }

    public function include_excludes(): HasOne
    {
        return $this->hasOne(TripIncludeExclude::class);
    }

    public function map(): HasOne
    {
        return $this->hasOne(TripMap::class);
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(TripFaq::class);
    }

    public function extra_service(): HasOne
    {
        return $this->hasOne(TripExtraService::class);
    }

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(TripActivity::class, 'trip_activity_trip', 'trip_id', 'trip_activity_id')->withTimestamps();
    }

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(TripDestination::class, 'trip_destination_trip', 'trip_id', 'trip_destination_id')->withTimestamps();
    }

    public function trip_metas(): HasMany
    {
        return $this->hasMany(CustomTripMeta::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(TripPrice::class);
    }

    public function trip_destination_trips(): HasMany
    {
        return $this->hasMany(TripDestinationTrip::class);
    }

    public function dates(): HasMany
    {
        return $this->hasMany(TripDate::class);
    }

    public function difficulty_level(): BelongsTo
    {
        return $this->belongsTo(DifficultyLevel::class);
    }
}

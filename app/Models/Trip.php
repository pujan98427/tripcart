<?php

namespace App\Models;

use App\Enums\PriceCategoryEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trip extends Model
{
    use HasFactory, SoftDeletes;

    protected $casts = [
        'age_range' => 'array',
    ];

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
        'buffer_time',
        'user_id',
        'difficulty_level_id',
        'other_info',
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
        return $this->hasMany(TripFaq::class)->orderBy('order');
    }

    public function extra_service(): HasOne
    {
        return $this->hasOne(TripExtraService::class);
    }

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(
            TripActivity::class,
            'trip_activity_trip',
            'trip_id',
            'trip_activity_id'
        )->withTimestamps();
    }

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(
            TripDestination::class,
            'trip_destination_trip',
            'trip_id',
            'trip_destination_id'
        )->withTimestamps();
    }

    public function trip_metas(): HasMany
    {
        return $this->hasMany(CustomTripMeta::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(TripPrice::class)->orderBy('is_default', 'DESC');
    }

    public function adultPrice(): HasOne
    {
        return $this->hasOne(TripPrice::class)->whereHas('TripPriceCategory', function ($query) {
            $query->where('slug', PriceCategoryEnum::ADULT);
        });
    }

    public function dates(): HasMany
    {
        return $this->hasMany(TripDate::class);
    }

    public function difficultyLevel(): BelongsTo
    {
        return $this->belongsTo(DifficultyLevel::class);
    }

//    public function defaultImage()
//    {
//        dd($this->galleryableOne());
//        return $this->galleryableOne()->image;
//    }

    public function defaultImage(): MorphOne
    {
        return $this->morphOne(Galleryable::class, 'galleryable')->oldest();
    }

    public function galleries(): MorphToMany
    {
        return $this->morphToMany(Gallery::class, 'galleryable');
    }

    public function defaultBufferTime(): string|false
    {
        return json_encode([
            'time' => 2,
            'duration' => 'day'
        ]);
    }
}

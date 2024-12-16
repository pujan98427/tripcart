<?php

namespace App\Models;

use App\Services\Cache\TripCacheService;
use App\Services\TripDate\NextDepartureService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Routing\Pipeline;
use Illuminate\Support\Facades\Cache;
class Trip extends Model
{
    use HasFactory, SoftDeletes;

    protected $casts = [
        'age_range' => 'array',
        'focus_keywords' => 'array'
    ];

    protected $fillable = [
        'type',
        'name',
        'slug',
        'duration_type',
        'duration_value_day',
        'hours',
        'minutes',
        'starting_date_time',
        'age_range',
        'excerpt',
        'description',
        'is_active',
        'video_url',
        'itinerary_title',
        'buffer_time',
        'user_id',
        'agency_id',
        'faq_section_title',
        'difficulty_level_id',
        'other_info',
        'focus_keywords',
        'initial_factory',
        'is_published',
        'accept_deposit_payment',
    ];

    protected $hidden = [
        'initial_factory'
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function filteredTripList()
    {
        $trips = (new Trip())
            ->getAllTrips()
            ->where('agency_id', userAgency('id'))
            ->whereInitialFactory(false)
            ->select(['id', 'name', 'slug', 'type', 'duration_type', 'duration_value_day', 'hours', 'minutes', 'starting_date_time', 'age_range', 'is_active','is_published', 'description', 'created_at'])
            ->latest();

        return app(Pipeline::class)
            ->send($trips)
            ->through([
                \App\QueryFilters\SearchTrip::class,
            ])
            ->thenReturn()->paginate(request()->input('perpage', 10));
    }

    public function getAllTrips()
    {
        return Trip::with([
            'defaultImage.image', 'galleries', 'itineraries.galleries', 'include_excludes','map','map.galleries', 'prices' => fn($query) => $query->with('groupDiscounts')
        ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(TripItinerary::class)->where("title", "!=", "");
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

    public function tripExtraServices(): HasMany
    {
        return $this->hasMany(TripExtraService::class);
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

    public function defaultCategoryPrice(): HasOne
    {
        return $this->hasOne(TripPrice::class)
            ->whereHas('TripPriceCategory', function($query) {
                $query->where('is_default', true);
            });
    }

    public function groupDiscounts()
    {
        return $this->hasManyThrough(TripGroupDiscount::class, TripPrice::class, 'trip_id', 'discountable_id', 'id', 'id')
            ->where('discountable_type', 'App\Models\TripPrice')
            ->orderBy("min_person", "ASC");
    }

    public function defaultPrice(): HasOne
    {
        return $this->hasOne(TripPrice::class)->where('is_default', true);
    }
    public function cutOfDetail(): HasOne
    {
        return $this->hasOne(TripDate::class)->select('trip_id','cutoff_time','cutoff_type');
    }
    public function dates(): HasMany
    {
        return $this->hasMany(TripDate::class);
    }

    public function difficultyLevel(): BelongsTo
    {
        return $this->belongsTo(DifficultyLevel::class);
    }

    public function defaultImage(): MorphOne
    {
        return $this->morphOne(Galleryable::class, 'galleryable')->orderBy('created_at')->orderBy('id');
    }

    public function galleries(): MorphToMany
    {
        return $this->morphToMany(Gallery::class, 'galleryable')->withPivot('thumbnail_path');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function defaultBufferTime(): string|false
    {
        return json_encode([
            'time' => 2,
            'duration' => 'day'
        ]);
    }

    public function seoSetting(): MorphOne
    {
        return $this->morphOne(PageSeoSetting::class, 'seoable');
    }

    public function seoSocialSetting(): MorphMany
    {
        return $this->morphMany(PageSocialSeoSetting::class, 'seoable');
    }

    public function extraServices()
    {
        return $this->belongsToMany(ExtraService::class, "trip_extra_services", "trip_id", "extra_service_id");
    }

    public function userTripInfos()
    {
        return $this->hasMany(UserTripInfo::class);
    }
    public function nextDepartures()
    {
        $trip_next_departure_service_cache_name = "trip_next_departure_service_{$this->id}";
        if (Cache::has($trip_next_departure_service_cache_name)) {
            $dates = Cache::get($trip_next_departure_service_cache_name);
        }else{
            $pricing   = $this->prices->where('is_default', 1)->first();
            $dates = $pricing ? NextDepartureService::setDuration($this->duration_value_day, $this->duration_type)
                    ->setBufferTime($this->buffer_time)
                    ->setTripSlug($this->slug)
                    ->queryDomain($this->agency_id)
                    ->setDefaultPriceCategoryId($pricing->trip_price_category_id)
                    ->dates($this->id,3) : '';
            Cache::put($trip_next_departure_service_cache_name, $dates, now()->addDay());
        }
        return $dates;
    }

    public function rooms()
    {
        return $this->hasMany(TripRoomSetting::class, 'trip_id');
    }

    public function scopeFilterByUserAgency($query)
    {
        return $query->where('agency_id', userAgency('id'));
    }

    protected static function booted()
    {
        static::saved(function ($model) {
            TripCacheService::clearCacheByTrip($model);
        });
        static::deleted(function ($model) {
            TripCacheService::clearCacheByTrip($model);
        });
    }
}

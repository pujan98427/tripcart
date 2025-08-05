<?php

namespace App\Models;

use App\CacheService\TripCacheService;
use App\Enums\PaymentStatusType;
use App\Models\Tour\TourAltitudeChart;
use App\Models\Tour\GlobalExcludes;
use App\Models\Tour\GlobalIncludes;
use App\Traits\Cacheable;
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
use App\Services\Redis\Client\RedisService;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Trip extends Model
{
    use HasFactory, SoftDeletes, Cacheable;

    protected $casts = [
        'age_range' => 'array',
        'focus_keywords' => 'array',
        'is_sticky' => 'boolean',
        'mandatory_insurance' => 'boolean',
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
        'show_review',
        'deposit_type',
        'is_deposit_amount_enabled',
        'deposit_value',
        'trip_id',
        'enabled',
        'type',
        'link',
        'open_in_new_tab',
        'html_code',
        'package_type',
        'tour_label',
        'published_on',
        'is_sticky',
        'inclusion_type',
        'exclude_type',
        'altitude_chart_desc',
        'primary_trip_price_category_id',
        'mandatory_insurance',
        'insurance_type'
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
            ->select(['id', 'name', 'slug', 'type', 'duration_type', 'duration_value_day', 'hours', 'minutes', 'starting_date_time', 'age_range', 'is_active', 'is_published', 'description', 'created_at', 'is_sticky', 'package_type'])
            ->latest();

        return app(Pipeline::class)
            ->send($trips)
            ->through([
                \App\QueryFilters\SearchTrip::class,
                \App\QueryFilters\SearchPublished::class,
                \App\QueryFilters\TourType::class,
                \App\QueryFilters\SearchActivityId::class,
                \App\QueryFilters\SearchDestinationId::class,
            ])
            ->thenReturn()->paginate(request()->input('perPage', 10));
    }

    public function getAllTrips()
    {
        return Trip::with([
            'defaultImage.image',
            'galleries',
            'itineraries.galleries',
            'include_excludes',
            'map',
            'map.galleries',
            'prices' => fn($query) => $query->with('groupDiscounts')
        ])->with(['bookings' => function ($query) {
            $query->whereHas('payments', function ($q) {
                $q->where('status', PaymentStatusType::COMPLETED);
            });
        }]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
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
    public function faqable(): MorphTo
    {
        return $this->morphTo();
    }
    public function customBookingLink(): HasOne
    {
        return $this->hasOne(CustomBookingLink::class);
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
            ->whereHas('TripPriceCategory', function ($query) {
                $query->where('is_default', true);
            })
            ->orWhereHas('TripPriceCategory', function ($query) {
                $query->orderBy('id');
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
        return $this->hasOne(TripDate::class)->select('trip_id', 'cutoff_time', 'cutoff_type');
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
        return $this->morphToMany(Gallery::class, 'galleryable')->withPivot('thumbnail_path')->withTimestamps();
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
        $redisService = new RedisService;
        $nextDepartures = $redisService->get("$this->slug-next-departures");
        if (!$nextDepartures) {
            $tripCacheService = new TripCacheService;
            $tripCacheService->nextDepartures($this);
            $nextDepartures = $redisService->get("$this->slug-next-departures");
        }
        return $nextDepartures;
    }

    public function rooms()
    {
        return $this->hasMany(TripRoomSetting::class, 'trip_id');
    }

    public function packages(): HasMany
    {
        return $this->hasMany(TripPackage::class, 'trip_id');
    }

    public function scopeFilterByUserAgency($query)
    {
        return $query->where('agency_id', userAgency('id'));
    }

    public function ratingReviews(): BelongsToMany
    {
        return $this->belongsToMany(RatingReview::class, 'rating_review_trips')
            ->withTimestamps();
    }

    public function customTourTabs(): HasMany
    {
        return $this->hasMany(CustomTourTab::class, 'trip_id', 'id');
    }

    public function altitudeCharts(): HasMany
    {
        return $this->hasMany(TourAltitudeChart::class, 'trip_id', 'id');
    }
    public function customCategory(): BelongsToMany
    {
        return $this->belongsToMany(CustomTourSubCategory::class, 'category_tours', 'trip_id', 'custom_tour_sub_category_id');
    }

    public function predefinedIncludes(): BelongsToMany
    {
        return $this->belongsToMany(GlobalIncludes::class, 'predefined_tour_includes', 'trip_id', 'global_include_id');
    }

    public function predefinedExcludes(): BelongsToMany
    {
        return $this->belongsToMany(GlobalExcludes::class, 'predefined_tour_excludes', 'trip_id', 'global_exclude_id');
    }

    public function primaryTripPriceCategory()
    {
        return $this->belongsTo(TripPriceCategory::class, 'primary_trip_price_category_id');
    }

    // Travel Insurance Relationships
    public function travelInsurancePlans(): BelongsToMany
    {
        return $this->belongsToMany(TravelInsurancePlan::class, 'travel_insurance_plan_trip')
            ->withPivot([
                'title',
                'slug',
                'short_description',
                'pricing_type',
                'price',
                'coverage_details',
                'label',
                'is_default',
                'order'
            ])
            ->withTimestamps()
            ->orderBy('travel_insurance_plan_trip.order');
    }

    public function selectedTravelInsurancePlans(): HasMany
    {
        return $this->hasMany(TravelInsurancePlanTrip::class);
    }

    public function defaultTravelInsurance(): HasOne
    {
        return $this->hasOne(TravelInsurancePlanTrip::class)->where('is_default', true);
    }

    public function affiliateInsuranceLinks(): HasMany
    {
        return $this->hasMany(TripInsuranceAffiliateLink::class);
    }
}

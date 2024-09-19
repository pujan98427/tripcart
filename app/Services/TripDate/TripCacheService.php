<?php

namespace App\Services\TripDate;

use App\Models\Trip;
use App\Services\TripDate\DateService as TripDateService;
use Illuminate\Support\Facades\Cache;

class TripCacheService
{
    public static function setTripDatesCache(string|int $tripId)
    {
        $trip = Trip::with(["seoSetting", 'prices' => fn($query) => $query->with('groupDiscounts')])->find($tripId);
        $pricing   = $trip->prices->where('is_default', 1)->first();
        $trip_date_service_cache_name = "trip_date_service_{$tripId}";
        $tripDateService = $pricing ? TripDateService::setDuration($trip->duration_value_day, $trip->duration_type)
            ->setBufferTime($trip->buffer_time)
            ->setTripSlug($trip->slug)
            ->queryDomain($trip->agency_id)
            ->setDefaultPriceCategoryId($pricing->trip_price_category_id)
            ->dates($trip->id) : '';
        Cache::put($trip_date_service_cache_name, $tripDateService);
    }
}

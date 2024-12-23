<?php

namespace App\Services\Cache;

use Illuminate\Support\Facades\Cache;

class TripCacheService
{
    public static function clearCacheByTrip($trip)
    {
        $trip_by_slug_cache_name             = "trip_by_slug_{$trip->slug}_".authUserDomainKey();
        $trip_by_preview_slug_cache_name     = "trip_by_preview_slug_{$trip->slug}_".authUserDomainKey();
        $related_trips_cache_name            = "related_trips_{$trip->slug}_".authUserDomainKey();
        $user_trip_info_cache_name           = "user_trip_info_{$trip->id}";
        $agency_trip_durations_cache_name    = "agency_trip_durations_".userAgency('id');
        $trip_date_service_cache_name        = "trip_date_service_{$trip->id}";
        $trip_next_departure_service_cache_name        = "trip_next_departure_service_{$trip->id}";
        $agency_difficulty_levels_cache_name = "agency_difficulty_levels_{$trip->agency_id}";
        $agency_trip_activities_cache_name   = "agency_trip_activities_{$trip->agency_id}";
        $agency_trip_destinations_cache_name = "agency_trip_destinations_{$trip->agency_id}";
        $agency_trip_price_cache_name        = "agency_trip_price_{$trip->agency_id}";

        self::clearCacheByKey($trip_by_slug_cache_name);
        self::clearCacheByKey($trip_by_preview_slug_cache_name);
        self::clearCacheByKey($related_trips_cache_name);
        self::clearCacheByKey($user_trip_info_cache_name);
        self::clearCacheByKey($agency_trip_durations_cache_name);
        self::clearCacheByKey($trip_date_service_cache_name);
        self::clearCacheByKey($trip_next_departure_service_cache_name);
        self::clearCacheByKey($agency_difficulty_levels_cache_name);
        self::clearCacheByKey($agency_trip_activities_cache_name);
        self::clearCacheByKey($agency_trip_destinations_cache_name);
        self::clearCacheByKey($agency_trip_price_cache_name);

        $relates_to_trips_cache_name = "relates_to_{$trip->slug}_trips_".authUserDomainKey();
        if (Cache::has($relates_to_trips_cache_name)){
            $relates_to_trips = Cache::get($relates_to_trips_cache_name);
            foreach($relates_to_trips as $relates_to_trip){
                self::clearCacheByKey("related_trips_{$relates_to_trip}_".authUserDomainKey());
            }
        }
    }

    public static function clearCacheByTripHighlight($tripHighlight)
    {
        $trip_highlight_cache_name = "trip_highlight_" . authUserDomainKey();
        self::clearCacheByKey($trip_highlight_cache_name);
    }

    public static function clearCacheByCustomTripInfo($customTrip)
    {
        $custom_trip_info_cache_name = "custom_trip_info_" . userAgency('id');
        self::clearCacheByKey($custom_trip_info_cache_name);
    }
    public static function clearCacheByInquiryForm($inquiryForm)
    {
        $trip_inquiry_form_cache_name = "trip_inquiry_form_".authUserDomainKey();
        self::clearCacheByKey($trip_inquiry_form_cache_name);
    }
    public static function clearCacheBySoldOutForm($soldOutForm)
    {
        $trip_sold_out_form_cache_name = "trip_sold_out_form_".authUserDomainKey();
        self::clearCacheByKey($trip_sold_out_form_cache_name);
    }
    public static function clearCacheByKey($key)
    {
        if (Cache::has($key)) {
            Cache::forget($key);
        }
    }
}

<?php

namespace App\Services\Cache;

use Illuminate\Support\Facades\Cache;

class TripCacheService
{
    public static function clearCacheByTrip($trip)
    {
        $trip_by_slug_cache_name = "trip_by_slug_{$trip->slug}_".authUserDomainKey();
        $related_trips_cache_name = "related_trips_{$trip->slug}_".authUserDomainKey();
        self::clearCacheByKey($trip_by_slug_cache_name);
        self::clearCacheByKey($related_trips_cache_name);
    }
    
    public static function clearCacheByTripHighlight($tripHighlight)
    {
        $trip_highlight_cache_name = "trip_highlight_".authUserDomainKey();
        self::clearCacheByKey($trip_highlight_cache_name);
    }

    public static function clearCacheByKey($key)
    {
        if (Cache::has($key)) {
            Cache::forget($key);
        }
    }
}

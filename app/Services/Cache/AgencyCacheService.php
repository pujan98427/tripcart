<?php

namespace App\Services\Cache;

use Illuminate\Support\Facades\Cache;

class AgencyCacheService
{
    public static function clearCacheByAgency($agency)
    {
        self::clearCacheByCommonFeature();
    }
    public static function clearCacheByAgencyNavigation($navigation)
    {
        self::clearCacheByCommonFeature();
    }
    public static function clearCacheByAgencyNavigationMenu($navigation_menu)
    {
        self::clearCacheByCommonFeature();
    }
    public static function clearCacheBySeo($seo)
    {
        self::clearCacheByCommonFeature();
    }
    public static function clearCacheByActivity($activity)
    {
        $agency_trip_activities_cache_name = "agency_trip_activities_".userAgency('id');
        self::clearCacheByKey($agency_trip_activities_cache_name);
    }
    public static function clearCacheByDestination($destination)
    {
        $agency_trip_destinations_cache_name = "agency_trip_destinations_".userAgency('id');
        self::clearCacheByKey($agency_trip_destinations_cache_name);
    }
    public static function clearCacheByDifficultyLevel($difficultyLevel)
    {
        $agency_difficulty_levels_cache_name = "agency_difficulty_levels_".userAgency('id');
        self::clearCacheByKey($agency_difficulty_levels_cache_name);
    }
    public static function clearCacheByCommonFeature()
    {
        $agency_default_menu_cache_name = "agency_default_menu_" . authUserDomainKey();
        $user_agency_default_menu_cache_name = "user_agency_default_menu_".authUserDomainKey();
        $agency_trip_price_cache_name = "agency_trip_price_".userAgency('id');
        self::clearCacheByKey($agency_default_menu_cache_name);
        self::clearCacheByKey($user_agency_default_menu_cache_name);
        self::clearCacheByKey($agency_trip_price_cache_name);
    }

    public static function clearCacheByKey($key)
    {
        if (Cache::has($key)) {
            Cache::forget($key);
        }
    }
}

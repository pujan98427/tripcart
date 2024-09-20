<?php

namespace App\Services\Cache;

use Illuminate\Support\Facades\Cache;

class AgencyCacheService
{
    public static function clearCacheByAgency($agency)
    {
        $agency_default_menu_cache_name = "agency_default_menu_" . authUserDomainKey();
        self::clearCacheByKey($agency_default_menu_cache_name);
    }
    public static function clearCacheByAgencyNavigation($navigation)
    {
        $agency_default_menu_cache_name = "agency_default_menu_" . authUserDomainKey();
        self::clearCacheByKey($agency_default_menu_cache_name);
    }
    public static function clearCacheByAgencyNavigationMenu($navigation_menu)
    {
        $agency_default_menu_cache_name = "agency_default_menu_" . authUserDomainKey();
        self::clearCacheByKey($agency_default_menu_cache_name);
    }
    public static function clearCacheBySeo($seo)
    {
        $agency_seo_cache_name = "agency_seo_".userAgency('id');
        self::clearCacheByKey($agency_seo_cache_name);
    }

    public static function clearCacheByKey($key)
    {
        if (Cache::has($key)) {
            Cache::forget($key);
        }
    }
}

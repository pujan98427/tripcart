<?php

namespace App\Services\Cache;

use App\Models\Trip;
use Illuminate\Support\Facades\Cache;

class SeoCacheService
{
    public static function clearCache($pageSeo)
    {
        switch(trim(strtolower($pageSeo->seoable_type->name))){
            case 'trip':
                if($trip = Trip::select('slug')->find($pageSeo->seoable_id)){
                    $trip_by_slug_cache_name = "trip_by_slug_{$trip->slug}_".authUserDomainKey();
                    $trip_by_preview_slug_cache_name = "trip_by_preview_slug_{$trip->slug}_".authUserDomainKey();
                    self::clearCacheByKey($trip_by_slug_cache_name);
                    self::clearCacheByKey($trip_by_preview_slug_cache_name);
                }
                break;
            default:
                break;
        }
        
    }
    public static function clearCacheByKey($key)
    {
        if (Cache::has($key)) {
            Cache::forget($key);
        }
    }
}

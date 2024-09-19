<?php

namespace App\Services\Cache;

use Illuminate\Support\Facades\Cache;

class GlobalSettingCacheService
{
    public static function clearCacheByGlobalSetting($setting)
    {
        $agency_global_setting_cache_name = "agency_global_setting_".userAgency('id');
        $agency_master_global_setting_cache_name = "agency_master_global_setting_".userAgency('id');
        self::clearCacheByKey($agency_global_setting_cache_name);
        self::clearCacheByKey($agency_master_global_setting_cache_name);
    }
    public static function clearCacheByFeature($feature)
    {
        $agency_feature_cache_name = "agency_feature_".userAgency('id');
        self::clearCacheByKey($agency_feature_cache_name);
    }

    public static function clearCacheByKey($key)
    {
        if (Cache::has($key)) {
            Cache::forget($key);
        }
    }
}

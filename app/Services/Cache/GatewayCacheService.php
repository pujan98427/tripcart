<?php

namespace App\Services\Cache;

use Illuminate\Support\Facades\Cache;

class GatewayCacheService
{
    public static function clearCacheByGatewayMethod($gateWayMethod)
    {
        $default_gateway_method_conset_cache_name = "default_gateway_method_conset_" . authUserDomainKey();
        if (Cache::has($default_gateway_method_conset_cache_name)) {
            $methodSlugs = Cache::get($default_gateway_method_conset_cache_name);
            $gateway_method_by_method_slug_cache_name = "gateway_method_by_method_slug_".implode('_', $methodSlugs);
            self::clearCacheByKey($gateway_method_by_method_slug_cache_name);
        }
        self::clearCacheByKey($default_gateway_method_conset_cache_name);
    }
    public static function clearCacheByKey($key)
    {
        if (Cache::has($key)) {
            Cache::forget($key);
        }
    }
}

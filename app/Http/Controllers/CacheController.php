<?php

namespace App\Http\Controllers;

use App\Response\ApiResponse;
use App\Services\CloudFlare;
use App\Services\Redis\Agency\RedisService;

class CacheController extends Controller
{
    protected $redisService;

    /**
     * TripFrontController constructor.
     *
     * @param RedisService $redisService
     */
    public function __construct()
    {
        $this->redisService = new RedisService;
    }

    public function purgeCache()
    {
        try {
            $domain = userAgency('custom_domain');
            $cloudFlare = new CloudFlare();
            $cloudFlare->purgeCache($domain);
            return ApiResponse::success([],'Cache cleared successfully.');
        }catch (\Exception $e){
            return ApiResponse::error([], 'Failed to clear cache.');
        }
    }
    public function cacheClear()
    {
        try {
            $this->redisService->flushAll();
            return ApiResponse::success([],'Cache cleared successfully.');
        }catch (\Exception $e){
            return ApiResponse::error([], 'Failed to clear cache.');
        }
    }
    public function cacheAllClear()
    {
        try {
            $this->purgeCache();
            $this->cacheClear();
            return ApiResponse::success([],'Cache cleared successfully.');
        }catch (\Exception $e){
            return ApiResponse::error([], 'Failed to clear cache.');
        }
    }
}

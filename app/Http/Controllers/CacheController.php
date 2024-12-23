<?php

namespace App\Http\Controllers;

use App\Response\ApiResponse;
use App\Services\CloudFlare;
use Illuminate\Support\Facades\Artisan;

class CacheController extends Controller
{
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
            Artisan::call('cache:clear');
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

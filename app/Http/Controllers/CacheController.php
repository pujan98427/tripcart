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
            $response = $cloudFlare->purgeCache($domain);
            Artisan::call('cache:clear');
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
}

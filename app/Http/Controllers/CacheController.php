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
            return response()->json(['success' => 'Cache purged successfully.'], 200);
        }catch (\Exception $e){
            return response()->json(['error' => 'Failed to purge Cache.'], 500);
        }
    }
    public function cacheClear()
    {
        try {
            Artisan::call('cache:clear');
            return response()->json(['success' => 'Cache cleared successfully.'], 200);
        }catch (\Exception $e){
            return response()->json(['error' => 'Failed to clear cache.'], 500);
        }
    }
    public function cacheClear()
    {
        try {
            Artisan::call('cache:clear');
            return response()->json(['success' => 'Cache cleared successfully.'], 200);
        }catch (\Exception $e){
            return response()->json(['error' => 'Failed to clear cache.'], 500);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Response\ApiResponse;
use App\Services\CloudFlare;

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
}

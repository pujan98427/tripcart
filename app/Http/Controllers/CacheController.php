<?php

namespace App\Http\Controllers;

use App\Response\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;


class CacheController extends Controller
{
    public function purgeCache()
    {
        return $this->purgeCloudflareCache();
    }
    public function purgeCloudflareCache()
    {
        $url = config('travel-sass.cloudflare.purge.url');
        $email = config('travel-sass.cloudflare.purge.email');
        $key = config('travel-sass.cloudflare.purge.key');
        $token = config('travel-sass.cloudflare.purge.token');
        $client = new Client();

        try {
            $response = $client->post($url, [
                'headers' => [
                    'Authorization' => "Bearer $token",
                    'X-Auth-Email' => $email,
                    'X-Auth-Key' => $key,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'purge_everything' => true,
                ],
            ]);

            $response->getBody()->getContents();
            return response()->json(['success' => 'Cloudflare cache purged successfully.'], 200);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return ApiResponse::error([], "Failed to purge Cloudflare cache.", 500);
        }
    }
}

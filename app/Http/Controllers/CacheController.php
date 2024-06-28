<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;


class CacheController extends Controller
{
    public function purgeCache()
    {
        return $this->purgeCloudflareCache();
    }
    public function purgeCloudflareCache()
    {
        $url = config('services.cloudflare.purge.url');
        // $email = config('services.cloudflare.purge.email');
        // $key = config('services.cloudflare.purge.key');
        $token = config('services.cloudflare.purge.token');
        $client = new Client();

        try {
            $response = $client->post($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'purge_everything' => true,
                ],
            ]);

            return $response->getBody()->getContents();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to purge Cloudflare cache.'], 500);
        }
        // $client = new Client();

        // try {
        //     $response = $client->post($url, [
        //         'headers' => [
        //             'X-Auth-Email' => $email,
        //             'X-Auth-Key' => $key,
        //             'Content-Type' => 'application/json',
        //         ],
        //         'json' => [
        //             'purge_everything' => true,
        //         ],
        //     ]);

        //     return $response->getBody()->getContents();
        // } catch (\Exception $e) {
        //     return response()->json(['error' => 'Failed to purge Cloudflare cache.'], 500);
        // }
    }
}

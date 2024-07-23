<?php

namespace App\Http\Controllers;

use App\Services\CloudFlare;

class CacheController extends Controller
{

    public function __construct()
    {

    }
    public function purgeCache()
    {
        $cloudFlare = new CloudFlare();
        $response = $cloudFlare->purgeCache();
        $response->getBody()->getContents();
        return response()->json(['success' => 'Cloudflare cache purged successfully.'], 200);
    }

    public function addCloudflareRecord()
    {
//        $domain = "aecg.edu.np";
        $domain = "kharelorg.com.np";
        $content = "5.78.87.127";
        $cloudFlare = new CloudFlare();
        $res = $cloudFlare->addDnsRecord($domain, $content);
        dd($res);
    }
}

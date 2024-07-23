<?php

namespace App\Services;

use App\Response\ApiResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CloudFlare
{
    private $email;
    private $accountId;
    private $bearerToken;
    private $globalApiKey;

    public array $URL;
    private array $headers;

    public function __construct()
    {
        $this->email = config("travel-sass.cloudflare.email");
        $this->accountId = config("travel-sass.cloudflare.account_id");
        $this->bearerToken = config("travel-sass.cloudflare.auth_token");
        $this->globalApiKey = config("travel-sass.cloudflare.global_api_key");

        $this->URL = [
            "addZone" => "https://api.cloudflare.com/client/v4/zones",
            "addDns" => "https://api.cloudflare.com/client/v4/zones/{zoneId}/dns_records",
            "listZone" => "https://api.cloudflare.com/client/v4/zones",
            "purgeCache" => "https://api.cloudflare.com/client/v4/zones/{accountId}/purge_cache",
        ];

        $this->setHeader();
    }

    private function setHeader(): void
    {
        $this->headers =  [
            'Content-Type' => 'application/json',
            'Authorization' => "Bearer $this->bearerToken",
            'X-Auth-Email' => $this->email,
            'X-Auth-Key' => $this->globalApiKey,
        ];
    }

    public function addDnsRecord($domain, $content)
    {
        $zoneResponse = $this->addZone($domain);
        if ($zoneResponse->success) {
            $zoneId = $zoneResponse->result->id;
        }else{
            $response = $this->getZoneByDomainName($domain);
            $zoneId = $response->id;
        }

        return $this->addDnsToZone($zoneId, $content);
    }

    public function getZoneByDomainName($domain)
    {
        $listZoneUrl = $this->URL['listZone'] . "?name=$domain";

        $zoneResponse = Http::withHeaders($this->headers)->get($listZoneUrl);
        $response = collect(json_decode($zoneResponse->body()));

        return data_get($response, 'result.0');
    }

    public function addZone($domain, $type = 'full')
    {
        $addZoneUrl = $this->URL['addZone'];
        $zonePayload = [
            "name" => $domain,
            "account" => ["id" => $this->accountId],
            "type" => $type,
            "jump_start" => true,
        ];
        $zoneResponse = Http::withHeaders($this->headers)->post($addZoneUrl, $zonePayload);

        return json_decode($zoneResponse->body());
    }

    public function addDnsToZone($zoneId, $content, $name="@", $type = 'A', $ttl = 3600, $comment = null)
    {
        $addDnsUrl = str_replace("{zoneId}", $zoneId, $this->URL['addDns']);

        $dnsPayload = [
            "content" => $content,
            "name" => $name,
            "proxied" => true,
            "type" => $type,
            "comment" => $comment,
            "id" => $zoneId,
            "ttl" => $ttl
        ];

        $dnsResponse = Http::withHeaders($this->headers)->post($addDnsUrl, $dnsPayload);

        return json_decode($dnsResponse->body());
    }

    public function purgeCache()
    {
        $url = str_replace("{accountId}", $this->accountId, $this->URL['purgeCache']);
        $payload = [
            'json' => ['purge_everything' => true]
        ];
        try {
            $response = Http::withHeaders($this->headers)->post($url, $payload);

            return json_decode($response->body());
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return ApiResponse::error([], "Failed to purge Cloudflare cache.", 500);
        }
    }

}

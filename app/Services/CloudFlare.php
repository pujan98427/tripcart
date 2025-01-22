<?php

namespace App\Services;

use App\Response\ApiResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * CloudFlare Service SDK
 */
class CloudFlare
{
    private $zoneId;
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
            "purgeCache" => "https://api.cloudflare.com/client/v4/zones/{zoneId}/purge_cache",
            "removeZone" => "https://api.cloudflare.com/client/v4/zones/{zoneId}",
            "listDnsRecord" => "https://api.cloudflare.com/client/v4/zones/{zoneId}/dns_records",
            "removeDnsRecord" => "https://api.cloudflare.com/client/v4/zones/{zoneId}/dns_records/{dnsRecordId}",
            "addCustomHostname" => "https://api.cloudflare.com/client/v4/zones/{zoneId}/custom_hostnames",
            "getCustomHostname" => "https://api.cloudflare.com/client/v4/zones/{zoneId}/custom_hostnames?hostname={hostname}",
            "removeCustomHostname" => "https://api.cloudflare.com/client/v4/zones/{zoneId}/custom_hostnames/{customHostnameId}",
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

    /**
     * Add Zone and DNS record to CloudFlare for a domain
     * @param [type] $domain
     * @param [type] $content
     * @return void
     */
    public function addDnsRecord($domain, $content, $type="A")
    {
        $domain = $this->cleanDomain($domain);
        $zoneId = null;
        $domainZoneResponse = $this->getZoneByDomainName($domain);
        if ($domainZoneResponse) {
            $zoneId = $domainZoneResponse->id;
        } else {
            $zoneResponse = $this->addZone($domain);
            if ($zoneResponse->success) {
                $zoneId = $zoneResponse->result->id;
            }
        }

        if (!$zoneId) return false;

        $dns =  $this->addDnsToZone($zoneId, $content,'@', $type);

        $zone = $domainZoneResponse ? $domainZoneResponse : $zoneResponse->result;
        return [
            'zone' => $zone,
            'dns' => $dns
        ];
    }

    public function getZoneByDomainName($domain)
    {
        $listZoneUrl = $this->URL['listZone'] . "?name=$domain";
        try {
            $zoneResponse = Http::withHeaders($this->headers)->get($listZoneUrl);
            $response = json_decode($zoneResponse->body());

            if ($response->success) {
                $result =  data_get($response, 'result.0');
                $this->zoneId = data_get($result, 'id');
                return $result;
            }
            return false;
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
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
        try {
            $zoneResponse = Http::withHeaders($this->headers)->post($addZoneUrl, $zonePayload);
            return json_decode($zoneResponse->body());
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    public function listDnsRecords($zoneId)
    {
        $listDnsUrl = str_replace("{zoneId}", $zoneId, $this->URL['listDnsRecord']);
        try {
            $zoneResponse = Http::withHeaders($this->headers)->get($listDnsUrl);
            return json_decode($zoneResponse->body());
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    public function removeDnsRecord($zoneId)
    {
        /**
         * List all dns records
         */
        $dnsRecords = $this->listDnsRecords($zoneId);

        if (!$dnsRecords->success) return false;

        /**
         * Remove all dns records
         */
        if (!blank($dnsRecords->result)) {
            foreach ($dnsRecords->result as $dnsRecord) {
                $removeDnsRecordUrl = str_replace("{zoneId}", $zoneId, $this->URL['removeDnsRecord']);
                $removeDnsRecordUrl = str_replace("{dnsRecordId}", $dnsRecord->id, $removeDnsRecordUrl);
                try {
                    $dnsResponse = Http::withHeaders($this->headers)->delete($removeDnsRecordUrl);
                    $response = json_decode($dnsResponse->body());
                    if (!$response->success) {
                        return $response->errors;
                    }
                } catch (\Exception $e) {
                    Log::error($e->getMessage());
                }
            }
        }
        return true;
    }

    /**
     * Remove DNS record from CloudFlare, based on zoneId.
     * Remove Zone from CloudFlare.
     * @param [type] $zoneId
     * @return void
     */
    public function removeZone($zoneId)
    {
        /**
         * Remove all dns records before removing zone
         */
        $this->removeDnsRecord($zoneId);

        $removeZoneUrl = str_replace("{zoneId}", $zoneId, $this->URL['removeZone']);
        try {
            $zoneResponse = Http::withHeaders($this->headers)->delete($removeZoneUrl);
            return json_decode($zoneResponse->body());
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    /**
     * Add DNS record to a zone
     * @param [type] $zoneId
     * @param [type] $content
     * @param string $name
     * @param string $type
     * @param integer $ttl
     * @param [type] $comment
     * @return CloudFlare Response
     */
    public function addDnsToZone($zoneId, $content, $name = "@", $type = 'A', $ttl = 3600, $comment = null)
    {
        $addDnsUrl = str_replace("{zoneId}", $zoneId, $this->URL['addDns']);

        $dnsPayload = [
            "content" => $content,
            "name" => $name,
            "proxied" => false,
            "type" => $type,
            "comment" => $comment,
            "id" => $zoneId,
            "ttl" => $ttl
        ];
        try {
            $dnsResponse = Http::withHeaders($this->headers)->post($addDnsUrl, $dnsPayload);
            $response = json_decode($dnsResponse->body());
            if ($response->success) {
                return $response->result;
            } else {
                return $response->errors;
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    /**
     * Add custom hostname to tripcart.site zone
     * @param [type] $zoneId
     * @param [type] $hostname
     * @return void
     */
    public function addCustomHostname($domain,$zoneId){
        $url = str_replace("{zoneId}", $zoneId, $this->URL['addCustomHostname']);
        $domain = $this->cleanDomain($domain);

        $domains = [$domain, "www.$domain"];
        foreach ($domains as $hostname) {
            $payload = [
                'hostname' => $hostname,
            ];

            try {
                $response = Http::withHeaders($this->headers)->post($url, $payload);
                if (!$response['success']) {
                    $results[$hostname] = [
                        'success' => false,
                        'errors' => $response['errors'] ?? 'Unknown error occurred.',
                    ];
                }
                $results[$hostname] = [
                    'success' => true,
                    'data' => json_decode($response->body(), true),
                ];
            } catch (\Exception $e) {
                Log::error($e->getMessage());
            }
        }
        return $results;
    }
    /**
     * Remove custom hostname from tripcart.site zone
     * @param [type] $zoneId
     * @param [type] $hostname
     * @return void
     */
    public function removeCustomHostname($zoneId, $hostnameId){
        foreach ($hostnameId as $hostname) {
            $url = str_replace("{zoneId}", $zoneId, $this->URL['removeCustomHostname']);
            $url = str_replace("{customHostnameId}", $hostname, $url);

            try {
                $response = Http::withHeaders($this->headers)->delete($url);
                $results[$hostname] = [
                    'success' => true,
                    'data' => json_decode($response->body(), true),
                ];
            } catch (\Exception $e) {
                Log::error($e->getMessage());
            }
        }
        return $results;
    }

    /**
     * Purge cloudflare cache for a domain
     *  Api Reference: https://api.cloudflare.com/client/v4/zones/{zoneId}/purge_cache
     * @param [type] $domain
     * @return void
     */
    public function purgeCache($domain)
    {
        $domain = $this->cleanDomain($domain);
        $this->getZoneByDomainName($domain);
        $url = str_replace("{zoneId}", $this->zoneId, $this->URL['purgeCache']);

        $payload = [
            'purge_everything' => true
        ];
        try {
            $response = Http::withHeaders($this->headers)->post($url, $payload);
            return json_decode($response->body());
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    /**
     * Clean domain name
     * Remove www. from domain
     * @param [type] $domain
     * @return string
     */
    public function cleanDomain($domain)
    {
        $domain = parse_url($domain, PHP_URL_HOST);
        return str_replace('www.', '', $domain);
    }
}

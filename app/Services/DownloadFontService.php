<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DownloadFontService
{
    protected $fontsDir = 'fonts';

    // Guzzle client for making HTTP requests
    protected $client;

    public function __construct()
    {
        $this->client = new Client();
    }
    public function downloadFonts($url, $fontName, $type = 'base', $agencyDomain)
    {
        // Step 1: Get the font URL from the request
        $fontUrl = $url;

        // Define the path to store the CSS file
        $domain = $agencyDomain;
        $cssFilePath = $this->fontsDir . '/' . $domain;
        
        // Ensure the directory exists
        if (!file_exists($cssFilePath)) {
            mkdir($cssFilePath, 0777, true);
        }

        $cssFilePath = $cssFilePath . '/' . $type . '-' . $fontName . '.css';

        // Delete the existing CSS file if it exists
        if (file_exists($cssFilePath)) {
            return true; // No need to re-download
        }

        // Check for existing `type-*.css` files and delete them
        $existingBaseFiles = glob($this->fontsDir . '/' . $domain . '/' . $type . '-*.css');
        foreach ($existingBaseFiles as $existingFile) {
            if ($existingFile !== $cssFilePath) {
                unlink($existingFile);  // Delete any other base-*.css or heading-*.css files
            }
        }

        // Step 2: Fetch the CSS content from the URL
        $cssContent = $this->fetchCss($fontUrl);

        if (!$cssContent) {
            Log::error("Failed to fetch CSS from: $fontUrl");
            throw new \Exception('Failed to download CSS');
        }

        // Step 3: Extract WOFF2 URLs from the CSS
        $woff2Urls = $this->extractWoff2Urls($cssContent);

        // Step 4: Download WOFF2 files and save locally
        foreach ($woff2Urls as $woff2Url) {
            $this->downloadWoff2File($woff2Url, $fontName);
        }

        // Step 5: Update the CSS content to use local WOFF2 files
        $updatedCss = $this->updateCssForLocalFiles($cssContent, $woff2Urls, $fontName);

        // Step 6: Save the updated CSS content to the local file
        if (!file_exists(dirname($cssFilePath))) {
            mkdir(dirname($cssFilePath), 0777, true);
        }
        file_put_contents($cssFilePath, $updatedCss);

        // Putting the fonts file in cache
        $cacheKey = $domain . '-' . $type . '-font';
        if(Cache::has($cacheKey)){
            Cache::forget($cacheKey);
        }
        Cache::put($cacheKey, $cssFilePath, now()->addDay());
        return true;
    }

    // Fetch CSS from the provided URL
    protected function fetchCss($url)
    {
        try {
            $response = $this->client->get($url, [
                'headers' => [
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36', // Mimics a browser request
                    'Accept' => 'text/css,*/*;q=0.1',
                    'Accept-Encoding' => 'gzip, deflate, br',
                    'Connection' => 'keep-alive',
                ]
            ]);
    
            if ($response->getStatusCode() === 200) {
                return $response->getBody()->getContents();
            }
        } catch (\Exception $e) {
            Log::error('Failed to fetch CSS: ' . $e->getMessage());
            return null;
        }

        return null;
    }

    // Extract WOFF2 URLs from the CSS content
    protected function extractWoff2Urls($cssContent)
    {
        preg_match_all('/url\((https:\/\/[^)]+\.woff2)\)/', $cssContent, $matches);
        return $matches[1] ?? [];
    }

    // Download each WOFF2 file and save it locally
    protected function downloadWoff2File($woff2Url, $fontName)
    {
        $filename = basename($woff2Url);
        $filePath = $this->fontsDir . '/' . $fontName . '/' . $filename;

        if (!file_exists(dirname($filePath))) {
            mkdir(dirname($filePath), 0777, true);
        }

        try {
            $response = $this->client->get($woff2Url);
            if ($response->getStatusCode() === 200) {
                file_put_contents($filePath, $response->getBody());
            }else {
                throw new \Exception("Failed to download WOFF2 file: $woff2Url");
            }
        } catch (\Exception $e) {
            Log::error("Failed to download WOFF2 file: $woff2Url, Error: " . $e->getMessage());
            throw $e;
        }
    }

    // Update the CSS content to point to locally stored WOFF2 files
    protected function updateCssForLocalFiles($cssContent, $woff2Urls, $fontName)
    {
        foreach ($woff2Urls as $woff2Url) {
            $filename = basename($woff2Url);
            $localUrl = '/fonts' . '/' . $fontName . '/' . $filename;
            $cssContent = str_replace($woff2Url, $localUrl, $cssContent);
        }
        return $cssContent;
    }
}

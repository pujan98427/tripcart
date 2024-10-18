<?php

namespace App\Jobs;

use GuzzleHttp\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class DownloadFontsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // Directory to save fonts
    protected $fontsDir;
    protected $client;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $fontLink,
        public string $fontName,
        public string $type
        )
    {
        $this->fontsDir = 'fonts';
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        Log::info("Initiating font download for {$this->fontName}");
        try {
            $this->client = new Client(); // Initialize the Guzzle client
            // Fetch the CSS and download the fonts as needed
            $this->downloadFonts($this->fontLink, $this->fontName, $this->type);
        } catch (\Exception $e) {
            Log::error("Font download failed for {$this->fontName}: " . $e->getMessage());
            throw $e;
        }
    }

    public function downloadFonts($url, $fontName, $type = 'base')
    {
        // Step 1: Get the font URL from the request
        $fontUrl = $url;

        // Define the path to store the CSS file
        $domain = userAgency('domain');
        $cssFilePath = $this->fontsDir . '/' . $domain;
        
        // Ensure the directory exists
        if (!File::exists($cssFilePath)) {
            File::makeDirectory($cssFilePath, 0755, true);
        }

        Log::info("Agency directory for fonts created");

        $cssFilePath = $cssFilePath . '/' . $type . '-' . $fontName . '.css';

        // Delete the existing CSS file if it exists
        if (File::exists($cssFilePath)) {
            return true; // No need to re-download
        }

        // Check for existing `type-*.css` files and delete them
        $existingBaseFiles = File::glob($this->fontsDir . '/' . $domain . '/' . $type . '-*.css');
        foreach ($existingBaseFiles as $existingFile) {
            if ($existingFile !== $cssFilePath) {
                File::delete($existingFile);  // Delete any other base-*.css or heading-*.css files
            }
        }

        Log::info("Removed existing CSS files");
        // Step 2: Fetch the CSS content from the URL
        $cssContent = $this->fetchCss($fontUrl);

        if (!$cssContent) {
            Log::error("Failed to fetch CSS from: $fontUrl");
            throw new \Exception('Failed to download CSS');
        }

        // Step 3: Extract WOFF2 URLs from the CSS
        $woff2Urls = $this->extractWoff2Urls($cssContent);

        Log::info("Extracted WOFF2 URLs from CSS");
        // Step 4: Download WOFF2 files and save locally
        foreach ($woff2Urls as $woff2Url) {
            $this->downloadWoff2File($woff2Url, $fontName);
        }

        Log::info("Downloaded WOFF2 files");
        // Step 5: Update the CSS content to use local WOFF2 files
        $updatedCss = $this->updateCssForLocalFiles($cssContent, $woff2Urls, $fontName);

        // Step 6: Save the updated CSS content to the local file
        if (!File::exists(dirname($cssFilePath))) {
            File::makeDirectory(dirname($cssFilePath), 0755, true);
        }
        Log::info("Saving updated CSS to: $cssFilePath");
        File::put($cssFilePath, $updatedCss);

        Log::info("Font download completed for: $fontName");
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

        if (!File::exists(dirname($filePath))) {
            File::makeDirectory(dirname($filePath), 0755, true);
        }

        try {
            $response = $this->client->get($woff2Url);
            if ($response->getStatusCode() === 200) {
                File::put($filePath, $response->getBody());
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
            $localUrl = '/' . $this->fontsDir . '/' . $fontName . '/' . $filename;
            $cssContent = str_replace($woff2Url, $localUrl, $cssContent);
        }
        return $cssContent;
    }
}

<?php

namespace App\Services;

use App\Jobs\GoogleReviewJob;
use Illuminate\Support\Facades\Log;
use App\Models\Agency;
use App\Jobs\SyncRatingReviews;
use App\Jobs\TripadvisorReviewJob;
use App\Jobs\TrustpilotReviewJob;

class ReviewRetrivalService
{
    public static function fetchTripadvisorReviews($tripadvisorUrl, $rapidapikey, $agency, $returnAllReviews = false)
    {
        // Use regex to extract page id information of the Tripadvisor URL
        $regex = '/tripadvisor\.[^\/]+\/(?:.*?)-(d\d+)-[^\/]*\.html/i';
        preg_match($regex, $tripadvisorUrl, $matches);
        if (empty($matches)) {
            Log::error('Invalid Tripadvisor URL.');
        }
        // Extract the page ID from the URL
        $pageId = $matches[1] ?? null;
        // Remove the 'd' prefix from the page ID
        $pageId = substr($pageId, 1);
        try {
            $reviews = static::getTripAdvisorReviews($pageId, $rapidapikey, $agency, $returnAllReviews);
            return $reviews;
        } catch (\Throwable $th) {
            Log::error('Failed to fetch Tripadvisor reviews.');
        }
    }

    private static function getTripAdvisorReviews($pageId, $rapidapikey, $agency, $returnAllReviews = false)
    {
        // Scrape reviews from Tripadvisor using RapidAPI 
        if ($returnAllReviews) {
            $allReviews = [];
            $offset = 0;
            $limit = 20;
            $maxReviews = 100;
            do {
                $client = new \GuzzleHttp\Client();
                $response = $client->request('GET', 'https://tripadvisor.p.rapidapi.com/reviews/list', [
                    'query' => [
                        'location_id' => $pageId,
                        'offset' => $offset,
                        'limit' => $limit
                    ],
                    'headers' => [
                        'x-rapidapi-key' => $rapidapikey,
                        'x-rapidapi-host' => 'travel-advisor.p.rapidapi.com'
                    ]
                ]);
                $result = json_decode($response->getBody(), true);
                $totalReviews = $result['paging']['total_results'];
                if ($totalReviews < $maxReviews) {
                    $maxReviews = $totalReviews;
                }elseif($totalReviews > $maxReviews){
                    $remainingReviews = $totalReviews - $maxReviews;
                    $tripadvisor_offset = $offset + $limit;
                    TripadvisorReviewJob::dispatch($pageId, $rapidapikey, $remainingReviews, $tripadvisor_offset, $agency);
                }
                $offset += $limit;
                // Add the current page of reviews to our collection
                if (!empty($result['data'])) {
                    $allReviews = array_merge($allReviews, $result['data']);
                }
                $offset += $limit;
            } while (!empty($result['data']) && count($allReviews) < $maxReviews);
            return ['data' => $allReviews];
        }else{
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', 'https://tripadvisor.p.rapidapi.com/reviews/list', [
                'query' => ['location_id' => $pageId],
                'headers' => [
                    'x-rapidapi-key' => $rapidapikey,
                    'x-rapidapi-host' => 'travel-advisor.p.rapidapi.com'
                ]
            ]);
    
            return json_decode($response->getBody(), true);
        }
    }
    public static function fetchTrustPilotReviews($trustPilotUrl ,$rapidapikey, $agency, $returnAllReviews = false)
    {
        // Regex to capture the business identifier
        $regex = '/trustpilot\.com\/review\/([^\/\?]+)/i';
        preg_match($regex, $trustPilotUrl, $matches);

        if (empty($matches)) {
            Log::error('Invalid Trustpilot URL.');
        }

        $businessId = $matches[1] ?? null;
        try {
            $reviews = static::getTrustPilotReviews($businessId, $rapidapikey, $agency, $returnAllReviews);
            return $reviews;
        } catch (\Throwable $th) {
            Log::error('Failed to fetch Trustpilot reviews.');
        }
    }

    private static function getTrustPilotReviews($businessId ,$rapidapikey, $agency, $returnAllReviews)
    {
        // Scrape reviews from TrustPilot using RapidAPI 
        if ($returnAllReviews) {
            $allReviews = [];
            $page = 1;
            $max_pages = 5;
            do {
                $client = new \GuzzleHttp\Client();
                $response = $client->request('GET', "https://trustpilot-company-and-reviews-data.p.rapidapi.com/company-reviews?company_domain=$businessId&page=$page", [
                    'headers' => [
                        'x-rapidapi-key' => $rapidapikey,
                        'x-rapidapi-host' => 'trustpilot-company-and-reviews-data.p.rapidapi.com'
                    ]
                ]);

                $result = json_decode($response->getBody(), true);
                $totalReviews = $result['data']['total_reviews'];
                $total_pages = ceil($totalReviews / 20);
                if ($total_pages < $max_pages) {
                    $max_pages = $total_pages;
                }elseif($total_pages > $max_pages){
                    $remainingPages = $total_pages - $max_pages;
                    TrustpilotReviewJob::dispatch($businessId, $rapidapikey, $remainingPages, 5, $agency);
                }
                if (!empty($result['data']['reviews'])) {
                    $allReviews = array_merge($allReviews, $result['data']['reviews']);
                }
                $page++;
            } while (!empty($result['data']) && ($page < $max_pages));
            return ['data' => $allReviews];
        }else{
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', 'https://trustpilot-company-and-reviews-data.p.rapidapi.com/company-reviews', [
                'query' => ['company_domain' => $businessId],
                'headers' => [
                    'x-rapidapi-key' => $rapidapikey,
                    'x-rapidapi-host' => 'trustpilot-company-and-reviews-data.p.rapidapi.com'
                ]
            ]);
            return json_decode($response->getBody(), true);
        }
    }
    public static function fetchGoogleReviews($placeId, $rapidapikey, $agency, $returnAllReviews = false)
    {
        if (empty($placeId)) {
            Log::error('Invalid Google Place ID');
        }

        try {
            $reviews = static::getGoogleReviews($placeId, $rapidapikey, $agency, $returnAllReviews);
            return $reviews;
        } catch (\Throwable $th) {
            Log::error('Failed to fetch Google reviews.');
        }
    }

    private static function getGoogleReviews($placeId ,$rapidapikey, $agency, $returnAllReviews)
    {
        // Scrape reviews from Goole using RapidAPI
        if ($returnAllReviews) {
            $allReviews = [];
            $cursor = null;
            $limit = 20;
            $maxReviews = 100;
            do {
                $client = new \GuzzleHttp\Client();
                $response = $client->request('GET', 'https://maps-data.p.rapidapi.com/reviews.php', [
                    'headers' => [
                        'x-rapidapi-key' => $rapidapikey,
                        'x-rapidapi-host' => 'maps-data.p.rapidapi.com'
                    ],
                    'query' => [
                        'place_id' => $placeId,
                        'limit' => $limit,
                        'cursor' => $cursor
                    ]
                ]);
                $result = json_decode($response->getBody(), true);
                $cursor = $result['data']['reviews'][count($result['data']['reviews']) - 1]['review_cursor'];
                $totalReviews = $result['data']['review_count'];
                if ($totalReviews <= $maxReviews) {
                    $maxReviews = $totalReviews;
                }
                elseif ($totalReviews > $maxReviews) {
                    //queue the remaining reviews and save
                    $remainingReviews = $totalReviews - $maxReviews;
                    GoogleReviewJob::dispatch($placeId, $rapidapikey, $remainingReviews, $cursor, $agency);
                }

                if (!empty($result['data']['reviews'])) {
                    $allReviews = array_merge($allReviews, $result['data']['reviews']);
                }
            } while (!empty($result['data']['reviews']) && count($allReviews) < $maxReviews);
            return ['data' => $allReviews];
        }else{
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', 'https://maps-data.p.rapidapi.com/reviews.php', [
                'headers' => [
                    'x-rapidapi-key' => $rapidapikey,
                    'x-rapidapi-host' => 'maps-data.p.rapidapi.com'
                ],
                'query' => [
                    'place_id' => $placeId,
                    'limit' => '20'
                ]
            ]);
            return json_decode($response->getBody(), true);
        }
    }

    public static function syncRatingReviews(Agency $agency)
    {
        SyncRatingReviews::dispatch($agency);
    }
}
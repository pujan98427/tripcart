<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use App\Models\Agency;
use App\Jobs\SyncRatingReviews;

class ReviewRetrivalService
{
    public static function fetchTripadvisorReviews($tripadvisorUrl, $rapidapikey)
    {
        // Use regex to extract page id information of the TripAdvisor URL
        $regex = '/tripadvisor\.[^\/]+\/(?:.*?)-(d\d+)-[^\/]*\.html/i';
        preg_match($regex, $tripadvisorUrl, $matches);
        if (empty($matches)) {
            Log::error('Invalid TripAdvisor URL.');
        }
        // Extract the page ID from the URL
        $pageId = $matches[1] ?? null;
        // Remove the 'd' prefix from the page ID
        $pageId = substr($pageId, 1);
        try {
            $reviews = static::getTripAdvisorReviews($pageId, $rapidapikey);
            return $reviews;
        } catch (\Throwable $th) {
            Log::error('Failed to fetch TripAdvisor reviews.');
        }
    }

    private static function getTripAdvisorReviews($pageId, $rapidapikey)
    {
        // Scrape reviews from Tripadvisor using RapidAPI 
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
    public static function fetchTrustPilotReviews($trustPilotUrl ,$rapidapikey)
    {
        // Regex to capture the business identifier
        $regex = '/trustpilot\.com\/review\/([^\/\?]+)/i';
        preg_match($regex, $trustPilotUrl, $matches);

        if (empty($matches)) {
            Log::error('Invalid Trustpilot URL.');
        }

        $businessId = $matches[1] ?? null;
        try {
            $reviews = static::getTrustPilotReviews($businessId, $rapidapikey);
            return $reviews;
        } catch (\Throwable $th) {
            Log::error('Failed to fetch Trustpilot reviews.');
        }
    }

    private static function getTrustPilotReviews($businessId ,$rapidapikey)
    {
        // Scrape reviews from TrustPilot using RapidAPI 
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
    public static function fetchGoogleReviews($placeId, $rapidapikey)
    {
        if (empty($placeId)) {
            Log::error('Invalid Google Place ID');
        }

        try {
            $reviews = static::getGoogleReviews($placeId, $rapidapikey);
            return $reviews;
        } catch (\Throwable $th) {
            Log::error('Failed to fetch Google reviews.');
        }
    }

    private static function getGoogleReviews($placeId ,$rapidapikey)
    {
        // Scrape reviews from Goole using RapidAPI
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

    public static function syncRatingReviews(Agency $agency)
    {
        SyncRatingReviews::dispatch($agency);
    }
}
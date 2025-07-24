<?php

namespace App\Services;

use App\Models\Agency;
use Illuminate\Support\Facades\Log;

class TripadvisorRatingRetrivalService
{
    public static function fetchTripAdvisorReviews($pageId, $rapidapikey, $tripadvisor_offset, $limit)
    {
        if (empty($pageId)) {
            Log::error('Invalid Tripadvisor Page ID');
        }

        try {
            $reviews = static::getTripAdvisorReviews($pageId, $rapidapikey, $tripadvisor_offset, $limit);
            return $reviews;
        } catch (\Throwable $th) {
            Log::error('Failed to fetch Tripadvisor reviews.', ['error' => $th->getMessage()]);
        }
    }

    private static function getTripAdvisorReviews($pageId ,$rapidapikey, $tripadvisor_offset, $limit)
    {
        // Scrape reviews from Goole using RapidAPI
        $allReviews = [];
        $client = new \GuzzleHttp\Client();
        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://tripadvisor.p.rapidapi.com/reviews/list', [
            'query' => [
                'location_id' => $pageId,
                'offset' => $tripadvisor_offset,
                'limit' => $limit
            ],
            'headers' => [
                'x-rapidapi-key' => $rapidapikey,
                'x-rapidapi-host' => 'travel-advisor.p.rapidapi.com'
            ]
        ]);
        $result = json_decode($response->getBody(), true);
        // Add the current page of reviews to our collection
        if (!empty($result['data'])) {
            $allReviews = array_merge($allReviews, $result['data']);
        }
        return ['data' => $allReviews];
    }
}
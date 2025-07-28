<?php

namespace App\Services;

use App\Models\Agency;
use Illuminate\Support\Facades\Log;

class GoogleRatingRetrivalService
{
    public static function fetchGoogleReviews($placeId, $rapidapikey, $cursor)
    {
        if (empty($placeId)) {
            Log::error('Invalid Google Place ID');
        }

        try {
            $reviews = static::getGoogleReviews($placeId, $rapidapikey, $cursor);
            return $reviews;
        } catch (\Throwable $th) {
            Log::error('Failed to fetch Google reviews.', ['error' => $th->getMessage()]);
        }
    }

    private static function getGoogleReviews($placeId ,$rapidapikey, $cursor)
    {
        // Scrape reviews from Goole using RapidAPI
        $allReviews = [];
        $limit = 20;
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
        if (!empty($result['data']['reviews'])) {
            $allReviews = array_merge($allReviews, $result['data']['reviews']);
        }
        return ['data' => $allReviews,'cursor' => $cursor];
    }
}
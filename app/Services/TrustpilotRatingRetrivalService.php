<?php

namespace App\Services;

use App\Models\Agency;
use Illuminate\Support\Facades\Log;

class TrustpilotRatingRetrivalService
{
    public static function fetchTrustpilotReviews($businessId, $rapidapikey, $page)
    {
        if (empty($businessId)) {
            Log::error('Invalid Trustpilot URL');
        }

        try {
            $reviews = static::getTrustpilotReviews($businessId, $rapidapikey, $page);
            return $reviews;
        } catch (\Throwable $th) {
            Log::error('Failed to fetch Trustpilot reviews.', ['error' => $th->getMessage()]);
        }
    }

    private static function getTrustpilotReviews($businessId ,$rapidapikey, $page)
    {
        $allReviews = [];
        $client = new \GuzzleHttp\Client();
        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', "https://trustpilot-company-and-reviews-data.p.rapidapi.com/company-reviews?company_domain=$businessId&page=$page", [
            'headers' => [
                'x-rapidapi-key' => $rapidapikey,
                'x-rapidapi-host' => 'trustpilot-company-and-reviews-data.p.rapidapi.com'
            ]
        ]);

        $result = json_decode($response->getBody(), true);
        $totalReviews = $result['data']['total_reviews'];
        if (!empty($result['data']['reviews'])) {
            $allReviews = array_merge($allReviews, $result['data']['reviews']);
        }
        return ['data' => $allReviews];
    }
}
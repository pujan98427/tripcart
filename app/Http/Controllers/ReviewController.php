<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReviewResource;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    public function index() : JsonResponse
    {
        try{
            $reviewData = null;
            $review = Review::where("agency_id", userAgency('id'))->first();
            if ($review){
                $reviewData = new ReviewResource($review);
            }
            return response()->json($reviewData);
        }catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), 500);
        }
    }

    public function store(Request $request)
    {
        $this->validate($request,[
            'rapid_api_key'=>'required',
        ]);
        $review = Review::updateOrCreate([
            'agency_id' => userAgency('id'),
        ],[
            'user_id' => auth()->id(),
            'rapid_api_key' => $request->rapid_api_key,
            'show_tripadvisor_review' => $request->show_tripadvisor_review,
            'tripadvisor_business_url' => $request->tripadvisor_business_url,
            'show_google_review' => $request->show_google_review,
            'google_place_id' => $request->google_place_id,
            'show_trustpilot_review' => $request->show_trustpilot_review,
            'trustpilot_business_url' => $request->trustpilot_business_url,
        ]);
        return response()->json([
            'message' => "Saved successfully"
        ], 200);
    }

    public function fetchTripadvisorReviews(Request $request)
    {
        $tripadvisorUrl = $request->input('tripadvisor_url');
        // Use regex to extract page id information of the TripAdvisor URL
        $regex = '/tripadvisor\.[^\/]+\/(?:.*?)-(d\d+)-[^\/]*\.html/i';
        preg_match($regex, $tripadvisorUrl, $matches);

        if (empty($matches)) {
            return redirect()->back()->withErrors('Invalid TripAdvisor URL.');
        }

        // Extract the page ID from the URL
        $pageId = $matches[1] ?? null;
        // Remove the 'd' prefix from the page ID
        $pageId = substr($pageId, 1);

        $reviews = $this->getTripAdvisorReviews($pageId);
        return $reviews;
    }

    private function getTripAdvisorReviews($pageId)
    {
        // Scrape reviews from Tripadvisor using RapidAPI 
        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://tripadvisor.p.rapidapi.com/reviews/list', [
            'query' => ['location_id' => $pageId],
            'headers' => [
                'x-rapidapi-key' => '27a19137a8mshfe4b5be479ef2abp1d451cjsn59e2133c6f71',
                'x-rapidapi-host' => 'travel-advisor.p.rapidapi.com'
            ]
        ]);

        return json_decode($response->getBody(), true);
    }
    public function fetchTrustPilotReviews(Request $request)
    {
        $trustPilotUrl = $request->input('trustpilot_url');
        // Regex to capture the business identifier
        $regex = '/trustpilot\.com\/review\/([^\/\?]+)/i';
        preg_match($regex, $trustPilotUrl, $matches);

        if (empty($matches)) {
            return redirect()->back()->withErrors('Invalid Trustpilot URL.');
        }

        $businessId = $matches[1] ?? null;

        $reviews = $this->getTrustPilotReviews($businessId);
        return $reviews;
    }

    private function getTrustPilotReviews($businessId)
    {
        // Scrape reviews from TrustPilot using RapidAPI 
        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://trustpilot-company-and-reviews-data.p.rapidapi.com/company-reviews', [
            'query' => ['company_domain' => $businessId],
            'headers' => [
                'x-rapidapi-key' => '27a19137a8mshfe4b5be479ef2abp1d451cjsn59e2133c6f71',
                'x-rapidapi-host' => 'trustpilot-company-and-reviews-data.p.rapidapi.com'
            ]
        ]);

        return json_decode($response->getBody(), true);
    }
    public function fetchGoogleReviews(Request $request)
    {
        $placeId = $request->input('place_id');

        if (empty($placeId)) {
            return redirect()->back()->withErrors('Invalid Google Place ID');
        }
        $reviews = $this->getGoogleReviews($placeId);
        return $reviews;
    }

    private function getGoogleReviews($placeId)
    {
        // Scrape reviews from Goole using RapidAPI
        $client = new \GuzzleHttp\Client();
        $response = $client->request('GET', 'https://google-map-places.p.rapidapi.com/maps/api/place/details/json', [
            'headers' => [
                'x-rapidapi-key' => '27a19137a8mshfe4b5be479ef2abp1d451cjsn59e2133c6f71',
                'x-rapidapi-host' => 'google-map-places.p.rapidapi.com'
            ],
            'query' => [
                'place_id' => $placeId,
                'fields' => 'reviews'
            ]
        ]);
        return json_decode($response->getBody(), true)['result']['reviews'];
    }
}

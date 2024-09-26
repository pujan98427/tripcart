<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReviewResource;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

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
        $validator = Validator::make([], []);
        //Check whether the tripadvisor review is enabled and if yes check if url is valid
        if ($request->show_tripadvisor_review) {
            try {
                $this->fetchTripadvisorReviews($request->tripadvisor_business_url);
            } catch (\Throwable $th) {
                $validator->errors()->add('tripadvisor_business_url', "We can't find tripadvisor account.");
            }
        }
        //Check whether the google review is enabled and if yes check if place id is valid
        if ($request->show_google_review) {
            try {
                $this->fetchGoogleReviews($request->google_place_id);
            } catch (\Throwable $th) {
                $validator->errors()->add('google_place_id', "We can't find google place.");
            }
        }
        //Check whether the trustpilot review is enabled and if yes check if url is valid
        if ($request->show_trustpilot_review) {
            try {
                $this->fetchTrustPilotReviews($request->trustpilot_business_url);
            } catch (\Throwable $th) {
                $validator->errors()->add('trustpilot_business_url', "We can't find trustpilot business account.");
            }
        }
        // If there are any validation errors, throw a ValidationException
        if ($validator->errors()->isNotEmpty()) {
            throw new ValidationException($validator);
        }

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

    public function fetchTripadvisorReviews($tripadvisorUrl)
    {
        // Use regex to extract page id information of the TripAdvisor URL
        $regex = '/tripadvisor\.[^\/]+\/(?:.*?)-(d\d+)-[^\/]*\.html/i';
        preg_match($regex, $tripadvisorUrl, $matches);
        if (empty($matches)) {
            throw new \Exception('Invalid TripAdvisor URL.');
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
    public function fetchTrustPilotReviews($trustPilotUrl)
    {
        // Regex to capture the business identifier
        $regex = '/trustpilot\.com\/review\/([^\/\?]+)/i';
        preg_match($regex, $trustPilotUrl, $matches);

        if (empty($matches)) {
            throw new \Exception('Invalid Trustpilot URL.');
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
    public function fetchGoogleReviews($placeId)
    {
        if (empty($placeId)) {
            throw new \Exception('Invalid Google Place ID');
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

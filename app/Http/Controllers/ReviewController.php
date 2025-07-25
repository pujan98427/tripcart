<?php

namespace App\Http\Controllers;

use App\Enums\ReviewType;
use App\Http\Resources\ReviewResource;
use App\Models\RatingReview;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Response\ApiResponse;
use App\Services\Form\CustomFormService;
use App\Services\Redis\Agency\RedisService;
use App\Services\ReviewRetrivalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    protected $redisService;

    /**
     * TripFrontController constructor.
     *
     * @param RedisService $redisService
     */
    public function __construct()
    {
        $this->redisService = new RedisService;
    }

    public function index(): JsonResponse
    {
        try {
            $reviewData = null;
            $review = Review::where("agency_id", userAgency('id'))->first();
            if ($review) {
                $reviewData = new ReviewResource($review);
            }
            return response()->json($reviewData);
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), 500);
        }
    }

    public function customerReviews(): JsonResponse
    {
        $review = userAgency()->review;
        $reviews = [];
        if($review){
            if((bool)$review->show_tripadvisor_review){
                $reviews[] = [
                    'title' => 'Tripadvisor',
                    'slug' => 'tripadvisor',
                ];
            }
            if((bool)$review->show_google_review){
                $reviews[] = [
                    'title' => 'Google',
                    'slug' => 'google',
                ];
            }
            if((bool)$review->show_trustpilot_review){
                $reviews[] = [
                    'title' => 'Trustpilot',
                    'slug' => 'trustpilot',
                ];
            }
        }
        return response()->json([
            'reviews' => $reviews,
        ]);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'review_label' => 'nullable | string | max:255',
            'rapid_api_key' => 'required',
        ]);
        $validator = Validator::make([], []);
        $review = Review::where("agency_id", userAgency('id'))->first();
        //Check whether the tripadvisor review is enabled and if yes check if url is valid
        if ($request->show_tripadvisor_review) {
            if (!$review || ($review && $review->tripadvisor_business_url != $request->tripadvisor_business_url)) {
                try {
                    DB::table('trip_advisor_review_status')->where('agency_id', userAgency('id'))->delete();
                    // ReviewRetrivalService::fetchTripadvisorReviews($request->tripadvisor_business_url, $request->rapid_api_key, userAgency());
                    RatingReview::where('agency_id', userAgency('id'))->where('type', ReviewType::TRIPADVISOR)->delete();
                } catch (\Throwable $th) {
                    $validator->errors()->add('tripadvisor_business_url', "We can't find tripadvisor account.");
                }
            }
        }
        //Check whether the google review is enabled and if yes check if place id is valid
        if ($request->show_google_review) {
            if (!$review || ($review && $review->google_place_id != $request->google_place_id)) {
                try {
                    DB::table('google_review_status')->where('agency_id', userAgency('id'))->delete();
                    // ReviewRetrivalService::fetchGoogleReviews($request->google_place_id, $request->rapid_api_key, userAgency());
                    RatingReview::where('agency_id', userAgency('id'))->where('type', ReviewType::GOOGLE)->delete();
                } catch (\Throwable $th) {
                    $validator->errors()->add('google_place_id', "We can't find google place.");
                }
            }
        }
        //Check whether the trustpilot review is enabled and if yes check if url is valid
        if ($request->show_trustpilot_review) {
            if (!$review || ($review && $review->trustpilot_business_url != $request->trustpilot_business_url)) {
                try {
                    DB::table('trust_pilot_review_status')->where('agency_id', userAgency('id'))->delete();
                    // ReviewRetrivalService::fetchTrustPilotReviews($request->trustpilot_business_url, $request->rapid_api_key, userAgency());
                    RatingReview::where('agency_id', userAgency('id'))->where('type', ReviewType::TRUSTPILOT)->delete();
                } catch (\Throwable $th) {
                    $validator->errors()->add('trustpilot_business_url', "We can't find trustpilot business account.");
                }
            }
        }
        // If there are any validation errors, throw a ValidationException
        if ($validator->errors()->isNotEmpty()) {
            throw new ValidationException($validator);
        }

        $review = Review::updateOrCreate([
            'agency_id' => userAgency('id'),
        ], [
            'user_id' => auth()->id(),
            'review_label' => $request->review_label,
            'rapid_api_key' => $request->rapid_api_key,
            'show_tripadvisor_review' => $request->show_tripadvisor_review??false,
            'tripadvisor_business_url' => $request->tripadvisor_business_url,
            'show_google_review' => $request->show_google_review??false,
            'google_place_id' => $request->google_place_id,
            'show_trustpilot_review' => $request->show_trustpilot_review??false,
            'trustpilot_business_url' => $request->trustpilot_business_url,
        ]);
        Artisan::call('app:sync-review-rating', ['agency_id' => userAgency('id')]);
        $this->redisService->flushAll('homepage-review-list');
        // ReviewRetrivalService::syncRatingReviews(userAgency());
        $this->redisService->deleteMatching('review');
        return response()->json([
            'message' => "Saved successfully"
        ], 200);
    }

    public function loadMoreReviews(Request $request, CustomFormService $customFormService)
    {
        $reviews = $customFormService->loadMoreCustomerReview();
        $html = view("frontend.reviews.load-more-review", compact(['reviews']))->render();
        return response()->json([
            'html' => $html,
            'next_page' => $reviews['next_page'],
            'has_more_pages' => $reviews['has_more_pages'],
            'selectedReview' => $reviews['selectedReview'],
        ], 200);
    }

    public function allPlatforms(): JsonResponse
    {
        $platforms = [];
        $review = Review::where('agency_id', userAgency('id'))->first();
        if($review){
            if((bool)$review->show_tripadvisor_review){
                $platforms[] = 'Tripadvisor';
            }
            if((bool)$review->show_google_review){
                $platforms[] = 'Google';
            }
            if((bool)$review->show_trustpilot_review){
                $platforms[] = 'Trustpilot';
            }
        }

        return response()->json([
            'platforms' => $platforms,
        ]);
    }
}

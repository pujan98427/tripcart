<?php

namespace App\Http\Controllers;

use App\CacheService\TripCacheService;
use App\Http\Requests\RatingReview\IndexRequest;
use App\Http\Resources\RatingReviewResource;
use App\Models\RatingReview;
use App\Services\RatingReviewService;
use App\Models\Trip;
use App\Services\Redis\Agency\RedisService;
use App\Services\ReviewRetrivalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Pipeline\Pipeline;

class RatingReviewController extends Controller
{

    public function __construct(
        private readonly RedisService $redisService,
    ) {}

    public function index()
    {
        // Create a query with the same filters as the review list
        $baseQuery = RatingReview::query()
            ->where('agency_id', userAgency('id'));

        // Apply the same filters using Pipeline
        $filteredQuery = app(Pipeline::class)
            ->send($baseQuery)
            ->through([
                \App\QueryFilters\SearchReview::class,
                \App\QueryFilters\SearchType::class,
                \App\QueryFilters\SearchRating::class,
                \App\QueryFilters\ShowDisableReview::class,
            ])
            ->thenReturn();

        // Calculate average rating from the filtered query
        $averageRating = $filteredQuery->avg('rating');
        
        $meta = [
            'average_rating' => $averageRating ? round($averageRating, 1) : 0
        ];
        
        return RatingReviewResource::collection(RatingReview::filteredRatingReviewList())->additional([
            'meta' => $meta
        ]);
    }

    public function assignToTrip(Request $request)
    {
        $request->validate([
            'review_ids' => 'required|array',
            'review_ids.*' => 'exists:rating_reviews,id',
            'trip_id' => 'required|exists:trips,id'
        ]);

        try {
            $trip = Trip::findOrFail($request->trip_id);
            
            // Check if trip belongs to user's agency
            if ($trip->agency_id !== userAgency('id')) {
                return response()->json([
                    'message' => 'Unauthorized access to this trip'
                ], 403);
            }

            // Sync the reviews with the trip
            $trip->ratingReviews()->sync($request->review_ids);
            $this->redisService->flushAll("$trip->slug-review");

            return response()->json([
                'message' => 'Reviews assigned successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error assigning reviews: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removeFromTrip(Request $request)
    {
        $request->validate([
            'review_ids' => 'required|array',
            'review_ids.*' => 'exists:rating_reviews,id',
            'trip_id' => 'required|exists:trips,id'
        ]);

        try {
            $trip = Trip::findOrFail($request->trip_id);
            
            // Check if trip belongs to user's agency
            if ($trip->agency_id !== userAgency('id')) {
                return response()->json([
                    'message' => 'Unauthorized access to this trip'
                ], 403);
            }

            // Remove the specified reviews from the trip
            $trip->ratingReviews()->detach($request->review_ids);
            $this->redisService->flushAll("$trip->slug-review");
            return response()->json([
                'message' => 'Reviews removed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error removing reviews: ' . $e->getMessage()
            ], 500);
        }
    }
    //the above function is used to assign the reviews to the trip
    //the below function is used to assign the trips from the review
    public function storeTripsByReviewId(Request $request)
    {
        $request->validate([
            'rating_review_id' => 'required'
        ]);
        $ratingReview = RatingReview::findOrFail($request->rating_review_id);
        $ratingReview->trips()->detach();
        foreach ($request->selected_trips as $trip_slug) {
            $trip = Trip::where('slug', $trip_slug)->where('agency_id', userAgency('id'))->first();
            $trip->ratingReviews()->syncWithoutDetaching($ratingReview);
            $this->redisService->flushAll("$trip->slug-review");
        }
        return response()->json([
            'message' => 'Trips assigned successfully'
        ]);
    }

    public function getTripReviews($tripSlug)
    {
        $trip = Trip::where('slug', $tripSlug)->where('agency_id', userAgency('id'))->first();
        $reviews = RatingReviewResource::collection($trip->ratingReviews->where('disable_review', false));
        $show_review = $trip->show_review;
        $selected_reviews = $trip->ratingReviews()->pluck('rating_reviews.id')->toArray();
        return response()->json([
            'message' => 'Reviews fetched successfully',
            'data' => [
                'reviews' => $reviews,
                'selected_reviews' => $selected_reviews,
                'show_review' => $show_review
            ]
        ]);
    }

    public function storeTripReviews(Request $request, $tripSlug)
    {
        $request->validate([
            'show_review' => 'required',
        ]);
        try {
            $trip = Trip::where('slug', $tripSlug)->where('agency_id', userAgency('id'))->first();            
            $selected_reviews = explode(',', $request->selected_reviews);
            $trip->ratingReviews()->detach();
            foreach ($selected_reviews as $review) {
                if ($review != '') {
                    $trip->ratingReviews()->syncWithoutDetaching($review);
                }
            }
            $trip->update([
                'show_review'=>$request->show_review == 'true' ? true : false,
                'published_on' => $request->published_on??$trip->published_on,
                'is_published' => $request->has('is_published') ? booleanValToNum($request->is_published) : $trip->is_published,
            ]);
            $this->redisService->delete('homepage-review-list');
            if (!$trip->wasChanged()) {
                app(TripCacheService::class)->updateCache($trip);
            }
            return response()->json([
                'message' => 'Reviews stored successfully'
            ]);
        }catch(\Exception $e){
            return response()->json([
                'message' => 'Error storing reviews: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteTripReview($tripSlug, $id)
    {
        $trip = Trip::where('slug', $tripSlug)->where('agency_id', userAgency('id'))->first();
        $trip->ratingReviews()->detach($id);
        $this->redisService->flushAll("$trip->slug-review");
        $this->redisService->flushAll('homepage-review-list');
        return response()->json([
            'message' => 'Review deleted successfully'
        ]);
    }

    public function disableReview($reviewId)
    {
        $review = RatingReview::where('id', $reviewId)->where('agency_id', userAgency('id'))->first();
        $review->disable_review = !$review->disable_review;
        $review->save();
        $this->redisService->deleteMatching('review');
        $this->redisService->flushAll('homepage-review-list');
        return response()->json([
            'message' => 'Review disabled successfully'
        ]);
    }

    public function syncPlatformReviews()
    {
        // ReviewRetrivalService::syncRatingReviews(userAgency());
        Artisan::call('app:sync-review-rating', ['agency_id' => userAgency('id')]);
        $this->redisService->flushAll();
        return response()->json([
            'message' => 'Reviews synced successfully'
        ]);
    }
}

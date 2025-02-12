<?php

namespace App\Http\Controllers;

use App\Http\Requests\RatingReview\IndexRequest;
use App\Http\Resources\RatingReviewResource;
use App\Models\RatingReview;
use App\Services\RatingReviewService;
use App\Models\Trip;
use Illuminate\Http\Request;


class RatingReviewController extends Controller
{

    public function index()
    {
        $averageRating = RatingReview::where('agency_id', userAgency('id'))->avg('rating');
        $meta = [
            'average_rating' => round($averageRating, 1)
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
        foreach ($request->selected_trips as $trip_slug) {
            $trip = Trip::where('slug', $trip_slug)->where('agency_id', userAgency('id'))->first();
            $trip->ratingReviews()->sync($ratingReview);
        }
        return response()->json([
            'message' => 'Trips assigned successfully'
        ]);
    }
}
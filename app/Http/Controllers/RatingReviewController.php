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
        return RatingReviewResource::collection(RatingReview::filteredRatingReviewList());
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
} 
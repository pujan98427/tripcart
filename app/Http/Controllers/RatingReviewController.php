<?php

namespace App\Http\Controllers;

use App\Models\RatingReview;
use App\Models\Trip;
use Illuminate\Http\Request;
use App\Http\Resources\RatingReviewResource;

class RatingReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = RatingReview::query()
            ->where('agency_id', userAgency('id'));

        // Filter by rating
        if ($request->has('rating')) {
            $query->where('rating', $request->rating);
        }

        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Search in title, username, or description
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort by date or rating
        $sortBy = $request->input('sort_by', 'review_time');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $reviews = $query->paginate($request->input('per_page', 10));

        return RatingReviewResource::collection($reviews);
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
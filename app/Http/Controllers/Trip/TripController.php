<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Resources\Trip\TripResource;
use App\Models\Trip;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;

class TripController extends Controller
{
    public function index(): JsonResponse
    {
        $trips = Trip::query()
            ->select(['name', 'slug', 'duration_type', 'duration_value', 'starting_date_time', 'age_range', 'has_cut_off', 'cut_off_date_time', 'description'])
            ->whereUserId(auth()->id())
            ->whereIsActive(true)
            ->latest()
            ->get();

        return ApiResponse::success([
            'trips' => TripResource::collection($trips)
        ], 'Trips fetched successfully');
    }
}

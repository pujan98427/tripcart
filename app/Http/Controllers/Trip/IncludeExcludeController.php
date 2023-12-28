<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\IncludeExcludeRequest;
use App\Models\Trip;
use App\Models\TripIncludeExclude;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class IncludeExcludeController extends Controller
{
    public function index(): JsonResponse
    {
        return ApiResponse::success([
            'includes_excludes' => TripIncludeExclude::query()
                ->select(['includes', 'excludes'])
                ->whereTripId(request('trip_id'))
                ->latest()
                ->get()
        ], 'Include-Exclude fetched successfully');
    }

    public function store(string $tripSlug, IncludeExcludeRequest $request): JsonResponse
    {
        $tripId = Trip::whereSlug($tripSlug)->first()->id;

        if (!$tripId) {
            ApiResponse::error([], 'Trip not found');
        }

        $validatedData = $request->validated();
        $validatedData['trip_id'] = $tripId;
        TripIncludeExclude::updateOrCreate(['trip_id' => $tripId], $validatedData);

        return ApiResponse::created('Include-Exclude created successfully');
    }

    public function update(IncludeExcludeRequest $request, TripIncludeExclude $includeExclude): JsonResponse
    {
        $includeExclude->update($request->validated());

        return ApiResponse::created('Include-Exclude updated successfully', Response::HTTP_OK);
    }

    public function getTripIncludeExclude(string $tripSlug): JsonResponse
    {
        $trip = Trip::whereSlug($tripSlug)->first();

        if (!$trip) {
            return ApiResponse::error([], 'Trip not found');
        }

        return ApiResponse::success([
            'includes_excludes' => $trip->include_excludes()->first()
        ]);
    }

    public function destroy(TripIncludeExclude $includeExclude): JsonResponse
    {
        $includeExclude->delete();

        return ApiResponse::noContent();
    }
}

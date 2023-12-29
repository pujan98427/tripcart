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
        $trip = Trip::whereSlug($tripSlug)->where('user_id', auth()->id())->first();

        if (!$trip) {
            ApiResponse::error([], 'Trip not found');
        }

        TripIncludeExclude::updateOrCreate(['trip_id' => $trip->id], [
            'trip_id' => $trip->id,
            'includes_title' => $request->includes_title,
            'includes_list' => json_encode($request->includes_list),
            'excludes_title' => $request->excludes_title,
            'excludes_list' => json_encode($request->excludes_list)
        ]);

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

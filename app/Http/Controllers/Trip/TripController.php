<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\TripRequest;
use App\Http\Resources\Trip\TripResource;
use App\Models\Trip;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TripController extends Controller
{
    public function index(): JsonResponse
    {
        $trips = Trip::query()
            ->select(['name', 'slug', 'duration_type', 'duration_value', 'starting_date_time', 'age_range', 'has_cut_off', 'cut_off_date_time'])
            ->whereUserId(auth()->id())
            ->whereIsActive(true)
            ->latest()
            ->get();

        return ApiResponse::success([
            'trips' => TripResource::collection($trips)
        ], 'Trips fetched successfully');
    }

    public function store(TripRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData['slug'] = Str::slugify(Trip::class, $validatedData['name']);

        auth()->user()?->trips()->create($validatedData);

        return ApiResponse::created('Trip created successfully');
    }

    public function update(TripRequest $request, Trip $trip): JsonResponse
    {
        $validatedData = $request->validated();
        if ($trip->name !== $validatedData['name']) {
            $validatedData['slug'] = Str::slugify(Trip::class, $validatedData['name']);
        }

        $trip->update($validatedData);

        return ApiResponse::created('Trip updated successfully', Response::HTTP_OK);
    }

    public function destroy(Trip $trip): JsonResponse
    {
        $trip->delete();

        return ApiResponse::noContent();
    }

    public function restore(Trip $trip): JsonResponse
    {
        $trip->restore();

        return ApiResponse::created('Trip restored successfully', Response::HTTP_OK);
    }

    public function forceDelete(Trip $trip): JsonResponse
    {
        $trip->forceDelete();

        return ApiResponse::noContent();
    }
}

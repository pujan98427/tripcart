<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\ItineraryRequest;
use App\Models\Trip;
use App\Models\TripItinerary;
use App\Models\TripMeal;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ItineraryController extends Controller
{
    public function index(): JsonResponse
    {
        return ApiResponse::success([
            'itineraries' => TripItinerary::query()
                ->select(['id', 'title', 'slug', 'day', 'meals', 'duration', 'accommodation', 'description'])
                ->whereTripId(request('trip_id'))
                ->latest()
                ->get()
        ], 'Itinerary fetched successfully');
    }

    public function store(string $tripSlug, ItineraryRequest $request): JsonResponse
    {
        $trip = Trip::whereSlug($tripSlug)->first();

        if (!$trip) {
            ApiResponse::error([], 'Trip not found');
        }

        if ($trip->itineraries()->count() > 0) {
            $trip->itineraries()->delete();
        }

        $validatedData = $request->validated()['itineraries'];

        $trip->update(['itinerary_title' => $request->validated('itinerary_title')]);

        foreach ($validatedData as $data) {
            $data['trip_id'] = $trip->id;
            $data['slug'] = Str::slugify(TripItinerary::class, $data['title']);
            $tripItinerary = TripItinerary::create($data);
            $tripItinerary->meals()->attach($data['meals']);
        }

        return ApiResponse::created('Itinerary created successfully');
    }

    public function update(ItineraryRequest $request, TripItinerary $itinerary): JsonResponse
    {
        $validated = $request->validated();

        if ($itinerary->title !== $validated['title']) {
            $validated['slug'] = Str::slugify(TripItinerary::class, $validated['title']);
        }

        $itinerary->update($validated);

        return ApiResponse::created('Itinerary updated successfully', Response::HTTP_OK);
    }

    public function destroy(TripItinerary $itinerary): JsonResponse
    {
        $itinerary->delete();

        return ApiResponse::noContent();
    }

    public function getMealList(): JsonResponse
    {
        return ApiResponse::success([
            'meals' => TripMeal::query()->select(['id', 'name'])->get()
        ]);
    }
}


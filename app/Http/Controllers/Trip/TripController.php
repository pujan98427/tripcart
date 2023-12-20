<?php

namespace App\Http\Controllers\Trip;

use App\Enums\DurationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\TripRequest;
use App\Http\Resources\Trip\TripResource;
use App\Models\Trip;
use App\Models\TripDestination;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        $activityIds = explode(',', $request->activities);
        $destinations = explode(',', $request->destinations);

        $validatedData = $request->validated();
        $validatedData['slug'] = Str::slugify(Trip::class, $validatedData['slug']);

        $trip = auth()->user()?->trips()->create($validatedData);
        $trip->activities()->attach($activityIds);

        foreach ($destinations as $destiny){
        $destination = TripDestination::select('id')->where('name', $destiny)->first();
            DB::table('trip_destination_trip')->insert([
                'trip_destination_id' => $destination->id,
                'trip_id' => $trip->id,
            ]);
        }
        return ApiResponse::created('Trip created successfully');
    }

    public function update(TripRequest $request, Trip $trip): JsonResponse
    {
        $activityIds = explode(',', $request->activities);
        $validatedData = $request->validated();

        $trip->update($validatedData);
        $trip->activities()->sync($activityIds);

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

    public function getDurations(): JsonResponse
    {
        return ApiResponse::success([
            'durations' => collect(DurationType::cases())->map(function ($duration) {
                return [
                    'title' => $duration->name,
                    'slug' => $duration->value,
                ];
            })
        ]);
    }

    public function getActivities(): JsonResponse
    {
        return ApiResponse::success([
            'activities' => auth()->user()?->activities()->select(['id', 'name as label'])->get()
        ]);
    }
}

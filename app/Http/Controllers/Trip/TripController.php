<?php

namespace App\Http\Controllers\Trip;

use App\Enums\DurationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\TripRequest;
use App\Http\Resources\Trip\TripResource;
use App\Models\Trip;
use App\Models\TripActivity;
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
        $activities = json_decode($request->activities, true, 512, JSON_THROW_ON_ERROR);

        $activityIds = [];

        foreach ($activities as $activity) {
            if (isset($activity['id'])) {
                $activityIds[] = $activity['id'];
            } else {
                $newActivity = TripActivity::firstOrCreate(
                    ['name' => $activity['label'], 'user_id' => auth()->id()],
                    ['slug' => Str::slugify(TripActivity::class, $activity['label'])]
                );
                $activityIds[] = $newActivity->id;
            }
        }

        $destinations = explode(',', $request->destinations);

        try {
            $validatedData = $request->validated();
            $validatedData['slug'] = Str::slugify(Trip::class, $validatedData['slug']);
            $trip = auth()->user()?->trips()->create($validatedData);
            $trip->activities()->attach($activityIds);
          //  $trip->destinations()->attach($destinations);
            return ApiResponse::created('Trip created successfully');

        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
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

<?php

namespace App\Http\Controllers\Trip;

use App\Enums\DurationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\TripRequest;
use App\Http\Resources\Trip\TripResource;
use App\Http\Resources\Trip\TripSingleResource;
use App\Models\DifficultyLevel;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Response\ApiResponse;
use App\Traits\MediaLibraryHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TripController extends Controller
{
    use MediaLibraryHelper;

    public function index(): JsonResponse
    {
        $trips = Trip::query()
            ->select(['name', 'slug', 'duration_type', 'duration_value_day', 'starting_date_time', 'age_range'])
            ->whereUserId(auth()->id())
            ->whereIsActive(true)
            ->whereInitialFactory(false)
            ->latest()
            ->get();

        return ApiResponse::success([
            'trips' => TripResource::collection($trips)
        ], 'Trips fetched successfully');
    }

    public function default(): JsonResponse
    {
        $trip = Trip::create([
            'name' => 'Add trip title',
            'slug' => Str::random(12),
            'duration_type' => DurationType::DAY->value,
            'initial_factory' => 1,
            'is_active' => 0,
            'user_id' => auth()->id()
        ]);

        return response()->json([
            'trip' => [
                'name' => $trip->name,
                'slug' => $trip->slug
            ]
        ], 200);
    }

    public function store(TripRequest $request): JsonResponse
    {
        $validatedData = $request->validated();

        try {
            auth()->user()?->trips()->create($validatedData);

            return ApiResponse::created('Trip created successfully');
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(TripRequest $request, Trip $trip): JsonResponse
    {
        $validatedData = $request->validated();

        try {
            if ($request->has('activities')) {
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
                $trip->activities()->sync($activityIds);
            }

            if ($request->has('images')) {
                $images = json_decode($request->input('images'), true, 512, JSON_THROW_ON_ERROR);
                foreach ($images as $imageObject) {
                    if (isset($imageObject['url'])) {
                        $base64Image = str_replace(['data:image/png;base64,', 'data:image/jpeg;base64,', 'data:image/jpg;base64,', 'data:image/webp;base64,'], '', $imageObject['url']);
                        $trip->addMediaFromBase64($base64Image)
                            ->usingFileName('trip-image-' . $trip->id . '-' . random_int(1, 99999) . '.png')
                            ->toMediaCollection($this->getMediaCollectionName());
                    }
                }
            }
            if ($request->has('difficulty_level')) {
                if ($difficulty = DifficultyLevel::whereSlug($request->difficulty_level)->whereUserId(auth()->user()->id)->first()) {
                    $validatedData['difficulty_level_id'] = $difficulty->id;
                }
            }
            $trip->update($validatedData);
            return ApiResponse::created('Trip updated successfully', Response::HTTP_OK);
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(Trip $trip): JsonResponse
    {
        $trip->load(['activities', 'destinations']);
        return ApiResponse::success([
            'trip' => new TripSingleResource($trip)
        ]);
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

<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\ActivityRequest;
use App\Models\TripActivity;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ActivityController extends Controller
{
    public function index(): JsonResponse
    {
        return ApiResponse::success([
            'activities' => TripActivity::query()
                ->select(['id', 'name', 'slug'])
                ->whereUserId(auth()->id())
                ->whereIsActive(true)
                ->latest()
                ->get()
        ], 'Activity fetched successfully');
    }

    public function store(ActivityRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData['slug'] = Str::slugify(TripActivity::class, $validatedData['name']);

        auth()->user()?->activities()->create($validatedData);

        return ApiResponse::created('Activity created successfully');
    }

    public function show(TripActivity $activity): JsonResponse
    {
        return ApiResponse::success([
            'activity' => $activity,
        ]);
    }

    public function update(ActivityRequest $request, TripActivity $activity): JsonResponse
    {
        $validatedData = $request->validated();

        if ($activity->name !== $validatedData['name']) {
            $validatedData['slug'] = Str::slugify(TripActivity::class, $validatedData['name']);
        }
        $activity->update($validatedData);

        return ApiResponse::created('Activity updated successfully', Response::HTTP_OK);
    }

    public function destroy(TripActivity $activity): JsonResponse
    {
        $activity->delete();

        return ApiResponse::noContent();
    }
}

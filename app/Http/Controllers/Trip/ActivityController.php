<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\ActivityRequest;
use App\Http\Resources\Trip\ActivityResource;
use App\Models\TripActivity;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $activities = ActivityResource::collection(TripActivity::query()
            ->select(['id', 'name', 'slug', 'is_active', 'description'])
            ->whereUserId(auth()->id())
            ->latest()
            ->paginate($request->perPage));
        return $activities;
    }

    public function store(ActivityRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData['slug'] = Str::slugify(TripActivity::class,$validatedData['name']);

        if($request->hasFile('slug')){
            $userActivitySlugs = TripActivity::where('user_id', auth()->id())->pluck('slug')->toArray();
            if (in_array($request->slug, $userActivitySlugs)) {
                return response()->json(['errors' => ['slug' => ['Same slug cannot be used in multiple activities']]], 422);
            }
        }

        if($request->has('is_active')){
            $validatedData['is_active'] = $request->is_active ? 1 : 0;
        }

        auth()->user()?->activities()->create($validatedData);

        return ApiResponse::created('Activity created successfully');
    }

    public function show(string $slug): JsonResponse
    {
        $activity = TripActivity::whereSlug($slug)->whereUserId(auth()->user()->id)->first()->load('media');
        $activity = new ActivityResource($activity);
        return ApiResponse::success([
            'activity' => $activity,
        ]);
    }

    public function update(ActivityRequest $request, string $slug): JsonResponse
    {
        $activity = TripActivity::whereSlug($slug)->whereUserId(auth()->user()->id)->first();
        $validatedData = $request->validated();
        $userActivitySlugs = TripActivity::where('user_id', auth()->id())->whereNot('id', $activity->id)->pluck('slug')->toArray();
        if (in_array($request->slug, $userActivitySlugs)) {
            return response()->json(['errors' => ['slug' => ['Same slug cannot be used in multiple activities']]], 422);
        }

        $validatedData['is_active'] = $request->is_active ? 1 : 0;

        $activity->update($validatedData);

        return ApiResponse::created('Activity updated successfully', Response::HTTP_OK);
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($activity = TripActivity::whereSlug($slug)->whereUserId(auth()->user()->id)->first()) {
            $activity->delete();
        }
        return ApiResponse::noContent();
    }
}

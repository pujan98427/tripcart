<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\ActivityRequest;
use App\Http\Resources\Trip\ActivityResource;
use App\Models\AgencyNavigation;
use App\Models\AgencyNavigationMenu;
use App\Models\Galleryable;
use App\Models\TripActivity;
use App\Repositories\ActivityRepository;
use App\Response\ApiResponse;
use App\Services\Feature\BulkImportRedirectionService;
use App\Services\GalleryService;
use App\Services\Redis\Agency\RedisService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ActivityController extends Controller
{
    public function __construct(
        private readonly ActivityRepository $activityRepository,
        private readonly RedisService $redisService,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return ActivityResource::collection(TripActivity::filteredActivityList());
    }

    public function store(ActivityRequest $request): JsonResponse
    {
        $agency = userAgency();
        $validatedData = $request->validated();
        $validatedData['user_id'] = auth()->id();
        if (!$request->filled('slug')) {
            $validatedData['slug'] = Str::slugify(TripActivity::class, $validatedData['name']);
        }

        if ($request->has('slug')) {
            $userActivitySlugs = TripActivity::where('agency_id', $agency->id)->pluck('slug')->toArray();
            if (in_array($request->slug, $userActivitySlugs, true)) {
                return response()->json(['errors' => ['slug' => ['Same slug cannot be used in multiple activities']]], 422);
            } else {
                $validatedData['slug'] = $request->slug;
            }
        }

        if ($request->has('is_active')) {
            $validatedData['is_active'] = $request->is_active ? 1 : 0;
        }

        $activity = $agency?->activities()->create($validatedData);

        if ($request->filled('gallery_id')) {
            GalleryService::storeGalleryAssociations($request->gallery_id, $activity->id, TripActivity::class);
        }
        $this->redisService->flushAll('homepage-activities-list');
        $this->redisService->flushAll('activities_listing');
        return ApiResponse::success([
            'id' => $activity->id,
            'label' => $activity->name,
            'slug' => $activity->slug,
        ], 'Created successfully');
    }

    public function show(string $slug): JsonResponse
    {
        $activity = TripActivity::query()
            ->with('galleries')
            ->whereSlug($slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$activity) {
            return ApiResponse::error([], 'Activity not found', Response::HTTP_NOT_FOUND);
        }

        return ApiResponse::success([
            'activity' => new ActivityResource($activity),
        ]);
    }

    public function update(ActivityRequest $request, string $slug): JsonResponse
    {
        $agency = userAgency();
        $activity = TripActivity::whereSlug($slug)->where('agency_id', $agency->id)->first();
        $validatedData = $request->validated();
        $validatedData['agency_id'] = $agency->id;
        $userActivitySlugs = TripActivity::where('agency_id', $agency->id)->whereNot('id', $activity->id)->pluck('slug')->toArray();

        if (in_array($request->slug, $userActivitySlugs, true)) {
            return response()->json(['errors' => ['slug' => ['Same slug cannot be used in multiple activities']]], 422);
        }

        // Create redirection if the slug is changed
        if ($activity && $activity->slug != $validatedData['slug']) {
            $seo = userAgency()->seo;

            BulkImportRedirectionService::addNewRediretcion($activity->slug, $validatedData['slug'], $seo->activity);
            //check in menu table if the menu is using the old slug and update it
            $menuIds = AgencyNavigation::whereAgencyId(userAgency('id'))->pluck('id');
            $navigationMenu = AgencyNavigationMenu::whereIn('agency_navigation_id', $menuIds)->where('initial_slug','like' ,"%$activity->slug%")->get();
            foreach ($navigationMenu as $menu) {
                $menu->initial_slug = "/activities".'/'.$validatedData['slug'];
                $menu->save();
            }
        }

        $validatedData['is_active'] = $request->is_active ? 1 : 0;
        $activity->update($validatedData);

        if ($request->filled('gallery_id') && ($request->gallery_id != $activity->galleries->first()?->id)) {
            GalleryService::removeAllGalleryAssociations($activity->id, TripActivity::class);
            GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $request->gallery_id, 'galleryable_id' => $activity->id, 'galleryable_type' => TripActivity::class]);
        }
        $this->redisService->flushAll('homepage-activities-list');
        $this->redisService->flushAll('activities_listing');
        $this->redisService->flushAll('trip-activity');
        return ApiResponse::created('Activity updated successfully', Response::HTTP_OK);
    }

    public function destroy(string $slug): JsonResponse
    {
        $agency = userAgency();
        if ($activity = TripActivity::whereSlug($slug)->where('agency_id', $agency->id)->first()) {
            Galleryable::where([
                ['galleryable_id', $activity->id],
                ['galleryable_type', TripActivity::class],
            ])->delete();
            $this->redisService->flushAll('homepage-activities-list');

            $activity->delete();
        }
        return ApiResponse::noContent(200);
    }

    public function deleteActivityImage(Request $request): void
    {
        $agency = userAgency();
        if ($galleryableId = TripActivity::whereSlug($request->slug)->where('agency_id', $agency->id)->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, TripActivity::class);
        }
        ApiResponse::noContent(200);
    }

    public function deleteSelectedActivities(Request $request): void
    {
        $agency = userAgency();
        TripActivity::where('agency_id', $agency->id)->whereIn('slug', $request->activity_slugs)->delete();
        $this->redisService->flushAll('homepage-activities-list');
        ApiResponse::noContent(200);
    }

    public function getActivitiesForPageBuilder(Request $request)
    {
        $count = $request->count ? ($request->count) : 6;
        $layout_settings = $request->layout_settings ? ($request->layout_settings) : null;
        if ($layout_settings && $layout_settings[3]['activities_id']) {
            $activity_ids = Arr::pluck($layout_settings[3]['activities_id'], 'id');
            $activities = $this->activityRepository->getActivities(auth()->user()->id, $activity_ids);
        } else {
            $activities = $this->activityRepository->getActivities(auth()->user()->id);
        }
        return ActivityResource::collection($activities);
    }
}

<?php

namespace App\Http\Controllers\Trip;

use App\CacheService\TripDestinationCacheService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\DestinationRequest;
use App\Http\Resources\Trip\DestinationResource;
use App\Models\AgencyNavigation;
use App\Models\AgencyNavigationMenu;
use App\Models\Galleryable;
use App\Models\TripDestination;
use App\Repositories\DestinationRepository;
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

class DestinationController extends Controller
{
    public function __construct(
        private readonly DestinationRepository $destinationRepository,
        private readonly RedisService $redisService,
    )
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        return DestinationResource::collection(TripDestination::getFilteredDestinationList());
    }

    public function store(DestinationRequest $request): JsonResponse
    {
        $validatedData            = $request->validated();
        $validatedData['user_id'] = auth()->id();

        $destination = userAgency()?->destinations()->create($validatedData);

        if ($request->filled('gallery_id')) {
            GalleryService::storeGalleryAssociations($request->gallery_id, $destination->id, TripDestination::class);
            app(TripDestinationCacheService::class)->updateCache($destination);
        }
        $this->redisService->flushAll('homepage-destination-list');
        return ApiResponse::success([
            'label'        => $destination->name,
            'parent_label' => $destination->parent_id ? TripDestination::find($destination->parent_id)->name : null,
        ], 'Created successfully');
    }

    public function show(string $slug): JsonResponse
    {
        $destination = TripDestination::query()
            ->with('galleries')
            ->whereSlug($slug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$destination) {
            return ApiResponse::error([], 'Destination not found', Response::HTTP_NOT_FOUND);
        }

        return ApiResponse::success([
            'destination' => new DestinationResource($destination)
        ]);
    }

    public function update(DestinationRequest $request, string $slug): JsonResponse
    {
        $agency                     = userAgency();
        $validatedData              = $request->validated();
        $validatedData['agency_id'] = $agency->id;
        $destination                = TripDestination::whereSlug($slug)->where('agency_id', $agency->id)->first();

        // Create redirection if the slug is changed
        if ($destination && $destination->slug != $validatedData['slug']) {
            $seo = userAgency()->seo;

            BulkImportRedirectionService::addNewRediretcion($destination->slug, $validatedData['slug'], $seo->destination);
            //check in menu table if the menu is using the old slug and update it
            $menuIds = AgencyNavigation::whereAgencyId(userAgency('id'))->pluck('id');
            $navigationMenu = AgencyNavigationMenu::whereIn('agency_navigation_id', $menuIds)->where('initial_slug','like' ,"%$destination->slug%")->get();
            foreach ($navigationMenu as $menu) {
                $menu->initial_slug = "/destination".'/'.$validatedData['slug'];
                $menu->save();
            }
        }

        if ($request->filled('gallery_id') && ($request->gallery_id != $destination->galleries->first()?->id)) {
            GalleryService::removeAllGalleryAssociations($destination->id, TripDestination::class);
            GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $request->gallery_id, 'galleryable_id' => $destination->id, 'galleryable_type' => TripDestination::class]);
        }
        $destination->update($validatedData);
        if (!$destination->wasChanged()){
            app(TripDestinationCacheService::class)->updateCache($destination);
        }
        return ApiResponse::created('Updated successfully', Response::HTTP_OK);
    }

    public function destroy(string $slug): JsonResponse
    {
        $agency = userAgency();
        if ($destination = TripDestination::whereSlug($slug)->where('agency_id', $agency->id)->first()) {
            Galleryable::where([
                ['galleryable_id', $destination->id],
                ['galleryable_type', TripDestination::class],
            ])->delete();
            $this->redisService->flushAll('homepage-destination-list');
            $destination->delete();
        }

        return ApiResponse::noContent();
    }

    public function getParentDestinations(): JsonResponse
    {
        return ApiResponse::success([
            'destinations' => TripDestination::query()
                ->select(['id', 'name as label', 'slug'])
                ->where('agency_id', userAgency('id'))
                ->whereIsActive(true)
                ->whereNull('parent_id')
                ->latest()
                ->get()
        ], 'Fetched successfully');
    }

    public function getParentWithChildDestination()
    {
        return TripDestination::query()
            ->select(['id', 'name', 'slug'])
            ->with('childDestinations:id,name,slug,parent_id')
            ->where('agency_id', userAgency('id'))
            ->whereIsActive(true)
            ->whereNull('parent_id')
            ->latest()
            ->get();
    }

    public function deleteDestinationImage(Request $request): void
    {
        $agency = userAgency();
        if ($galleryableId = TripDestination::whereSlug($request->slug)->where('agency_id', $agency->id)->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, TripDestination::class);
        }
        $this->redisService->flushAll('homepage-destination-list');
        ApiResponse::noContent();
    }

    public function deleteSelectedDestinations(Request $request): void
    {
        $agency = userAgency();

        TripDestination::where('agency_id', $agency->id)->whereIn('slug', $request->destination_slugs)->delete();
        ApiResponse::noContent();
    }

    public function allDestinations()
    {
        return ApiResponse::success([
            'destinations' => userAgency()?->destinations()->select(['id', 'name as label'])->where('is_active', 1)->get()
        ]);
    }

    public function getDestinationsForPageBuilder(Request $request)
    {
        $count = $request->count?($request->count):3;
        $layout_settings = $request->layout_settings?($request->layout_settings):null;
        if ($layout_settings && $layout_settings[3]['destinations_id'])
        {
            $destination_ids = Arr::pluck($layout_settings[3]['destinations_id'], 'id');
            $destinations = $this->destinationRepository->getDestinations(auth()->user()->id,$destination_ids);
        }else{
            $destinations = $this->destinationRepository->getDestinations(auth()->user()->id);
        }
        return DestinationResource::collection($destinations);
    }
}

<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\DestinationRequest;
use App\Http\Resources\Trip\DestinationResource;
use App\Models\Galleryable;
use App\Models\TripDestination;
use App\Repositories\DestinationRepository;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class DestinationController extends Controller
{
    public function __construct(
        private readonly DestinationRepository $destinationRepository,
    ) {
    }
    public function index(Request $request): AnonymousResourceCollection
    {
        return DestinationResource::collection(TripDestination::getFilteredDestinationList());
    }

    public function store(DestinationRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData['agency_id'] = userAgency('id');
        if (!$request->filled('slug')) {
            $validatedData['slug'] = Str::slugify(TripDestination::class, $validatedData['name']);            
        }
//        $validatedData['slug'] = Str::slugify(TripDestination::class, $validatedData['name']);

        if ($request->has('slug')) {
            $userDestinationSlugs = TripDestination::where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->pluck('slug')->toArray();
            if (in_array($request->slug, $userDestinationSlugs, true)) {
                return response()->json(['errors' => ['slug' => ['Same slug cannot be used in multiple destinations']]], 422);
            } else{
                $validatedData['slug'] = $request->slug;
            }
        }
        if ($request->filled('parent_id')) {
            $parentDestination = TripDestination::where('name', $request->parent_id)->where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->first()->id;

            $validatedData['parent_id'] = $parentDestination;
        }

        $destination = auth()->user()?->destinations()->create($validatedData);

        if ($request->filled('gallery_id')) {
            GalleryService::storeGalleryAssociations($request->gallery_id, $destination->id, TripDestination::class);
        }
        Cache::forget("destinations_list_" . slug(userAgency('title')));
        return ApiResponse::success([
            'label' => $destination->name,
        ],'Created successfully');
    }

    public function show(string $slug): JsonResponse
    {
        $destination = TripDestination::query()
            ->with('galleries')
            ->whereSlug($slug)
            ->where('user_id', auth()->id())
            ->where('agency_id', auth()->user()->agency_id)
            ->first();

        return ApiResponse::success([
            'destination' => new DestinationResource($destination)
        ]);
    }

    public function update(DestinationRequest $request, string $slug): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData['agency_id'] = userAgency('id');
        $destination = TripDestination::whereSlug($slug)->whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->first();

        $userDestinationSlugs = TripDestination::where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->whereNot('id', $destination->id)->pluck('slug')->toArray();
        if (in_array($request->slug, $userDestinationSlugs, true)) {
            return response()->json(['errors' => ['slug' => ['Same slug cannot be used in multiple destinations']]], 422);
        }

        $validatedData['parent_id'] = null;

        if ($request->filled('parent_id')) {
            $parentDestination = TripDestination::where('name', $request->parent_id)->where('user_id', auth()->id())->where('agency_id', auth()->user()->agency_id)->first();
            $validatedData['parent_id'] = $parentDestination->id;
        }

        if ($request->has('previous_image_id')) {
            GalleryService::removeGalleryAssociations($request->previous_image_id, $destination->id, TripDestination::class);
        }

        if ($request->filled('gallery_id')) {
            GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $request->gallery_id, 'galleryable_id' => $destination->id, 'galleryable_type' => TripDestination::class]);
        }

        $destination->update($validatedData);
        Cache::forget("destinations_list_" . slug(userAgency('title')));
        Cache::forget($destination->slug);

        return ApiResponse::created('Updated successfully', Response::HTTP_OK);
    }

    public function destroy(string $slug): JsonResponse
    {
        if ($destination = TripDestination::whereSlug($slug)->whereUserId(auth()->id())->first()) {
            Galleryable::where([
                ['galleryable_id', $destination->id],
                ['galleryable_type', TripDestination::class],
            ])->delete();
            $destination->delete();
            Cache::forget("destinations_list_" . slug(userAgency('title')));
            Cache::forget($destination->slug);
        }

        return ApiResponse::noContent();
    }

    public function getParentDestinations(): JsonResponse
    {
        return ApiResponse::success([
            'destinations' => TripDestination::query()
                ->select(['id', 'name as label', 'slug'])
                ->whereUserId(auth()->id())
                ->where('agency_id', auth()->user()->agency_id)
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
            ->whereUserId(auth()->id())
            ->where('agency_id', auth()->user()->agency_id)
            ->whereIsActive(true)
            ->whereNull('parent_id')
            ->latest()
            ->get();
    }

    public function deleteDestinationImage(Request $request): void
    {
        if ($galleryableId = TripDestination::whereSlug($request->slug)->whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, TripDestination::class);
        }
        Cache::forget("destinations_list_" . slug(userAgency('title')));
        ApiResponse::noContent();
    }

    public function deleteSelectedDestinations(Request $request): void
    {
        TripDestination::whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->whereIn('slug', $request->destination_slugs)->delete();
        Cache::forget("destinations_list_" . slug(userAgency('title')));
        foreach ($request->destination_slugs as $destination_slug) {
            Cache::forget($destination_slug);
        }
        ApiResponse::noContent();
    }

    public function allDestinations()
    {
        return ApiResponse::success([
            'destinations' => auth()->user()?->destinations()->select(['id', 'name as label'])->where('is_active', 1)->get()
        ]);
    }

    public function getDestinationsForPageBuilder(Request $request)
    {
        $count = $request->count?($request->count):3;
        $layout_settings = $request->layout_settings?($request->layout_settings):null;
        if ($layout_settings && $layout_settings[3]['destinations_id'])
        {
            $destination_ids = Arr::pluck($layout_settings[3]['destinations_id'], 'id');
            $destinations = $this->destinationRepository->getDestinations(auth()->user()->id,$count,$destination_ids);
        }else{
            $destinations = $this->destinationRepository->getDestinations(auth()->user()->id,$count);
        }
        return DestinationResource::collection($destinations);
    }
}

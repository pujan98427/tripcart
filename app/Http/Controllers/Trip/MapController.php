<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\MapRequest;
use App\Http\Resources\Trip\TripMapSingleResource;
use App\Models\Trip;
use App\Models\TripMap;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function update(string $tripSlug, MapRequest $request): JsonResponse
    {
        $trip = Trip::whereSlug($tripSlug)->whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->first();
        if (!$trip) {
            ApiResponse::error([], 'Trip not found');
        }

        $map = $trip->map()->updateOrCreate(['trip_id' => $trip->id], $request->validated());

        if ($request->filled('gallery_id')) {

            if ($request->has('previous_image_id')) {
                GalleryService::removeGalleryAssociations($request->previous_image_id, $map->id, TripMap::class);
            }

            GalleryService::updateOrCreateGalleryAssociations([
                'gallery_id' => $request->gallery_id,
                'galleryable_id' => $map->id,
                'galleryable_type' => TripMap::class
            ]);
        }
        $trip->update(['is_published'=>booleanValToNum($request->is_published)]);
        return ApiResponse::created('Created successfully');
    }

    public function getTripMap(string $tripSlug): JsonResponse
    {
        $trip = Trip::with(['map'])->whereUserId(auth()->id())->where('agency_id', auth()->user()->agency_id)->whereSlug($tripSlug)->first();

        return ApiResponse::success([
            'map' => new TripMapSingleResource($trip->map)
        ], 'Fetched successfully');
    }

    public function deleteMapImage(Request $request): void
    {
        if ($galleryableId = TripMap::query()->whereId($request->map_id)->first()->id) {
            GalleryService::removeGalleryAssociations($request->image_id, $galleryableId, TripMap::class);
        }

        ApiResponse::noContent();
    }
}

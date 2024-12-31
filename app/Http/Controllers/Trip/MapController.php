<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\MapRequest;
use App\Http\Resources\Trip\TripMapSingleResource;
use App\Jobs\RedisCacheHandler;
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
        $trip = Trip::whereSlug($tripSlug)->where('agency_id', userAgency('id'))->first();
        if (!$trip) {
            ApiResponse::error([], 'Trip not found');
        }

        $map = $trip->map()->updateOrCreate(['trip_id' => $trip->id], $request->validated());

        if ($request->has('gallery_id')) {
            GalleryService::removeAllGalleryAssociations($map->id, TripMap::class);
            if ($request->gallery_id !== null) {
                GalleryService::updateOrCreateGalleryAssociations([
                    'gallery_id' => $request->gallery_id,
                    'galleryable_id' => $map->id,
                    'galleryable_type' => TripMap::class
                ]);
            }
        }
        $trip->update(['is_published' => booleanValToNum($request->is_published)]);

        (new RedisCacheHandler(Trip::class, $trip->id))->handle();

        return ApiResponse::created('Created successfully');
    }

    public function getTripMap(string $tripSlug): JsonResponse
    {
        $trip = Trip::with(['map'])->where('agency_id', userAgency('id'))->whereSlug($tripSlug)->first();

        return ApiResponse::success([
            'map' => $trip->map ? new TripMapSingleResource($trip->map) : null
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

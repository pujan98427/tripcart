<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\MapRequest;
use App\Http\Resources\Trip\TripMapSingleResource;
use App\Models\Trip;
use App\Response\ApiResponse;
use App\Traits\MediaLibraryHelper;
use Illuminate\Http\JsonResponse;

class MapController extends Controller
{
    use MediaLibraryHelper;

    public function update(string $tripSlug, MapRequest $request): JsonResponse
    {
        $trip = Trip::whereSlug($tripSlug)->first();
        if (!$trip) {
            ApiResponse::error([], 'Trip not found');
        }

        $map = $trip->map()->updateOrCreate(['trip_id' => $trip->id], $request->validated());

        if ($request->has('image') && $request->image !== "undefined" && $this->isBase64($request->image)) {
            $oldMedia = $map->getMedia($this->getMediaCollectionName())->first();
            if ($oldMedia) {
                $oldMedia->delete();
            }

            $map->addMediaFromBase64($request->image)
                ->usingFileName('map-image-'.$map->id.'-'.random_int(1, 99999).'.png')
                ->toMediaCollection($this->getMediaCollectionName());
        }

        return ApiResponse::created('Map created successfully');
    }

    public function getTripMap(string $tripSlug): JsonResponse
    {
        $trip = Trip::with(['map', 'map.media'])->whereSlug($tripSlug)->first();

        return ApiResponse::success([
            'map' => new TripMapSingleResource($trip->map)
        ], 'Map fetched successfully');
    }

    public function isBase64($data): bool
    {
        if (str_starts_with($data, 'data:')) {
            return true;
        }
        return false;
    }
}

<?php

namespace App\Http\Resources\Trip;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DestinationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     * @throws \JsonException
     */
    public function toArray(Request $request): array
    {
        $firstGallery = $this->galleries->first();
        $this->childDestinations->loadCount('trips');

        return [
            'id'          => $this->id,
            'parent_id'   => $this->parentDestination ? $this->parentDestination->name : null,
            'parent_slug'   => $this->parentDestination ? $this->parentDestination->slug : null,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'image'       => $firstGallery ? GalleryService::getFullImagePath($firstGallery->image) : null,
            'image_id'    => $firstGallery ? $firstGallery->id : null,
            'is_active'   => (bool)$this->is_active,
            'trips_count' => ($this->parentTripsCount + $this->childDestinations->sum('trips_count')),
            'description' => $this->description ? $this->description : null,
            'created_at'  => $this->created_at,
            'children'       => DestinationResource::collection($this->childDestinations),
        ];
    }
}

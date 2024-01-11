<?php

namespace App\Http\Resources\Trip;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripMapSingleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $firstGallery = $this->galleries()->first();
        return [
            'id' => $this->id,
            'title' => $this->title ?? null,
            'iframe' => $this->iframe ?? null,
            'map_type' => $this->map_type ?? 'iframe',
            'image' => $firstGallery ? GalleryService::getFullImagePath($firstGallery->image) : null,
            'image_id' => $firstGallery ? $firstGallery->id : null,
        ];
    }
}

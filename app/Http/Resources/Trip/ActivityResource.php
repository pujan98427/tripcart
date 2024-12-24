<?php

namespace App\Http\Resources\Trip;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityResource extends JsonResource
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
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => json_decode($this->description, true),
            'is_active'   => (bool)$this->is_active,
            'trips_count' => $this->trips_count,
            'image'       => $firstGallery ? GalleryService::getFullStorageImagePath($firstGallery->full_path) : null,
            'thumbnail'   => $firstGallery ? ($firstGallery->thumbnail !== null? asset($firstGallery->thumbnail): GalleryService::getFullStorageImagePath($firstGallery->full_path)) : null,
            'image_id'    => $firstGallery ? $firstGallery->id : null,
        ];
    }
}

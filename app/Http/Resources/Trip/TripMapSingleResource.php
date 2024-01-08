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
            'title' => $this->title,
            'iframe' => $this->iframe,
            'is_image' => $this->is_image,
            'image' => $firstGallery ? GalleryService::getFullImagePath($firstGallery->image) : null,
            'image_id' => $firstGallery ? $firstGallery->id : null,
        ];
    }
}

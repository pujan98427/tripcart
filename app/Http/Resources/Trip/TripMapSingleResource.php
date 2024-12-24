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
            'image' => $firstGallery ? GalleryService::getFullStorageImagePath($firstGallery->full_path) : null,
            'selectedImage' => $firstGallery ? [
                'id' => $firstGallery->id,
                'alt_text' => $firstGallery->alt_text,
                'caption' => $firstGallery->caption,
                'width' => $firstGallery->width,
                'height' => $firstGallery->height,
                'thumbnail' => $firstGallery->thumbnail ? asset($firstGallery->thumbnail) : GalleryService::getFullStorageImagePath($firstGallery->full_path),
            ] : null,
            'image_id' => $firstGallery ? $firstGallery->id : null,
        ];
    }
}

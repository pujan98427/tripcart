<?php

namespace App\Http\Resources;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ActivityIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $firstGallery = $this->galleries->first();
        return [
            "id"            => $this->id,
            "name"          => $this->name,
            "slug"          => $this->slug,
            "user_id"       => $this->user_id,
            'trips_count'   => $this->trips->count(),
            'image'         => $firstGallery ? GalleryService::getFullStorageImagePath($firstGallery->full_path) : null,
            'image_title'   => $firstGallery ? $firstGallery->title : null,
            'image_caption' => $firstGallery ? $firstGallery->caption : null,
            'image_width'   => $firstGallery ? $firstGallery->width : '427',
            'image_height'  => $firstGallery ? $firstGallery->height : '512'
        ];
    }
}

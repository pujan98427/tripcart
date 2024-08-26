<?php

namespace App\Http\Resources;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DestinationIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'user_id' => $this->user_id,
            'parent_destination' => $this->parent_destination,
            'trips_count' => $this->trips_count,
            'image' => $this->image ? GalleryService::getFullImagePathWithUser($this->image, $this->user_id) : null,
            'image_title' => $this->image_title,
            'image_caption' => $this->image_caption
        ];
    }
}

<?php

namespace App\Http\Resources;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $image = $this->image;

        return [
            'id' => $this->id,
            'title' => $this->title,
            'caption' => $this->caption,
            'path' => GalleryService::getFullImagePath($image),
        ];
    }
}

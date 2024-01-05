<?php

namespace App\Http\Resources;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryImageResource extends JsonResource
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
            'path' => GalleryService::getFullImagePath($image),
        ];
    }
}

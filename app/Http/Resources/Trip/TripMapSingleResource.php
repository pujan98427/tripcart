<?php

namespace App\Http\Resources\Trip;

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
        return [
            'title' => $this->title,
            'iframe' => $this->iframe,
            'is_image' => $this->is_image,
            'image' => $this->media->first() ? $this->media->first()->getUrl() : null,
        ];
    }
}

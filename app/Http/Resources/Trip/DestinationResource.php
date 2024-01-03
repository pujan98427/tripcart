<?php

namespace App\Http\Resources\Trip;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DestinationResource extends JsonResource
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
            'parent_id' => $this->parentDestination ? $this->parentDestination->name : null,
            'name' => $this->name,
            'slug' => $this->slug,
            'media' => $this->media,
            'is_active' => $this->is_active ? true : false,
            'description' => json_decode($this->description),
            'child_destinations' => DestinationResource::collection($this->childDestinations)
        ];
    }
}

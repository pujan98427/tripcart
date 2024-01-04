<?php

namespace App\Http\Resources\Trip;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'trip_info' => ['id' => $this->id, 'slug' => $this->slug, 'name' => $this->name, 'placeholder' => $this->placeholder, 'type' => $this->type, 'icon' => $this->icon],
            'order' => $this->order,
            'value' => null,
        ];
    }
}

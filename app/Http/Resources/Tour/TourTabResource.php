<?php

namespace App\Http\Resources\Tour;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TourTabResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'target_id' => $this->target_id,
            'name' => $this->name,
            'slug' => $this->slug,
            'order' => $this->order,
            'status' => (bool) $this->status,
            'is_default' => (bool) $this->is_default,
        ];
    }
}

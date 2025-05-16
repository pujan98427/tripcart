<?php

namespace App\Http\Resources\Tour;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TourCategoryResource extends JsonResource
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
            'title' => $this->title,
            'icon' => $this->icon,
            'subCategories' => $this->subCategories?->map(function ($subCategory) {
                return [
                    'id' => $subCategory->id,
                    'title' => $subCategory->title,
                    'order' => $subCategory->order,
                ];
            }),
        ];
    }
}

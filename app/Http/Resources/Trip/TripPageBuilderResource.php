<?php

namespace App\Http\Resources\Trip;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripPageBuilderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => ucfirst($this->name),
            'slug' => $this->slug,
            'type' => $this->type,
            'hours' => $this->hours,
            'minutes' => $this->minutes,
            'duration_type' => $this->duration_type,
            'duration_value_day' => $this->duration_value_day,
            'default_image'=>$this->defaultImage?GalleryService::getFullStorageImagePath($this->defaultImage->image->full_path):null,
            'default_price'=>$this->defaultPrice,
            'difficulty_level'=>$this->difficultyLevel,
            'activities'=>$this->activities->pluck('name')->toArray(),
            'destinations'=>$this->destinations->pluck('name')->toArray(),
            'tour_label'=>$this->tour_label,
        ];
    }
}

<?php

namespace App\Http\Resources\Trip;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripSingleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'duration_value_day' => $this->duration_value_day,
            'duration_type' => $this->duration_type,
            'age_range' => $this->age_range ?? [0, 0],
            'destinations' => [],
            'activities' => $this->activities->map(function ($activity) {
                return [
                    'id' => $activity->id,
                    'label' => $activity->name,
                ];
            }),
            'video_url' => $this->video_url,
            'description' => $this->description,
            'itinerary_title' => $this->itinerary_title,
            'is_active' => $this->is_active,
            'selectedImages' => $this->galleries()->get()->map((function ($image) {
                return [
                    'id' => $image->id,
                    'path' => GalleryService::getFullImagePath($image->image)
                ];
            })),
        ];
    }
}

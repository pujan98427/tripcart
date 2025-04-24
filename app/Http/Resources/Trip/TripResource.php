<?php

namespace App\Http\Resources\Trip;

use App\Services\GalleryService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $defaultImage = $this->defaultImage;
        $path = $defaultImage ? GalleryService::getFullStorageImagePath($defaultImage->image->full_path) : null;
        $thumbnail = null;
        if ($defaultImage and isset($defaultImage->image->thumbnail)) {
            $thumbnail = asset($defaultImage->image->thumbnail);
        }
        return [
            'id' => $this->id,
            'name' => ucfirst($this->name),
            'slug' => $this->slug,
            'type' => $this->type,
            'image' => $path,
            'thumbnail' => ($thumbnail) ? $thumbnail : $path,
            'description' => json_decode($this->description, true),
            'excerpt' => $this->excerpt,
            'duration_type' => $this->duration_type,
            'hours' => $this->hours,
            'minutes' => $this->minutes,
            'duration_value_day' => $this->duration_value_day,
            'status' => $this->is_published ? 'Published' : 'Draft',
            'created_at' => $this->created_at->format("d M, Y"),
            'booked_count' => $this->bookings->count(),
            'tour_label' => $this->tour_label,
            'is_sticky' => $this->is_sticky,
            'package_type' => $this->package_type,
            'altitude_chart_desc' => $this->altitude_chart_desc,
        ];
    }
}

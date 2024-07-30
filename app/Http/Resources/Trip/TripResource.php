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
        return [
            'name' => ucfirst($this->name),
            'slug' => $this->slug,
            'image' => $this->defaultImage ? GalleryService::getFullImagePath($this->defaultImage->image->image) : null,
            'thumbnail' => $this->defaultImage ? asset($this->defaultImage->image->thumbnail) : null,
            'description' => json_decode($this->description, true),
            'duration_type' => $this->duration_type,
            'duration_value_day' => $this->duration_value_day,
            'status' => $this->is_published ? 'Published' : 'Draft',
            'created_at' => $this->created_at->format("d M, Y")
        ];
    }
}

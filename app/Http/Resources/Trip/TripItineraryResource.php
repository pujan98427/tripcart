<?php

namespace App\Http\Resources\Trip;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripItineraryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */

    private static int $index = -1;
    private static int $incrementedKey = 0;

    public function toArray(Request $request): array
    {
        self::$index++;
        self::$incrementedKey++;

        return [
            'id' => $this->id,
            'index' => self::$index,
            'key' => self::$incrementedKey,
            'day' => $this->day,
            'description' => json_decode($this->description),
            'accommodation' => $this->accommodation,
            'title' => $this->title,
            'meals' => $this->meals->pluck('id'),
            'selectedImages' => $this->galleries()->get()->map((function ($image) {
                return [
                    'id' => $image->id,
                    'alt_text' => $image->alt_text,
                    'caption' => $image->caption,
                    'width' => $image->width,
                    'height' => $image->height,
                    'path' => GalleryService::getFullStorageImagePath($image->full_path),
                    'thumbnail' => $image->thumbnail ? asset($image->thumbnail) : GalleryService::getFullStorageImagePath($image->full_path),
                ];
            })),
        ];
    }
}

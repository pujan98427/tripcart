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
            'info' => $this->info ? [
                    'trek_distance' => $this->info->trek_distance,
                    'highest_altitude' => $this->info->highest_altitude,
                    'trek_duration' => $this->info->trek_duration,
                    'transportation' => $this->info->transportation,
                ] : [
                    'trek_distance' => '',
                    'highest_altitude' => '',
                    'trek_duration' => '',
                    'transportation' => '',
            ],
            'altitude_chart' => $this->altitudeChart ? [
                'locations' => collect($this->altitudeChart->locations)->map(function($location, $index) {
                    return array_merge($location, ['delete' => $index !== 0]);
                })->toArray(),
            ] : [
                'locations' => [
                    [
                        'name' => "",
                        'altitude' => ""
                    ]
                ],
            ],
        ];
    }
}

<?php

namespace App\Http\Resources\Trip;

use App\Models\Tour\ItineraryInfo;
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
        $itineraryInfos = ItineraryInfo::with(['infoValues'=>function($query){
            $query->where('trip_itinerary_id', $this->id);
        }])->where(['agency_id'=> userAgency('id'), 'status'=> true])->get();
        $itineraryInfo = $itineraryInfos->map(function($info) {
            return [
                'itinerary_info_id' => $info->id,
                'name' => $info->name,
                'icon' => $info->icon,
                'value' => optional($info->infoValues->first())->value ?? ''
            ];
        });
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
            'info' => $itineraryInfo,
            'itineraryInfos' => $itineraryInfos
        ];
    }
}

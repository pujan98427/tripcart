<?php

namespace App\Http\Resources\Frontend;

use App\Services\GalleryService;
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
        $title  = $this->name . '-' . $this->duration_value_day . ' ' . $this->duration_type;
        $pricing = $this->prices()->where('is_default', 1)->first();
        return [
            'title' => $title,
            'description' => $this->description,
            'itineraries' => $this->itineraries->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'day' => $item->day,
                    'description' => $item->description ? $item->description : null,
                    'images' => $item->galleries ? $item->galleries->map(function ($gallery) {
                        return [
                            'id' => $gallery->id,
                            'image' => $gallery->image ? GalleryService::getFullImagePathWithUser($gallery->image, $this->user_id) : null,
                            'image_title' => $gallery->title,
                            'image_caption' => $gallery->caption
                        ];
                    }) : null,
                    'accommodation' => $item->accommodation,
                    'meals' => $item->meals ? $item->meals->pluck('name') : null
                ];
            }),
            'pricing' => [
                'starting_price' => $pricing ? $pricing->crossed_price : null,
                'discount_price' => $pricing ? $pricing->selling_price : null,
            ],
            'includeExcludes' => $this->include_excludes ?
                ['includes_title' => $this->include_excludes->includes_title, 'includes_list' => $this->include_excludes->includes_list, 'excludes_list' => $this->include_excludes->excludes_list, 'excludes_title' => $this->include_excludes->excludes_title]
                : null,
            'faqs' => $this->faqs->map(function ($item) {
                return [
                    'title' => $item->faq->title,
                    'description' => $item->faq->description ? $item->faq->description : null,
                ];
            }),
            'map' => $this->map ? [
                'title' => $this->map->title,
                'map_type' => $this->map->map_type,
                'iframe' => $this->map->iframe,
                'map_image' => $this->map->galleries()->first() ? GalleryService::getFullImagePathWithUser($this->map->galleries()->first()->image, $this->user_id) : null
            ] : null,
            'galleries' => $this->galleries->map(function ($item) {
                return [
                    'id' => $item->id,
                    'image' => $item->image ? GalleryService::getFullImagePathWithUser($item->image, $this->user_id) : null,
                    'image_title' => $item->title,
                    'image_caption' => $item->caption
                ];
            }),
        ];
    }
}

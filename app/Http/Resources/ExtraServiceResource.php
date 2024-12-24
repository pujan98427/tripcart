<?php

namespace App\Http\Resources;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExtraServiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'extra_service_items' => $this->extra_service_items->transform(function ($item) {
                $defaultImage = $item->defaultImage;
                $image = optional(optional($defaultImage)->image)->image;
                $image_full_path = optional(optional($defaultImage)->image)->full_path;
                $gallery_id = optional(optional($defaultImage)->image)->id;
                return array_merge(
                    [
                        'title' => $item->title,
                        'description' => $item->description,
                        'price' => $item->price
                    ],
                    [
                        'image' => $image ? GalleryService::getFullStorageImagePath($image_full_path) : null,
                        'gallery_id' => $gallery_id,
                        'image_id' => optional($defaultImage)->id,
                    ]
                );
            }),
            'title' => $this->title,
            'slug' => $this->slug,
            'status' => $this->status
        ];
        $firstImageRecord = collect($data['extra_service_items'])->whereNotNull('image')->first();
        $data['image'] = $firstImageRecord ? $firstImageRecord['image'] : null;
        return $data;
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use App\Services\GalleryService;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DestinationIndexCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request)
    {
        return $this->collection->map(function ($destination) {
            return [
                'id'                      => $destination->id,
                'name'                    => $destination->name,
                'slug'                    => $destination->slug,
                'user_id'                 => $destination->user_id,
                'parent_destination'      => $destination->parentDestination?->name ?? null,
                'parent_destination_slug' => $destination->parentDestination?->slug ?? null,
                'trips_count'             => $destination->trips_count,
                'image'                   => $destination->defaultImage?->image ? GalleryService::getFullStorageImagePath($destination->defaultImage->image->full_path) : null,
                'image_title'             => $destination->defaultImage?->title,
                'image_caption'           => $destination->defaultImage?->caption,
                'image_width'             => $destination->defaultImage?->width ?: '427',
                'image_height'            => $destination->defaultImage?->height ?: '512'
            ];
        });
    }

}

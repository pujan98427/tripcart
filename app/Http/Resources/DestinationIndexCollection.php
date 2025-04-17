<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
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
                'id' => $destination->id,
                'name' => $destination->name,
                'slug' => $destination->slug,
                'user_id' => $destination->user_id,
                'parent_destination' => $destination->parent_destination,
                'parent_destination_slug' => $destination->parent_destination_slug,
                'trips_count' => $destination->trips_count,
                'image' => $destination->image ? $this->getFullImagePathWithUser($destination->image, $destination->user_id) : null,
                'image_title' => $destination->image_title,
                'image_caption' => $destination->image_caption,
                'image_width' => $destination->image_width?:'427',
                'image_height' => $destination->image_height?:'512'
            ];
        });
    }

    public function getFullImagePathWithUser($imageName, $userId)
    {
        $imagePath = public_path('storage' . DIRECTORY_SEPARATOR . storageOrigin('gallery', $userId) . DIRECTORY_SEPARATOR . $imageName);
        if (file_exists($imagePath)) {
            return "data:image/jpeg;base64," . base64_encode(file_get_contents($imagePath));
        }
        return "";
    }
}

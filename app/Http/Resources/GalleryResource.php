<?php

namespace App\Http\Resources;

use App\Services\GalleryService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $image = $this->image;
        return [
            'id' => $this->id,
            'title' => $this->title,
            'caption' => $this->caption,
            'alt_text' => $this->alt_text,
            'width' => $this->width,
            'height' => $this->height,
            'size' => $this->size,
            'created_at' => Carbon::parse($this->created_at)->format('j F, Y'),
            'path' => GalleryService::getFullImagePath($image),
            'blur_hash' => $this->blur_hash,
            // 'thumbnail' => $this->thumbnail ? asset($this->thumbnail) : GalleryService::getFullImagePath($image),
            'thumbnail' => GalleryService::getFullImagePath($image),
            'mobile_thumbnail' => $this->mobile_thumbnail ? GalleryService::getFullImagePath($this->mobile_thumbnail) : GalleryService::getFullImagePath($image),
        ];
    }
}

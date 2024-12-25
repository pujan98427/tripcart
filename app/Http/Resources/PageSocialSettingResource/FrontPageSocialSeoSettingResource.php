<?php

namespace App\Http\Resources\PageSocialSettingResource;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FrontPageSocialSeoSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $firstGallery = $this->galleries()->first();
        return [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->title,
            'description' => $this->description,
            'image' => $firstGallery ? GalleryService::getFullStorageImagePath($firstGallery->full_path) : null,
            'image_id' => $firstGallery ? $firstGallery->id : null,
        ];
    }
}

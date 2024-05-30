<?php

namespace App\Http\Resources\Email;

use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmailSequenceGlobalResource extends JsonResource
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
            'user_id' => $this->user_id,
            'image_id' => $firstGallery ? $firstGallery->id : null,
            'image' => $firstGallery ? GalleryService::getFullImagePathWithUser($firstGallery->image,$this->user_id) : null,
            'footer_note' => $this->footer_note,
        ];
    }
}

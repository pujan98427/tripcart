<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GlobalRoomSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'room_type'        => $this->room_type,
            'slug'             => $this->slug,
            'no_of_guests'     => $this->no_of_guests,
            'description'      => $this->description,
            'long_description' => json_decode($this->long_description, true),
            'status'           => $this->status,
            'is_deletable'     => $this->tripRoomSettings->where("status", 1)->isEmpty() && 
                                 $this->tripRoomSettings->flatMap->bookKeepings->isEmpty(),
        ];
    }
}

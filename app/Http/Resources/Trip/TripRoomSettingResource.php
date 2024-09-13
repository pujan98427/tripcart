<?php

namespace App\Http\Resources\Trip;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripRoomSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'price'                  => $this->price,
            'global_room_setting_id' => $this->global_room_setting_id,
            'room_type'              => $this->globalRoomSetting->room_type,
            'no_of_guests'           => $this->no_of_guests,
            'status'                 => $this->status,
        ];
    }
}

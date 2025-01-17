<?php

namespace App\Http\Resources\Trip;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SavedTripInfoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array|null
    {
        $tripInfo = $this->infoable;
        if ($tripInfo) {
            return [
                'id' => $this->id,
                'name' => $tripInfo->name,
                'slug'=>$tripInfo->slug,
                'trip_info' => ['id' => $tripInfo->id, 'slug' => $tripInfo->slug, 'name' => $tripInfo->name, 'placeholder' => $tripInfo->placeholder, 'type' => $tripInfo->type, 'icon' => $tripInfo->icon],
                'order' => $this->order,
                'value' => $this->value,
            ];
        }else{
            return null;
        }
    }
}

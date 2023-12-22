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
    public function toArray(Request $request): array
    {
        $trip = $this->trip;
        $tripInfo = $this->infoable;
        return[
            'id'=> $this->id,
            'trip'=>['id'=>$trip->id,'slug'=>$trip->slug,'name'=>$trip->name],
            'trip_info'=>['id'=>$tripInfo->id,'slug'=>$tripInfo->slug,'name'=>$tripInfo->name],
            'order'=>$this->order,
            'value'=>$this->value,
        ];
    }
}

<?php

namespace App\Http\Resources;

use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Crypt;

class BlockDateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $tripSlug = null;
        if($this->trip_id){
            $trip = Trip::where('id', $this->trip_id)->first();
            $tripSlug = $trip ? $trip->slug : null;
        }
        return [
            'start_date' => date('Y-m-d', strtotime($this->start_date)),
            'end_date' => date('Y-m-d', strtotime($this->end_date)),
            'trip_slug' => $tripSlug,
            'identifier' => Crypt::encryptString($this->id),
            'repeat_every_year' => $this->repeat_every_year,
        ];
    }
}


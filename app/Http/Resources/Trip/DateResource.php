<?php

namespace App\Http\Resources\Trip;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $repeatingParam = json_decode($this->repeats);

        return [
            'slug'             => $this->slug,
            'startingDate'     => $this->starting_at->format('Y-m-d'),
            'totalPax'         => $this->total_pax,
            'enableRepeat'     => $this->repeat_enabled,
            'repeatIn'         => $repeatingParam ? (property_exists($repeatingParam,
                'in') ? $repeatingParam->in : 'daily') : 'daily',
            'repeatSpecific'   => $repeatingParam ? (property_exists($repeatingParam,
                'when') ? $repeatingParam->when : []) : [],
            'repeatUntil'      => $this->repeat_ends_at ? $this->repeat_ends_at->format('Y-m-d') : null,
            'pricing'          => DatePriceResource::collection($this->prices),
            'is_hours_enabled' => $this->timeSlot ? $this->timeSlot->is_hours_enabled : false,
            'timeSlots'        => $this->timeSlot ? $this->timeSlot->time_slots : []
        ];
    }
}

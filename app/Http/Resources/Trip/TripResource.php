<?php

namespace App\Http\Resources\Trip;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => ucfirst($this->name),
            'slug' => $this->slug,
            'duration_type' => $this->duration_type,
            'duration_value' => $this->duration_value,
            'starting_date_time' => $this->starting_date_time ?? Carbon::createFromFormat('Y-m-d H', $this->starting_date_time)->toDateTimeString(),
            'age_range' => $this->age_range,
            'has_cut_off' => (bool)$this->has_cut_off,
            'cut_off_date_time' => $this->cut_off_date_time ?? Carbon::createFromFormat('Y-m-d H', $this->cut_off_date_time)->toDateTimeString(),
        ];
    }
}

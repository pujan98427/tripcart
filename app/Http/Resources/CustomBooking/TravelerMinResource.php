<?php

namespace App\Http\Resources\CustomBooking;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TravelerMinResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name'=>trim("$this->honorific $this->first_name $this->last_name"),
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'notes' => $this->notes,
        ];
    }
}

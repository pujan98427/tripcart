<?php

namespace App\Http\Resources\CustomBooking;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TravelerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $dob = [
            'day'   => null,
            'month' =>  null,
            'year'  => null,
        ];
        if (isset($this->dob) && $this->dob) {
            $dobParse = Carbon::parse($this->dob);        
            $dob = [
                'day'   => $dobParse->format('d'),
                'month' => $dobParse->format('m'),
                'year'  => $dobParse->format('Y'),
            ];        
        }
        return [
            'id' => $this->id,
            'honorific' => $this->honorific,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'nationality' => $this->nationality,
            'phone_number' => $this->phone_number,
            'notes' => $this->notes,
            'is_lead_traveler' => (bool)$this->is_lead_traveler,
            'dob' => $dob,
        ];
    }
}

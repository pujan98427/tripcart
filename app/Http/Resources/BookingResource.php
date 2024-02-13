<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->slug,
            'trip' => $this->trip->name,
            'travelers' => $this->travellers_count,
            'leader' => $this->travellers->count() ? $this->travellers[0]->full_name : '',
            'amount' => $this->amount,
            'remaining' => 0,
            'date' => $this->created_at->format('d M Y'),
            'status' => $this->completedPayment ? ucfirst($this->completedPayment->status->value) : 'Pending'
        ];
    }
}

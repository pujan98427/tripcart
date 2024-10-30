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
            'id'         => $this->slug,
            'booking_id' => $this->booking_id ?? $this->slug,
            'trip'       => $this->trip->name,
            'travelers'  => $this->travellers_count,
            'leader'     => $this->leadTraveller ? $this->leadTraveller->honorific . ' ' . $this->leadTraveller->full_name : '',
            'amount'     => $this->amount,
            'remaining'  => $this->amount - $this->paid_amount,
            'date'       => $this->created_at->format('d M Y'),
            'status'     => $this->completedPayment ? ($this->is_payment_settled ? ucfirst($this->completedPayment->status->value) : "Partial Paid") : 'Pending'
        ];
    }
}

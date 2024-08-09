<?php

namespace App\Http\Resources\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'slug'           => $this->slug,
            'booking_id'     => $this->booking_id ?? $this->slug,
            'lead_traveller' => $this->leadTraveller->full_name ?? "",
            'trip_name'      => $this->trip->name,
            'date'           => $this->starts_at->format('d M Y'),
            'travellers'     => $this->travellers->count(),
//            'status'         => $this->is_payment_settled ? 'Booked' : 'Pending',
            'status'         =>$this->completedPayment ? ucfirst($this->completedPayment->status->value) : 'Pending',
            'total_cost'     => $this->amount,
        ];
    }
}

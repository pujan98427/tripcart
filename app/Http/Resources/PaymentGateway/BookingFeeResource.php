<?php

namespace App\Http\Resources\PaymentGateway;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingFeeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return[
            'booking_fee_label' => $this->booking_fee_label,
            'booking_fee_percentage' => $this->booking_fee_percentage,
            'show_booking_fee' => $this->show_booking_fee,
            'booking_fee_tooltip' => $this->booking_fee_tooltip,
        ];
    }
}

<?php

namespace App\Http\Resources\API\Integrations\V1;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $booking = $this->booking;
        $trip = $booking?->trip;

        return [
            'code' => encode($this->id),
            'amount' => $this->amount,
            'status' => $this->status,
            'payment_gateway' => $this->paymentGateway?->name,
            'booking' => [
                'code'            => $booking?->slug,
                'subtotal_amount' => $booking?->subtotal,
                'discount_amount' => $booking?->discount,
                'coupon_discount' => $booking?->coupon_discount,
                'total_amount'    => $booking?->amount,
                'booking_fee'     => $booking?->booking_fee,
                'paid_amount'     => $booking?->paid_amount,
                'customer_note'   => $booking?->customer_note,
                'trip'            => [
                    'type'       => $trip?->type,
                    'name'       => $trip?->name,
                    'start_date' => $this->formatDate($booking?->starts_at),
                    'end_date'   => $this->formatDate($booking?->ends_at),
                ],
                'travellers'      => $this->formatTravellers($booking?->travellers),
            ],
        ];
    }

    /**
     * Format the date to Y-m-d or return null.
     *
     * @param mixed $date
     * @return string|null
     */
    protected function formatDate($date): ?string
    {
        if (empty($date)) {
            return null;
        }
        try {
            return Carbon::parse($date)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Format the travellers collection.
     *
     * @param \Illuminate\Support\Collection|null $travellers
     * @return array
     */
    protected function formatTravellers($travellers): array
    {
        if (empty($travellers)) {
            return [];
        }

        return $travellers->map(function ($traveller) {
            return [
                'full_name'   => $traveller->full_name ?? null,
                'email'       => $traveller->email ?? null,
                'phone'       => $traveller->phone ?? null,
                'dob'         => $this->formatDate($traveller->dob ?? null),
                'nationality' => $traveller->nationality ?? null,
            ];
        })->values()->all();
    }
}

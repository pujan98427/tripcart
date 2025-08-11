<?php

namespace App\Http\Resources\API\Integrations\V1;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array for API response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'code'            => $this->slug,     
            'status'          => $this->is_payment_settled?'completed':'pending',
            'trip'            => [
                'type'       => optional($this->trip)->type,
                'name'       => optional($this->trip)->name,
                'start_date' => $this->formatDate($this->starts_at),
                'end_date'   => $this->formatDate($this->ends_at),
            ],
            'payments'        => $this->payments ? $this->payments->map(function ($payment) {
                return [
                    'amount' => $payment->amount,
                    'status' => $this->is_payment_settled ? 'completed' : 'pending',
                ];
            })->values()->all() : [],
            'travellers'      => $this->travellers ? $this->travellers->map(function ($traveller) {
                return [
                    'full_name'   => $traveller->full_name ?? null,
                    'email'       => $traveller->email ?? null,
                    'phone'       => $traveller->phone ?? null,
                    'dob'         => !empty($traveller->dob) ? Carbon::parse($traveller->dob)->format('Y-m-d') : null,
                    'nationality' => $traveller->nationality ?? null,
                ];
            })->values()->all() : [],
            'subtotal_amount' => $this->subtotal,
            'discount_amount' => $this->discount,
            'coupon_discount' => $this->coupon_discount,
            'total_amount'    => $this->amount,
            'booking_fee'     => $this->booking_fee,
            'paid_amount'     => $this->paid_amount,
            'customer_note'   => $this->customer_note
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
        return Carbon::parse($date)->format('Y-m-d');
    }
}

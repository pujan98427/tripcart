<?php

namespace App\Http\Resources;

use App\Models\BookingTraveller;
use App\Models\Payment;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'trip' => [
                'name' => $this->trip->name,
                'duration' => $this->trip->duration_value_day . ' ' . Str::plural($this->trip->duration_type, $this->trip->duration_value_day),
            ],
            'date' => [
                'start' => $this->starts_at->format('d M, Y'),
                'end' => $this->provisionEndDate($this->starts_at, $this->trip->duration_value_day, $this->trip->duration_type)
            ],
            'travelers' => [
                'leader' => $this->provisionTripLeader($this->leadTraveller),
                'total' => $this->travellers_count
            ],
            'payment' => $this->provisionPayment($this->completedPayment)
        ];
    }

    private function provisionEndDate(Carbon $date, int $time, string $type): string
    {
        if (strtolower($type) === 'day') {
            return $date->addDays($time)->format('d M, Y');
        }

        return $date->addHours($time)->format('d M, Y');
    }

    private function provisionTripLeader(?BookingTraveller $leader): array
    {
        if (!$leader) {
            return [];
        }

        return [
            'name' => $leader->honorific . ' ' . $leader->full_name,
            'email' => $leader->email ?? '',
            'phone' => $leader->phone ?? '',
            'nationality' => $leader->nationality ?? '',
            'updated' => $leader->updated_at->format('d M, Y'),
        ];
    }

    private function provisionPayment(?Payment $payment): array
    {
        if (!$payment) {
            return [];
        }

        return [
            'id' => $payment->id,
            'status' => $payment->status ? ucfirst($payment->status->value) : 'Unpaid',
            'vendor' => $payment->paymentGateway ? $payment->paymentGateway->name : 'Unknown',
            'total' => (int)$this->amount,
            'paid' => (int)$this->paid_amount,
            'due_amount' => (int)$this->amount - (int)$this->paid_amount,
            'updated' => $payment->updated_at->format('d M, Y')
        ];
    }
}

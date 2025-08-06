<?php

namespace App\Observers;

use App\Enums\WebhookEvents;
use App\Models\Booking;
use App\Services\Webhook\WebhookDispatcher;
use Illuminate\Support\Facades\Log;
use Throwable;

class BookingObserver
{
    /**
     * Build the payload for booking events.
     *
     * @param Booking $booking
     * @param array $extra
     * @return array
     */
    protected function buildPayload(Booking $booking, array $extra = []): array
    {
        $base = [
            'booking_id'   => $booking->id,
            'customer_id'  => $booking->customer_id,
            'total_amount' => $booking->total,
            'email'        => optional($booking->customer)->email,
        ];

        return array_merge($base, $extra);
    }

    public function created(Booking $booking): void
    {
        try {
            $event = WebhookEvents::BOOKING_CREATED->value;
            $payload = $this->buildPayload($booking, [
                'event'      => $event,
                'created_at' => optional($booking->created_at)->toIso8601String(),
            ]);

            WebhookDispatcher::dispatch($booking->agency_id, $event, $booking, $payload);
        } catch (Throwable $e) {
            Log::error('BookingObserver created error: ' . $e->getMessage(), ['exception' => $e]);
        }
    }

    public function updated(Booking $booking): void
    {
        try {
            $event = WebhookEvents::BOOKING_UPDATED->value;
            $payload = $this->buildPayload($booking, [
                'event'      => $event,
                'updated_at' => optional($booking->updated_at)->toIso8601String(),
            ]);

            WebhookDispatcher::dispatch($booking->agency_id, $event, $booking, $payload);
        } catch (Throwable $e) {
            Log::error('BookingObserver updated error: ' . $e->getMessage(), ['exception' => $e]);
        }
    }
}

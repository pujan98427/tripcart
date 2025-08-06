<?php

namespace App\Observers;

use App\Enums\WebhookEvents;
use App\Models\Booking;
use App\Services\Webhook\WebhookDispatcher;
use Illuminate\Support\Facades\Log;
use Throwable;

class BookingObserver
{
    public function created(Booking $booking): void
    {
        try {
            WebhookDispatcher::dispatch($booking->agency_id, WebhookEvents::BOOKING_CREATED->value, $booking);
        } catch (Throwable $e) {
            Log::error('BookingObserver created error: ' . $e->getMessage(), ['exception' => $e]);
        }
    }

    public function updated(Booking $booking): void
    {
        try {
            WebhookDispatcher::dispatch($booking->agency_id, WebhookEvents::BOOKING_UPDATED->value, $booking);
        } catch (Throwable $e) {
            Log::error('BookingObserver updated error: ' . $e->getMessage(), ['exception' => $e]);
        }
    }
}

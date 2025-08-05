<?php

namespace App\Observers;

use App\Models\Booking;
use App\Services\Webhook\WebhookDispatcher;

class BookingObserver
{
    public function created(Booking $booking)
    {
        WebhookDispatcher::dispatch('booking.created', $booking, [
            'event' => 'booking.created',
            'booking_id' => $booking->id,
            'customer_id' => $booking->customer_id,
            'total_amount' => $booking->total,
            'email' => $booking->customer->email ?? null,
            'created_at' => $booking->created_at->toIso8601String(),
        ]);
    }

    public function updated(Booking $booking)
    {
        WebhookDispatcher::dispatch('booking.updated', $booking, [
            'event' => 'booking.updated',
            'booking_id' => $booking->id,
            'status' => $booking->status,
            'updated_at' => now()->toIso8601String(),
        ]);
    }
}

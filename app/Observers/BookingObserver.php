<?php

namespace App\Observers;

use App\Enums\WebhookEvents;
use App\Http\Resources\API\Integrations\V1\BookingResource;
use App\Models\Booking;
use App\Observers\BaseObserver;
use App\Services\Webhook\WebhookDispatcher;
use Illuminate\Support\Facades\Log;
use Throwable;

class BookingObserver extends BaseObserver
{
    /**
     * Handle the Booking "created" event.
     *
     * @param  Booking  $booking
     * @return void
     */
    public function created(Booking $booking): void
    {
        $this->dispatchWebhook(WebhookEvents::BOOKING_CREATED->value, $booking);
    }

    /**
     * Handle the Booking "updated" event.
     *
     * @param  Booking  $booking
     * @return void
     */
    public function updated(Booking $booking): void
    {
        $this->dispatchWebhook(WebhookEvents::BOOKING_UPDATED->value, $booking);
    }

    /**
     * Dispatch a webhook for the given event and booking.
     *
     * @param  string   $event
     * @param  Booking  $booking
     * @return void
     */
    protected function dispatchWebhook(string $event, Booking $booking): void
    {
        try {
            $webhooks = $this->webhooks($booking->agency_id, $event, $booking);
            if ($webhooks->isNotEmpty()) {
                $payload = $this->buildPayload($event, $booking);
                if($event == WebhookEvents::BOOKING_CREATED->value) {
                   $payload['status'] = 'pending';
                   $payments = $booking->payments;
                   $payload['payments'] = $payments->map(function ($payment, $index) use ($payments) {
                       $isLast = $index === $payments->count() - 1;
                       $isOnly = $payments->count() === 1;
                       return [
                           'amount' => $payment->amount,
                           'status' => ($isLast || $isOnly) ? 'pending' : $payment->status,
                       ];
                   })->values()->all();
                }
                WebhookDispatcher::dispatch($webhooks, $event, $booking, $payload);
                if($event == WebhookEvents::BOOKING_CREATED->value && $booking->is_payment_settled) {
                    $this->updated($booking->refresh());
                }
            }
        } catch (Throwable $e) {
            Log::error("BookingObserver [{$event}] error: {$e->getMessage()}", [
                'booking_id' => $booking->id ?? null,
                'agency_id' => $booking->agency_id ?? null,
                'exception' => $e,
            ]);
        }
    }

    /**
     * Build the payload for the webhook event.
     *
     * @param  string   $event
     * @param  Booking  $booking
     * @return array
     */
    protected function buildPayload(string $event, Booking $booking): array
    {
        $booking->loadMissing([
            'travellers:id,booking_id,full_name,email,phone,dob,nationality',
            'trip:id,type,name',
            'payments:id,booking_id,amount,status'
        ]);

        $payload = (new BookingResource($booking))->toArray(request());
        $payload['event'] = $event;

        return $payload;
    }
}

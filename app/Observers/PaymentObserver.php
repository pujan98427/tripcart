<?php

namespace App\Observers;

use App\Enums\WebhookEvents;
use App\Http\Resources\API\Integrations\V1\PaymentResource;
use App\Models\Payment;
use App\Services\Webhook\WebhookDispatcher;
use Illuminate\Support\Facades\Log;
use Throwable;

class PaymentObserver extends BaseObserver
{
    /**
     * Handle the Payment "created" event.
     */
    public function created(Payment $payment): void
    {
        $this->dispatchWebhook(WebhookEvents::PAYMENT_CREATED->value, $payment, 'created');
    }

    /**
     * Handle the Payment "updated" event.
     */
    public function updated(Payment $payment): void
    {
        $this->dispatchWebhook(WebhookEvents::PAYMENT_UPDATED->value, $payment, 'updated');
    }

    /**
     * Handle the Payment "completed" event.
     */
    public function completed(Payment $payment): void
    {
        $this->dispatchWebhook(WebhookEvents::PAYMENT_COMPLETED->value, $payment, 'completed');
    }

    /**
     * Dispatch the webhook for the given event and payment.
     */
    protected function dispatchWebhook(string $event, Payment $payment, string $action): void
    {
        try {
            $payment = $this->withRelationships($payment);
            $webhooks = $this->webhooks($payment->booking->agency_id, $event, $payment);
            if ($webhooks->isNotEmpty()) {
                $payload = $this->makePayload($event, $payment, $action);
                if($event == WebhookEvents::PAYMENT_CREATED->value && $payment->booking->is_payment_settled) {
                    $payload['status'] = 'pending';
                }
                WebhookDispatcher::dispatch(
                    $webhooks,
                    $event,
                    $payment,
                    $payload
                );
            }
        } catch (Throwable $e) {
            Log::error(
                "PaymentObserver: Failed to dispatch webhook on payment {$action}.",
                [
                    'payment_id' => $payment->id ?? null,
                    'agency_id' => $payment->booking->agency_id ?? null,
                    'exception' => $e,
                ]
            );
        }
    }

    /**
     * Ensure all necessary relationships are loaded for the payment.
     */
    protected function withRelationships(Payment $payment): Payment
    {
        $payment->loadMissing([
            'paymentGateway:id,name',
            'booking' => function ($query) {
                $query->select([
                    'id',
                    'slug',
                    'subtotal',
                    'discount',
                    'coupon_discount',
                    'amount',
                    'booking_fee',
                    'paid_amount',
                    'customer_note',
                    'trip_id',
                    'agency_id',
                    'starts_at',
                    'ends_at'
                ])->with([
                    'travellers:id,booking_id,full_name,email,phone,dob,nationality',
                    'trip:id,type,name'
                ]);
            }
        ]);

        return $payment;
    }

    /**
     * Build the webhook payload for the given event and payment.
     */
    protected function makePayload(string $event, Payment $payment, string $action): array
    {
        $payment = $payment->loadMissing('booking');
        $payload = (new PaymentResource($payment))->toArray(request());
        $payload['event'] = $event;
        if ($payment->booking->is_payment_settled) {
            $payload['status'] = 'completed';
        } elseif ($payment->status == 'completed') {
            $payload['status'] = 'partially paid';
        } else {
            $payload['status'] = $payment->status;
        }
        return $payload;
    }
}

<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\AgencySubscription;
use App\Models\CustomPayment\CustomPayment;
use App\Models\Payment;
use App\Enums\PaymentStatusType;
use Carbon\Carbon;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (\Exception $e) {
            Log::error('Stripe webhook signature verification failed', [
                'error' => $e->getMessage(),
            ]);
            return response('Invalid signature', 400);
        }

        $type = $event->type ?? null;
        $object = $event->data->object ?? null;

        $handlers = [
            'payment_intent.succeeded'           => 'handleSucceeded',
            'payment_intent.processing'          => 'handleProcessing',
            'payment_intent.payment_failed'      => 'handleFailed',
            'payment_intent.canceled'            => 'handleFailed',
            'checkout.session.completed'         => 'handleCheckoutSession',
            'customer.subscription.updated'      => 'handleSubscriptionUpdated',
            'customer.subscription.deleted'      => 'handleSubscriptionDeleted',
            'customer.subscription.paused'       => 'handleSubscriptionPaused',
            'customer.subscription.resumed'      => 'handleSubscriptionResumed',
            'subscription_schedule.canceled'     => 'handleSubscriptionScheduleCanceled',
            'refund.updated'                     => 'handleRefundUpdated',
        ];

        if (isset($handlers[$type])) {
            $webhookUrl = $request->fullUrl();
            Log::info("Stripe webhook event type received: $type, processing...", [
                'event' => $request->all(),
                'webhook_url' => $webhookUrl
            ]);
            $this->{$handlers[$type]}($object);
        } else {
            $webhookUrl = $request->fullUrl();
            Log::info("Unhandled Stripe webhook event type received: $type, skipping...", [
                'event' => $request->all(),
                'webhook_url' => $webhookUrl
            ]);
        }

        return response('Webhook received', 200);
    }

    protected function handleSucceeded($intent)
    {
        if (empty($intent?->id)) {
            Log::warning('handleSucceeded called with invalid intent', ['intent' => $intent]);
            return;
        }

        $this->updatePaymentStatus($intent->id, PaymentStatusType::COMPLETED, $intent->payment_method_types[0] ?? null);
        $this->updateCustomPaymentStatus($intent->id, PaymentStatusType::COMPLETED);
    }

    protected function handleProcessing($intent)
    {
        if (empty($intent?->id)) {
            Log::warning('handleProcessing called with invalid intent', ['intent' => $intent]);
            return;
        }

        $this->updatePaymentStatus($intent->id, PaymentStatusType::PROCESSING);
        $this->updateCustomPaymentStatus($intent->id, PaymentStatusType::PROCESSING);
    }

    protected function handleFailed($intent)
    {
        if (empty($intent?->id)) {
            Log::warning('handleFailed called with invalid intent', ['intent' => $intent]);
            return;
        }

        $this->updatePaymentStatus($intent->id, PaymentStatusType::CANCELED);
        $this->updateCustomPaymentStatus($intent->id, PaymentStatusType::CANCELED);
    }

    protected function handleCheckoutSession($session)
    {
        if (empty($session)) {
            Log::warning('handleCheckoutSession called with invalid session', ['session' => $session]);
            return;
        }

        $paymentIntentId = $session->payment_intent ?? null;
        $token = $session->id ?? null;

        if ($paymentIntentId) {
            $this->updatePaymentStatus($paymentIntentId, PaymentStatusType::COMPLETED);
            $this->updateCustomPaymentStatus($paymentIntentId, PaymentStatusType::COMPLETED);
        } elseif ($token) {
            $this->updatePaymentStatusByToken($token, PaymentStatusType::COMPLETED);
            $this->updateCustomPaymentStatusByToken($token, PaymentStatusType::COMPLETED);
        }
    }

    protected function updatePaymentStatus($paymentIntentId, $status, $paymentMethod = null)
    {
        $payment = Payment::where('payment_intent', $paymentIntentId)->first();
        if ($payment) {
            $payment->status = $status;
            if ($paymentMethod !== null) {
                $payment->payment_method = $paymentMethod;
            }
            $payment->save();
        }
    }

    protected function updateCustomPaymentStatus($paymentIntentId, $status)
    {
        $customPayment = CustomPayment::where('payment_intent', $paymentIntentId)->first();
        if ($customPayment) {
            $customPayment->status = $status;
            $customPayment->save();
        }
    }

    protected function updatePaymentStatusByToken($token, $status)
    {
        $payment = Payment::where('token', $token)->first();
        if ($payment) {
            $payment->status = $status;
            $payment->save();
        }
    }

    protected function updateCustomPaymentStatusByToken($token, $status)
    {
        $customPayment = CustomPayment::where('token', $token)->first();
        if ($customPayment) {
            $customPayment->status = $status;
            $customPayment->save();
        }
    }

    /**
     * Update AgencySubscription when a Stripe subscription is updated.
     */
    protected function handleSubscriptionUpdated($subscription)
    {
        try {
            if (empty($subscription?->id) || empty($subscription?->latest_invoice) || empty($subscription?->current_period_end)) {
                Log::warning('handleSubscriptionUpdated: Missing subscription data', ['subscription' => $subscription]);
                return;
            }

            $updateData = [
                'expires_at' => Carbon::createFromTimestamp($subscription->current_period_end),
            ];

            if (isset($subscription->status)) {
                $statusMap = [
                    'active'      => PaymentStatusType::COMPLETED,
                    'past_due'    => PaymentStatusType::PENDING,
                    'unpaid'      => PaymentStatusType::PENDING,
                    'canceled'    => PaymentStatusType::CANCELED,
                    'paused'      => PaymentStatusType::PAUSED,
                    'incomplete'  => PaymentStatusType::PENDING,
                ];
                if (isset($statusMap[$subscription->status])) {
                    $updateData['status'] = $statusMap[$subscription->status];
                }
                if ($subscription->status === 'canceled') {
                    $updateData['is_canceled'] = true;
                }
            }

            AgencySubscription::where([
                'subscription_id' => $subscription->id,
                'invoice' => $subscription->latest_invoice
            ])->update($updateData);

        } catch (\Exception $e) {
            Log::error('Subscription updated error', [
                'error' => $e->getMessage(),
                'subscription' => $subscription
            ]);
        }
    }

    /**
     * Mark AgencySubscription as expired and canceled when a Stripe subscription is deleted.
     */
    protected function handleSubscriptionDeleted($subscription)
    {
        try {
            if (empty($subscription?->id) || empty($subscription?->latest_invoice) || empty($subscription?->current_period_end)) {
                Log::warning('handleSubscriptionDeleted: Missing subscription data', ['subscription' => $subscription]);
                return;
            }

            AgencySubscription::where([
                'subscription_id' => $subscription->id,
                'invoice' => $subscription->latest_invoice
            ])->update([
                'status' => PaymentStatusType::DELETED,
                'is_canceled' => true,
                'expires_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Subscription deleted error', [
                'error' => $e->getMessage(),
                'subscription' => $subscription
            ]);
        }
    }

    /**
     * Mark AgencySubscription as paused.
     */
    protected function handleSubscriptionPaused($subscription)
    {
        try {
            if (empty($subscription?->id) || empty($subscription?->latest_invoice) || empty($subscription?->current_period_end)) {
                Log::warning('handleSubscriptionPaused: Missing subscription data', ['subscription' => $subscription]);
                return;
            }

            AgencySubscription::where([
                'subscription_id' => $subscription->id,
                'invoice' => $subscription->latest_invoice
            ])->update([
                'status' => PaymentStatusType::PAUSED,
                'expires_at' => Carbon::createFromTimestamp($subscription->current_period_end),
            ]);
        } catch (\Exception $e) {
            Log::error('Subscription paused error', [
                'error' => $e->getMessage(),
                'subscription' => $subscription
            ]);
        }
    }

    /**
     * Mark AgencySubscription as resumed.
     */
    protected function handleSubscriptionResumed($subscription)
    {
        try {
            if (empty($subscription?->id) || empty($subscription?->latest_invoice) || empty($subscription?->current_period_end)) {
                Log::warning('handleSubscriptionResumed: Missing subscription data', ['subscription' => $subscription]);
                return;
            }

            AgencySubscription::where([
                'subscription_id' => $subscription->id,
                'invoice' => $subscription->latest_invoice
            ])->update([
                'status' => PaymentStatusType::RESUMED,
                'expires_at' => Carbon::createFromTimestamp($subscription->current_period_end),
            ]);
        } catch (\Exception $e) {
            Log::error('Subscription resumed error', [
                'error' => $e->getMessage(),
                'subscription' => $subscription
            ]);
        }
    }

    /**
     * Mark AgencySubscription as canceled when a Stripe subscription schedule is canceled.
     */
    protected function handleSubscriptionScheduleCanceled($subscription)
    {
        try {
            if (empty($subscription?->id) || empty($subscription?->latest_invoice) || empty($subscription?->cancel_at)) {
                Log::warning('handleSubscriptionScheduleCanceled: Missing subscription data', ['subscription' => $subscription]);
                return;
            }

            AgencySubscription::where([
                'subscription_id' => $subscription->id,
                'invoice' => $subscription->latest_invoice
            ])->update([
                'status' => PaymentStatusType::CANCELED,
                'is_canceled' => true,
                'expires_at' => Carbon::createFromTimestamp($subscription->cancel_at),
            ]);
        } catch (\Exception $e) {
            Log::error('Subscription schedule canceled error', [
                'error' => $e->getMessage(),
                'subscription' => $subscription
            ]);
        }
    }

    /**
     * Mark AgencySubscription as refunded.
     */
    protected function handleRefundUpdated($refund)
    {
        try {
            if (empty($refund?->id) || empty($refund?->latest_invoice) || empty($refund?->created)) {
                Log::warning('handleRefundUpdated: Missing refund data', ['refund' => $refund]);
                return;
            }

            AgencySubscription::where([
                'subscription_id' => $refund->id,
                'invoice' => $refund->latest_invoice
            ])->update([
                'status' => PaymentStatusType::REFUNDED,
                'is_canceled' => true,
                'expires_at' => Carbon::createFromTimestamp($refund->created),
            ]);
        } catch (\Exception $e) {
            Log::error('Refund updated error', [
                'error' => $e->getMessage(),
                'refund' => $refund
            ]);
        }
    }
}

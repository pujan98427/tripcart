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

        switch ($type) {
            case 'payment_intent.succeeded':
                $this->handleSucceeded($object);
                break;
            case 'payment_intent.processing':
                $this->handleProcessing($object);
                break;
            case 'payment_intent.payment_failed':
                $this->handleFailed($object);
                break;
            case 'payment_intent.canceled':
                $this->handleFailed($object);
                break;
            case 'checkout.session.completed':
                $this->handleCheckoutSession($object);
                break;
            case 'customer.subscription.updated':
                $this->handleSubscriptionUpdated($object);
                break;
            case 'customer.subscription.deleted':
                $this->handleSubscriptionDeleted($object);
                break;
            case 'customer.subscription.paused':
                $this->handleSubscriptionPaused($object);
                break;
            case 'customer.subscription.resumed':
                $this->handleSubscriptionResumed($object);
                break;
            case 'subscription_schedule.canceled':
                $this->handleSubscriptionScheduleCanceled($object);
                break;
            case 'refund.updated':
                $this->handleRefundUpdated($object);
                break;
            default:
                Log::info("Unhandled Stripe webhook event type received : $type", [
                    'request body' => $request->all()
                ]);
                break;
        }
        return response('Webhook received', 200);
    }

    protected function handleSucceeded($intent)
    {
        if (!$intent || !isset($intent->id)) {
            Log::warning('handleSucceeded called with invalid intent', ['intent' => $intent]);
            return;
        }

        $this->updatePaymentStatus($intent->id, PaymentStatusType::COMPLETED, $intent->payment_method_types[0] ?? null);
        $this->updateCustomPaymentStatus($intent->id, PaymentStatusType::COMPLETED);
    }

    protected function handleProcessing($intent)
    {
        if (!$intent || !isset($intent->id)) {
            Log::warning('handleProcessing called with invalid intent', ['intent' => $intent]);
            return;
        }

        $this->updatePaymentStatus($intent->id, PaymentStatusType::PROCESSING);
        $this->updateCustomPaymentStatus($intent->id, PaymentStatusType::PROCESSING);
    }

    protected function handleFailed($intent)
    {
        if (!$intent || !isset($intent->id)) {
            Log::warning('handleFailed called with invalid intent', ['intent' => $intent]);
            return;
        }

        $this->updatePaymentStatus($intent->id, PaymentStatusType::CANCELED);
        $this->updateCustomPaymentStatus($intent->id, PaymentStatusType::CANCELED);
    }

    protected function handleCheckoutSession($session)
    {
        if (!$session) {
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
            if (!$subscription || !isset($subscription->id, $subscription->latest_invoice, $subscription->current_period_end)) {
                Log::warning('handleSubscriptionUpdated: Missing subscription data', ['subscription' => $subscription]);
                return;
            }

            $updateData = [
                'expires_at' => Carbon::createFromTimestamp($subscription->current_period_end),
            ];

            // Optionally update status if provided by Stripe
            if (isset($subscription->status)) {
                switch ($subscription->status) {
                    case 'active':
                        $updateData['status'] = PaymentStatusType::COMPLETED;
                        break;
                    case 'past_due':
                    case 'unpaid':
                        $updateData['status'] = PaymentStatusType::PENDING;
                        break;
                    case 'canceled':
                        $updateData['status'] = PaymentStatusType::CANCELED;
                        $updateData['is_canceled'] = true;
                        break;
                    case 'paused':
                        $updateData['status'] = PaymentStatusType::PAUSED;
                        break;
                    case 'incomplete':
                        $updateData['status'] = PaymentStatusType::PENDING;
                        break;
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
            if (!$subscription || !isset($subscription->id, $subscription->latest_invoice, $subscription->current_period_end)) {
                Log::warning('handleSubscriptionDeleted: Missing subscription data', ['subscription' => $subscription]);
                return;
            }

            AgencySubscription::where([
                'subscription_id' => $subscription->id,
                'invoice' => $subscription->latest_invoice
            ])->update([
                'status' => PaymentStatusType::EXPIRED,
                'is_canceled' => true,
                'expires_at' => Carbon::createFromTimestamp($subscription->current_period_end),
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
            if (!$subscription || !isset($subscription->id, $subscription->latest_invoice, $subscription->current_period_end)) {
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
            if (!$subscription || !isset($subscription->id, $subscription->latest_invoice, $subscription->current_period_end)) {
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
            if (!$subscription || !isset($subscription->id, $subscription->latest_invoice, $subscription->cancel_at)) {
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
            if (!$refund || !isset($refund->id, $refund->latest_invoice, $refund->created)) {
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

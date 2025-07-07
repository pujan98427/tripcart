<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Enums\PaymentStatusType;
use App\Models\CustomPayment\CustomPayment;
use App\Models\Payment;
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
                $this->handleCanceled($object);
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

    protected function handleCanceled($intent)
    {
        if (!$intent || !isset($intent->id)) {
            Log::warning('handleCanceled called with invalid intent', ['intent' => $intent]);
            return;
        }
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

    protected function handleSubscriptionUpdated($subscription)
    {
        Log::info('Subscription updated', ['subscription' => $subscription]);
    }

    protected function handleSubscriptionDeleted($subscription)
    {
        Log::info('Subscription deleted', ['subscription' => $subscription]);
    }

    protected function handleSubscriptionPaused($subscription)
    {
        Log::info('Subscription paused', ['subscription' => $subscription]);
    }

    protected function handleSubscriptionResumed($subscription)
    {
        Log::info('Subscription resumed', ['subscription' => $subscription]);
    }

    protected function handleSubscriptionScheduleCanceled($subscription)
    {
        Log::info('Subscription canceled', ['subscription' => $subscription]);
    }

    protected function handleRefundUpdated($refund)
    {
        Log::info('Refund updated', ['refund' => $refund]);
    }
}

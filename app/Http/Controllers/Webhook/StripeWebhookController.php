<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\AgencySubscription;
use App\Models\CustomPayment\CustomPayment;
use App\Models\Payment;
use App\Enums\PaymentStatusType;
use App\Models\Agency;
use App\Models\UserPaymentGatewayCredential;
use Carbon\Carbon;
use Stripe\Webhook;
use Illuminate\Support\Facades\Crypt;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $webhookUrl = parse_url($request->fullUrl(), PHP_URL_HOST);
        $appUrl = parse_url(config('app.url'), PHP_URL_HOST);
        $decodedPayload = json_decode($payload, true);
        $eventType = $decodedPayload['type'] ?? null;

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

        if (!isset($handlers[$eventType])) {
            Log::error("Unsupported Stripe event type: $eventType", ['payload' => $payload]);
            return response("This Stripe event ($eventType) type is not supported.", 400);
        }

        $subscriptionEvents = [
            'customer.subscription.updated',
            'customer.subscription.deleted',
            'customer.subscription.paused',
            'customer.subscription.resumed',
            'subscription_schedule.canceled',
            'refund.updated'
        ];

        if (in_array($eventType, $subscriptionEvents)) {
            $secret = config('services.stripe.webhook_secret');
        } else {
            $secret = null;
            if ($webhookUrl !== $appUrl) {
                $parts = explode('.', $webhookUrl);
                $agency = null;
                if (count($parts) >= 2) {
                    $agency = Agency::where('domain', $parts[0])->first();
                } else {
                    $agency = Agency::where('custom_domain', 'like', "%$webhookUrl%")->first();
                }
                if ($agency) {
                    $userPaymentGatewayCredential = UserPaymentGatewayCredential::where('agency_id', $agency->id)
                        ->whereHas('paymentGatewayCredentialField', function ($query) {
                            $query->where('field_name', 'webhooksSigningSecret');
                        })->first();
                    if ($userPaymentGatewayCredential && $userPaymentGatewayCredential->value) {
                        $secret = Crypt::decryptString($userPaymentGatewayCredential->value);
                    } else {
                        Log::error('Stripe webhook signature is not configured', [
                            'agency' => $agency->title,
                            'webhook_url' => $webhookUrl,
                        ]);
                        return response('Stripe webhook signature is not configured', 400);
                    }
                } else {
                    Log::error('Stripe webhook signature verification failed', [
                        'webhook_url' => $webhookUrl,
                        'error' => 'Agency not found'
                    ]);
                    return response('Stripe webhook signature verification failed', 400);
                }
            }
        }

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

        if (isset($handlers[$type])) {
            Log::info("Stripe webhook event type received: $type, processing...", [
                'webhook_url' => $webhookUrl,
                'event' => $object
            ]);
            $this->{$handlers[$type]}($object);
            Log::info("Stripe webhook event type received: $type, processed successfully");
        } else {
            Log::info("Unhandled Stripe webhook event type received: $type, skipping...", [
                'webhook_url' => $webhookUrl,
                'event' => $object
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
     * Helper to get the latest AgencySubscription record by subscription_id and invoice.
     */
    /**
     * Retrieve the most recent AgencySubscription by Stripe subscription object or ID.
     *
     * @param  mixed  $subscription  Stripe subscription object or string ID
     * @return AgencySubscription|null
     */
    protected function getLatestAgencySubscription($subscription)
    {
        if($subscription?->id){
            return AgencySubscription::where('subscription_id', $subscription->id)
                ->orderByDesc('id')
                ->first();
        }
        return null;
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

            $agencySubscription = $this->getLatestAgencySubscription($subscription);
            if ($agencySubscription) {
                $agencySubscription->update($updateData);
            }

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

            $agencySubscription = $this->getLatestAgencySubscription($subscription);
            if ($agencySubscription) {
                $agencySubscription->update([
                    'status' => PaymentStatusType::DELETED,
                    'is_canceled' => true,
                    'expires_at' => now(),
                ]);
            }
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

            $agencySubscription = $this->getLatestAgencySubscription($subscription);
            if ($agencySubscription) {
                $agencySubscription->update([
                    'status' => PaymentStatusType::PAUSED,
                    'expires_at' => Carbon::createFromTimestamp($subscription->current_period_end),
                ]);
            }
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

            $agencySubscription = $this->getLatestAgencySubscription($subscription);
            if ($agencySubscription) {
                $agencySubscription->update([
                    'status' => PaymentStatusType::RESUMED,
                    'expires_at' => Carbon::createFromTimestamp($subscription->current_period_end),
                ]);
            }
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

            $agencySubscription = $this->getLatestAgencySubscription($subscription);
            if ($agencySubscription) {
                $agencySubscription->update([
                    'status' => PaymentStatusType::CANCELED,
                    'is_canceled' => true,
                    'expires_at' => Carbon::createFromTimestamp($subscription->cancel_at),
                ]);
            }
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

            $agencySubscription = $this->getLatestAgencySubscription($refund);
            if ($agencySubscription) {
                $agencySubscription->update([
                    'status' => PaymentStatusType::REFUNDED,
                    'is_canceled' => true,
                    'expires_at' => Carbon::createFromTimestamp($refund->created),
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Refund updated error', [
                'error' => $e->getMessage(),
                'refund' => $refund
            ]);
        }
    }
}

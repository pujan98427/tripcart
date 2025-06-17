<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Webhook;
use Stripe\PaymentIntent;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        Log::info('Received Stripe webhook request', [
            'headers' => $request->headers->all(),
            'body' => $request->getContent()
        ]);
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent(
                $payload, $sigHeader, $secret
            );
        } catch (\Exception $e) {
            Log::error('Stripe webhook signature verification failed', [
                'error' => $e->getMessage()
            ]);
            return response('Invalid signature', 400);
        }

        switch ($event->type) {
            case 'payment_intent.succeeded':
                $intent = $event->data->object;
                $this->handleSucceeded($intent);
                break;

            case 'payment_intent.processing':
                $intent = $event->data->object;
                $this->handleProcessing($intent);
                break;

            case 'payment_intent.payment_failed':
                $intent = $event->data->object;
                $this->handleFailed($intent);
                break;

            case 'checkout.session.completed':
                $session = $event->data->object;
                $this->handleCheckoutSession($session);
                break;

            default:
                Log::info('Unhandled Stripe webhook event type received', [
                    'event_type' => $event->type
                ]);
                break;
        }
        Log::info('Stripe webhook processed successfully', [
            'event_type' => $event->type
        ]);
        return response('Webhook received', 200);
    }

    protected function handleSucceeded($intent)
    {
        Log::info("Stripe PaymentIntent succeeded", [
            'payment_intent_id' => $intent->id,
            'amount' => $intent->amount,
            'currency' => $intent->currency,
            'customer' => $intent->customer ?? null
        ]);
        // Lookup payment by intent ID, update status to completed
    }

    protected function handleProcessing($intent)
    {
        Log::info("Stripe PaymentIntent is processing", [
            'payment_intent_id' => $intent->id,
            'amount' => $intent->amount,
            'currency' => $intent->currency,
            'customer' => $intent->customer ?? null
        ]);
        // Update payment status to processing
    }

    protected function handleFailed($intent)
    {
        Log::warning("Stripe PaymentIntent failed", [
            'payment_intent_id' => $intent->id,
            'amount' => $intent->amount,
            'currency' => $intent->currency,
            'customer' => $intent->customer ?? null,
            'last_payment_error' => $intent->last_payment_error->message ?? null
        ]);
        // Update payment as failed
    }

    protected function handleCheckoutSession($session)
    {
        Log::info("Stripe Checkout session completed", [
            'session_id' => $session->id,
            'customer' => $session->customer ?? null,
            'payment_intent' => $session->payment_intent ?? null
        ]);
        // Optional: cross-check session/payment status
    }
}

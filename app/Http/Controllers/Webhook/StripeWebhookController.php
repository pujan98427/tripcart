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
        Log::info('Stripe webhook received');
        Log::info($request->all());
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent(
                $payload, $sigHeader, $secret
            );
        } catch (\Exception $e) {
            Log::error('Stripe webhook error: ' . $e->getMessage());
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
                Log::info('Stripe webhook received: ' . $event->type);
                break;
        }
        Log::info('Stripe webhook received');
        return response()->json(['message' => 'Webhook received'], 200);
        return response('Webhook received', 200);
    }

    protected function handleSucceeded($intent)
    {
        Log::info("PaymentIntent succeeded: {$intent->id}");
        // Lookup payment by intent ID, update status to completed
    }

    protected function handleProcessing($intent)
    {
        Log::info("PaymentIntent processing (e.g., SEPA): {$intent->id}");
        // Update payment status to processing
    }

    protected function handleFailed($intent)
    {
        Log::warning("PaymentIntent failed: {$intent->id}");
        // Update payment as failed
    }

    protected function handleCheckoutSession($session)
    {
        Log::info("Checkout session completed: {$session->id}");
        // Optional: cross-check session/payment status
    }
}

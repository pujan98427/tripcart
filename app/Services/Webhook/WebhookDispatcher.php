<?php

namespace App\Services\Webhook;

use App\Enums\WebhookEvents;
use App\Http\Resources\API\Integrations\V1\BookingResource;
use App\Models\Webhook\Webhook;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Database\Eloquent\Model;
use App\Jobs\Webhook\WebhookJob;
use Illuminate\Support\Facades\Log;

class WebhookDispatcher
{
    public static function dispatch(int $agencyId, string $event, Model $eventable, array $payload = []): void
    {
        try {
            if (empty($payload)) {
                $payload = self::buildPayload($event, $eventable);
            }

            Log::info('WebhookDispatcher dispatch', [
                'agencyId' => $agencyId,
                'event' => $event,
                'payload' => $payload
            ]);

            // $webhooks = Webhook::with('events')
            //     ->where('agency_id', $agencyId)
            //     ->where('is_active', true)
            //     ->get();

            // foreach ($webhooks as $webhook) {
            //     // Apply rate limiting per webhook/agency
            //     if (!RateLimiter::attempt(
            //         "webhook:{$webhook->agency_id}",
            //         config('webhooks.rate_limit', 60),
            //         function () {}
            //     )) {
            //         continue; // Skip if rate limit is exceeded
            //     }

            //     if ($webhook->events->where('event', $event)->isNotEmpty()) {
            //         WebhookJob::dispatch($webhook, $event, $payload);
            //     }
            // }
        } catch (\Throwable $e) {
            Log::error('WebhookDispatcher dispatch error: ' . $e->getMessage(), ['exception' => $e]);
        }
    }

    protected static function buildPayload(string $event, Model $eventable): array
    {
        if (in_array($event, [
            WebhookEvents::BOOKING_CREATED->value,
            WebhookEvents::BOOKING_UPDATED->value
        ])) {
            return self::buildBookingPayload($event, $eventable);
        }

        // Add more event types here as needed

        return [];
    }

    protected static function buildBookingPayload(string $event, Model $eventable): array
    {
        $eventable->loadMissing([
            'travellers:id,booking_id,full_name,email,phone,dob,nationality',
            'trip:id,type,name',
            'payments:id,booking_id,amount,status'
        ]);

        return (new BookingResource($eventable))->resolve();
    }
}

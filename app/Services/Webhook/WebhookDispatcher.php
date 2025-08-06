<?php

namespace App\Services\Webhook;

use App\Enums\WebhookEvents;
use App\Http\Resources\API\Integrations\V1\BookingResource;
use App\Models\Webhook\Webhook;
use App\Models\Webhook\WebhookEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Collection;

class WebhookDispatcher
{
    /**
     * Dispatch a webhook event for the given agency and eventable model.
     *
     * @param int $agencyId
     * @param string $event
     * @param Model $eventable
     * @param array $payload
     * @return void
     */
    public static function dispatch(int $agencyId, string $event, Model $eventable, array $payload = []): void
    {
        try {
            $payload = empty($payload) ? self::buildPayload($event, $eventable) : $payload;

            $webhooks = Webhook::with([
                'agency',
                'events' => function ($query) use ($event, $eventable) {
                    $query->where([
                        'status' => WebhookEvents::PENDING->value,
                        'event' => $event,
                        'eventable_id' => $eventable->id,
                        'eventable_type' => $eventable->getMorphClass(),
                    ]);
                }
            ])
                ->where('agency_id', $agencyId)
                ->where('is_active', true)
                ->get();

            foreach ($webhooks as $webhook) {
                $rateLimitKey = "webhook:{$webhook->agency_id}";
                $rateLimit = config('webhooks.rate_limit', 60);

                if (!RateLimiter::attempt($rateLimitKey, $rateLimit, function () {})) {
                    Log::warning(
                        "Webhook not dispatched due to rate limit.",
                        [
                            'agency' => $webhook->agency->title ?? 'N/A',
                            'webhook_url' => $webhook->url,
                            'event' => $event,
                        ]
                    );
                    continue;
                }

                // Create a new event if none exist, otherwise update existing ones.
                if ($webhook->events->isEmpty()) {
                    self::createWebhookEvent($webhook->id, $event, $eventable, $payload);
                } else {
                    self::updateWebhookEvents($webhook->events, $payload);
                }
            }
        } catch (\Throwable $e) {
            Log::error(
                "Failed to dispatch webhook event.",
                [
                    'agency_id' => $agencyId,
                    'event' => $event,
                    'eventable_id' => $eventable->id ?? null,
                    'error_message' => $e->getMessage(),
                    'exception' => $e,
                ]
            );
        }
    }

    /**
     * Create a webhook event record.
     *
     * @param int $webhookId
     * @param string $event
     * @param Model $eventable
     * @param array $payload
     * @return void
     */
    protected static function createWebhookEvent(int $webhookId, string $event, Model $eventable, array $payload = []): void
    {
        WebhookEvent::create([
            'webhook_id' => $webhookId,
            'event' => $event,
            'eventable_id' => $eventable->id,
            'eventable_type' => $eventable->getMorphClass(),
            'payload' => $payload,
        ]);
    }

    /**
     * Update existing webhook event records with new payload.
     *
     * @param \Illuminate\Support\Collection $webhookEvents
     * @param array $payload
     * @return void
     */
    protected static function updateWebhookEvents(Collection $webhookEvents, array $payload = []): void
    {
        foreach ($webhookEvents as $webhookEvent) {
            $webhookEvent->update([
                'payload' => $payload,
            ]);
        }
    }

    /**
     * Build the payload for the webhook event.
     *
     * @param string $event
     * @param Model $eventable
     * @return array
     */
    protected static function buildPayload(string $event, Model $eventable): array
    {
        $payload = [];

        if (in_array($event, [
            WebhookEvents::BOOKING_CREATED->value,
            WebhookEvents::BOOKING_UPDATED->value,
        ], true)) {
            $payload = self::buildBookingPayload($eventable);
        }

        $payload['event'] = $event;
        return $payload;
    }

    /**
     * Build the payload for booking-related webhook events.
     *
     * @param Model $eventable
     * @return array
     */
    protected static function buildBookingPayload(Model $eventable): array
    {
        $eventable->loadMissing([
            'travellers:id,booking_id,full_name,email,phone,dob,nationality',
            'trip:id,type,name',
            'payments:id,booking_id,amount,status',
        ]);

        return (new BookingResource($eventable))->resolve();
    }
}

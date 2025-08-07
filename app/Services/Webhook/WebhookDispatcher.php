<?php

namespace App\Services\Webhook;

use App\Enums\WebhookEvents;
use App\Models\Webhook\Webhook;
use App\Models\Webhook\WebhookEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class WebhookDispatcher
{
    /**
     * Dispatch webhook events for the given webhooks, event, and eventable model.
     *
     * @param array $webhooks
     * @param string $event
     * @param Model $eventable
     * @param array $payload
     * @return void
     */
    public static function dispatch(array $webhooks = [], string $event, Model $eventable, array $payload = []): void
    {
        try {
            $payload = empty($payload) ? self::buildPayload($event, $eventable) : $payload;

            foreach ($webhooks as $webhook) {
                $rateLimitKey = "webhook:{$webhook->agency_id}";
                $rateLimit = config('webhooks.rate_limit', 60);

                if (!RateLimiter::attempt($rateLimitKey, $rateLimit, function () {})) {
                    Log::warning(
                        'Webhook not dispatched due to rate limit.',
                        [
                            'agency'      => $webhook->agency->title ?? 'N/A',
                            'webhook_url' => $webhook->url,
                            'event'       => $event,
                        ]
                    );
                    continue;
                }

                // If no events exist for this webhook, create one; otherwise, update existing events.
                if ($webhook->events->isEmpty()) {
                    self::createWebhookEvent($webhook, $event, $eventable, $payload);
                } else {
                    self::updateWebhookEvents($webhook->events, $payload);
                }
            }
        } catch (\Throwable $e) {
            Log::error(
                'Failed to dispatch webhook event.',
                [
                    'event'         => $event,
                    'eventable_id'  => $eventable->id ?? null,
                    'error_message' => $e->getMessage(),
                    'exception'     => $e,
                ]
            );
        }
    }

    /**
     * Create a webhook event record.
     *
     * @param Webhook $webhook
     * @param string $event
     * @param Model $eventable
     * @param array $payload
     * @return void
     */
    protected static function createWebhookEvent(Webhook $webhook, string $event, Model $eventable, array $payload = []): void
    {
        WebhookEvent::create([
            'agency_id'      => $webhook->agency_id,
            'webhook_id'     => $webhook->id,
            'event'          => $event,
            'eventable_id'   => $eventable->id,
            'eventable_type' => $eventable->getMorphClass(),
            'payload'        => $payload,
        ]);
    }

    /**
     * Update existing webhook event records with new payload.
     *
     * @param Collection $webhookEvents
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
        return [
            'event' => $event,
            // Optionally, add more eventable data here if needed in the future.
        ];
    }
}

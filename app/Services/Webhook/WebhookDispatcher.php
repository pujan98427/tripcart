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
    /**
     * Dispatches a webhook event for the given agency and eventable model.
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
            $webhooks = Webhook::with(['agency', 'events'])
                ->where('agency_id', $agencyId)
                ->where('is_active', true)
                ->get();

            foreach ($webhooks as $webhook) {
                $rateLimitKey = "webhook:{$webhook->agency_id}";
                $rateLimit = config('webhooks.rate_limit', 60);

                if (!RateLimiter::attempt($rateLimitKey, $rateLimit, function () {})) {
                    Log::warning("Webhook not dispatched due to rate limit. Agency: {$webhook->agency->title}, Webhook URL: {$webhook->url}, Event: {$event}");
                    continue;
                }

                if ($webhook->events->where('event', $event)->isNotEmpty()) {
                    // WebhookJob::dispatch($webhook, $event, $payload);
                }
            }
        } catch (\Throwable $e) {
            Log::error('Failed to dispatch webhook event for agency: ' . $agencyId . ' and event: ' . $event, [
                'error_message' => $e->getMessage(),
                'eventable_id' => $eventable->id ?? null,
                'exception' => $e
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
            WebhookEvents::BOOKING_UPDATED->value
        ])) {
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
            'payments:id,booking_id,amount,status'
        ]);

        return (new BookingResource($eventable))->resolve();
    }
}

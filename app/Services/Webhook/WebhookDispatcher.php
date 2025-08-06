<?php

namespace App\Services\Webhook;

use App\Models\Webhook\Webhook;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Database\Eloquent\Model;
use App\Jobs\Webhook\WebhookJob;
use Illuminate\Support\Facades\Log;

class WebhookDispatcher
{
    public static function dispatch(int $agencyId, string $event, Model $eventable, array $payload): void
    {
        try {
            Log::info('WebhookDispatcher dispatch', ['agencyId' => $agencyId, 'event' => $event, 'eventable' => $eventable, 'payload' => $payload]);
            // $webhooks = Webhook::with('events')
            //     ->where('agency_id', $agencyId)
            //     ->where('is_active', true)
            //     ->get();

            // foreach ($webhooks as $webhook) {
            //     if (!RateLimiter::hit("webhook:{$webhook->agency_id}", config('webhooks.rate_limit'))) {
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
}

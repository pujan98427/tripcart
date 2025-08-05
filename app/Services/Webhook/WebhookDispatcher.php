<?php

namespace App\Services\Webhook;

use App\Models\Webhook\Webhook;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Database\Eloquent\Model;
use App\Jobs\Webhook\WebhookJob;

class WebhookDispatcher
{
    public static function dispatch(string $event, Model $eventable, array $payload): void
    {
        $agencyId = $eventable->agency_id ?? null;

        $webhooks = Webhook::with('events')
            ->where('agency_id', $agencyId)
            ->where('is_active', true)
            ->get();

        foreach ($webhooks as $webhook) {
            if (!RateLimiter::hit("webhook:{$webhook->agency_id}", config('webhooks.rate_limit'))) {
                continue; // Skip if rate limit is exceeded
            }

            if ($webhook->events->where('event', $event)->isNotEmpty()) {
                WebhookJob::dispatch($webhook, $event, $payload);
            }
        }
    }
}

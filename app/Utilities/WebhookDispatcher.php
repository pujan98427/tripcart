<?php

use App\Jobs\Webhooks\DispatchWebhookJob;
use App\Models\Webhooks\Webhook;
use Illuminate\Support\Str;

if (! function_exists('dispatch_webhook_event')) {
    function dispatch_webhook_event(string $event, array $payload): void
    {
        $eventId = Str::uuid()->toString();
        $timestamp = now()->toIso8601String();

        $finalPayload = [
            'event' => $event,
            'event_id' => $eventId,
            'timestamp' => $timestamp,
            'data' => $payload
        ];

        Webhook::whereJsonContains('events', $event)
            ->where('is_active', true)
            ->with('accessCredential')
            ->get()
            ->each(function ($webhook) use ($event, $finalPayload) {
                DispatchWebhookJob::dispatch($webhook, $finalPayload, $event);
            });
    }
}


if (! function_exists('allowed_webhook_events')) {
    function allowed_webhook_events(): array
    {
        return collect(config('webhooks.allowed_events'))
            ->flatMap(function ($eventGroup) {
                return collect($eventGroup['events'])->pluck('event');
            })
            ->values()
            ->toArray();
    }
}
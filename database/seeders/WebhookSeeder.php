<?php

namespace Database\Seeders;

use App\Enums\WebhookEvents;
use App\Models\Webhook\Webhook;
use App\Models\Agency;
use Illuminate\Database\Seeder;

class WebhookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $allowedEventsConfig = config('webhooks.allowed_events', []);
        if (empty($allowedEventsConfig)) {
            $this->command?->warn('No allowed webhook events found in config.');
            return;
        }

        // Build a flat array of all event keys (e.g. booking.created, payment.updated, etc.)
        $allEvents = collect($allowedEventsConfig)
            ->flatMap(function ($category) {
                return collect($category['events'] ?? [])
                    ->pluck('event')
                    ->map(fn($event) => $event);
            })
            ->values()
            ->toArray();

        // Seed a webhook for each agency, similar to AccessCredentialSeeder
        Agency::query()->each(function ($agency) use ($allEvents) {
            $webhook = Webhook::firstOrCreate(
                [
                    'agency_id' => $agency->id,
                    'url' => 'https://example-crm.com/webhook-receiver',
                ],
                [
                    'access_type' => $allEvents,
                    'is_active' => true,
                    'error_count' => 0,
                ]
            );

            foreach ($allEvents as $event) {
                $webhook->events()->firstOrCreate([
                    'event' => $event,
                    'eventable_id' => $agency->id,
                    'eventable_type' => Agency::class,
                    'status' => WebhookEvents::PENDING->value,
                    'payload' => [],
                ]);
            }

            $this->command?->info("Webhook and events seeded for agency: {$agency->title}");
        });
    }
}

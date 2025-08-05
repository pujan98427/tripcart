<?php

namespace Database\Seeders;

use App\Models\Webhook\Webhook;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WebhookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $webhook = Webhook::create([
            'agency_id' => 1,
            'url' => 'https://example-crm.com/webhook-receiver',
            'is_active' => true,
            'error_count' => 0,
        ]);

        $events = [
            'booking.created',
            'booking.updated',
            'customer.created',
            'payment.completed',
        ];

        foreach ($events as $event) {
            $webhook->events()->create([
                'event' => $event,
                'eventable_id' => 1,
                'eventable_type' => \App\Models\Booking::class,
            ]);
        }
    }
}

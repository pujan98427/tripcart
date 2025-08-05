<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Supported Webhook Events
    |--------------------------------------------------------------------------
    |
    | List of all supported events that can trigger webhooks.
    |
    */
    'allowed_events' => [
        'booking' => [
            'title' => 'Booking Events',
            'events' => [
                ['title' => 'Booking Created', 'event' => 'booking.created'],
                ['title' => 'Booking Updated', 'event' => 'booking.updated'],
            ],
        ],
        'customer' => [
            'title' => 'Customer Events',
            'events' => [
                ['title' => 'Customer Created', 'event' => 'customer.created'],
                ['title' => 'Customer Updated', 'event' => 'customer.updated'],
            ],
        ],
        'payment' => [
            'title' => 'Payment Events',
            'events' => [
                ['title' => 'Payment Created', 'event' => 'payment.created'],
                ['title' => 'Payment Updated', 'event' => 'payment.updated'],
                ['title' => 'Payment Cancelled', 'event' => 'payment.cancelled'],
                ['title' => 'Payment Completed', 'event' => 'payment.completed'],
            ],
        ],
        'form' => [
            'title' => 'Form Events',
            'events' => [
                ['title' => 'Form Submitted', 'event' => 'form.submitted'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Retry Configuration
    |--------------------------------------------------------------------------
    |
    | Max number of retries before webhook is disabled.
    |
    */
    'max_retries' => env('WEBHOOK_MAX_RETRIES', 10),

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Maximum number of webhook dispatch requests allowed per hour per agency.
    |
    */
    'rate_limit' => env('WEBHOOK_RATE_LIMIT', 1000),

    /*
    |--------------------------------------------------------------------------
    | Signature Secret (Optional)
    |--------------------------------------------------------------------------
    |
    | If you want to sign requests with a secret key (HMAC), define it here.
    |
    */
    'signature_secret' => env('WEBHOOK_SIGNATURE_SECRET', 'default_secret'),

    /*
    |--------------------------------------------------------------------------
    | Email Notifications
    |--------------------------------------------------------------------------
    |
    | Notify customers on webhook failures.
    |
    */
    'notify_on_failure' => env('WEBHOOK_NOTIFY_ON_FAILURE', true),
    'notification_email_field' => env('WEBHOOK_NOTIFICATION_EMAIL_FIELD', 'email'), // from agencies table or related

    /*
    |--------------------------------------------------------------------------
    | Error Email
    |--------------------------------------------------------------------------
    |
    | Email address to send notifications on webhook failures.
    |
    */
    'error_email' => env('WEBHOOK_ERROR_EMAIL', 'support@tripcart.com'),
];
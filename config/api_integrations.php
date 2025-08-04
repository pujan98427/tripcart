<?php

/**
 * Private API configuration for access control and credential management.
 *
 * Adjust these settings to fit your security and operational requirements.
 */

return [
    // Maximum length (in characters) for generated API keys
    'max_api_key_length'    => env('API_MAX_KEY_LENGTH', 32),

    // Maximum length (in characters) for generated API secrets
    'max_api_secret_length' => env('API_MAX_SECRET_LENGTH', 32),

    // Maximum number of API keys allowed per agency
    'max_api_keys'          => env('API_MAX_KEYS', 10),

    // Throttling rules for API usage per key
    'throttle' => [
        'max_requests_per_minute' => env('API_MAX_REQUESTS_PER_MINUTE', 60),
        'max_requests_per_hour'   => env('API_MAX_REQUESTS_PER_HOUR', 3600),
        'max_requests_per_day'    => env('API_MAX_REQUESTS_PER_DAY', 72000)
    ],

    // Available access types for API credentials, grouped by resource
    'access_type_lists' => [
        'booking' => [
            'title' => 'Booking Access',
            'events' => [
                [
                    'title' => 'View a single booking',
                    'event' => 'booking.view_one',
                ],
                [
                    'title' => 'View all bookings',
                    'event' => 'booking.view_all',
                ],
            ],
        ],
        'customer' => [
            'title' => 'Customer Access',
            'events' => [
                [
                    'title' => 'View a single customer',
                    'event' => 'customer.view_one',
                ],
                [
                    'title' => 'View all customers',
                    'event' => 'customer.view_all',
                ],
            ],
        ],
        'enquiry_form' => [
            'title' => 'Enquiry Form Access',
            'events' => [
                [
                    'title' => 'View a single enquiry form',
                    'event' => 'enquiry_form.view_one',
                ],
                [
                    'title' => 'View enquiry form submissions',
                    'event' => 'enquiry_form.view_submissions',
                ],
                [
                    'title' => 'View all enquiry forms',
                    'event' => 'enquiry_form.view_all',
                ],
            ],
        ],
        'tours' => [
            'title' => 'Tour Access',
            'events' => [
                [
                    'title' => 'View a single tour',
                    'event' => 'tour.view_one',
                ],
                [
                    'title' => 'View all tours',
                    'event' => 'tour.view_all',
                ],
            ],
        ],
        'payments' => [
            'title' => 'Payment Access',
            'events' => [
                [
                    'title' => 'View a single payment',
                    'event' => 'payment.view_one',
                ],
                [
                    'title' => 'View all payments',
                    'event' => 'payment.view_all',
                ],
            ],
        ],
    ],
];
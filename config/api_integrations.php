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
    'max_api_keys'          => env('API_MAX_KEYS', 5),

    // Throttling rules for API usage per key
    'throttle' => [
        'max_requests_per_minute' => env('API_MAX_REQUESTS_PER_MINUTE', 60),
        'max_requests_per_hour'   => env('API_MAX_REQUESTS_PER_HOUR', 3600),
        'max_requests_per_day'    => env('API_MAX_REQUESTS_PER_DAY', 72000)
    ],

    // Available access types for API credentials, grouped by resource
    'access_type_lists' => [
        'booking' => [
            'title' => 'Booking',
            'events' => [
                [
                    'title' => 'Get Booking',
                    'event' => 'booking.view_one',
                ],
                [
                    'title' => 'List Bookings',
                    'event' => 'booking.view_all',
                ],
            ],
        ],
        'customer' => [
            'title' => 'Customers',
            'events' => [
                [
                    'title' => 'Get Customer',
                    'event' => 'customer.view_one',
                ],
                [
                    'title' => 'List Customers',
                    'event' => 'customer.view_all',
                ],
            ],
        ],
        'enquiry_form' => [
            'title' => 'Inquiry Form',
            'events' => [
                [
                    'title' => ' Get Forms',
                    'event' => 'enquiry_form.view_one',
                ],
                [
                    'title' => 'List Form Submissions',
                    'event' => 'enquiry_form.view_all',
                ],
            ],
        ],
        'tours' => [
            'title' => 'Tour',
            'events' => [
                [
                    'title' => 'Get Tour',
                    'event' => 'tour.view_one',
                ],
                [
                    'title' => 'List Tours',
                    'event' => 'tour.view_all',
                ],
            ],
        ],
        'payments' => [
            'title' => 'Payments',
            'events' => [
                [
                    'title' => 'Get Payment',
                    'event' => 'payment.view_one',
                ],
                [
                    'title' => 'List Payments',
                    'event' => 'payment.view_all',
                ],
            ],
        ],
    ],
];
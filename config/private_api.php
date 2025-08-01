<?php

/**
 * Private API configuration for access control and credential management.
 *
 * Adjust these settings to fit your security and operational requirements.
 */

return [
    // Maximum length (in characters) for generated API keys
    'max_api_key_length'    => env('PRIVATE_API_MAX_KEY_LENGTH', 32),

    // Maximum length (in characters) for generated API secrets
    'max_api_secret_length' => env('PRIVATE_API_MAX_SECRET_LENGTH', 32),

    // Maximum number of API keys allowed per agency
    'max_api_keys'          => env('PRIVATE_API_MAX_KEYS', 10),

    // Throttling rules for API usage per key
    'throttle' => [
        'max_requests_per_minute' => env('PRIVATE_API_MAX_REQUESTS_PER_MINUTE', 60),
        'max_requests_per_hour'   => env('PRIVATE_API_MAX_REQUESTS_PER_HOUR', 3600),
        'max_requests_per_day'    => env('PRIVATE_API_MAX_REQUESTS_PER_DAY', 72000),
        'decay_seconds'           => env('PRIVATE_API_THROTTLE_DECAY_SECONDS', 60),
    ],

    // Available access types for API credentials, grouped by resource
    'access_type_lists' => [
        'customers' => [
            'single' => 'View individual customer details',
            'list'   => 'View list of customers',
        ],
        'bookings' => [
            'single' => 'View individual booking details',
            'list'   => 'View list of bookings',
        ],
        'enquiry_forms' => [
            'single'           => 'View individual enquiry form details',
            'list_submissions' => 'View submissions for enquiry forms',
            'list_forms'       => 'View list of enquiry forms',
        ],
        'tours' => [
            'single' => 'View individual tour details',
            'list'   => 'View list of tours',
        ],
        'payments' => [
            'single' => 'View individual payment details',
            'list'   => 'View list of payments',
        ],
    ],
];
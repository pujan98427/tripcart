<?php

/**
 * Configuration for Private API access and credential management.
 * 
 * This file defines limits and available access types for API credentials.
 * Adjust these values as needed to fit your security and business requirements.
 */

return [
    // Maximum allowed length for API keys (characters)
    'max_api_key_length' => env('PRIVATE_API_MAX_KEY_LENGTH', 32),

    // Maximum allowed length for API secrets (characters)
    'max_api_secret_length' => env('PRIVATE_API_MAX_SECRET_LENGTH', 32),

    // Maximum number of API keys that can be generated per agency
    'max_api_keys' => env('PRIVATE_API_MAX_KEYS', 10),

    // Maximum number of API requests allowed per hour per key
    'max_requests_per_hour' => env('PRIVATE_API_MAX_REQUESTS_PER_HOUR', 1000),

    // List of available access types and their descriptions for API credentials
    'access_type_lists' => [
        'customers' => [
            'single' => 'Individual customer details',
            'list'   => 'List of customers',
        ],
        'bookings' => [
            'single' => 'Individual booking details',
            'list'   => 'List of bookings',
        ],
        'enquiry_forms' => [
            'single'          => 'Individual enquiry form details',
            'list_submissions'=> 'Submissions for enquiry forms',
            'list_forms'      => 'List of enquiry forms',
        ],
        'tours' => [
            'single' => 'Individual tour details',
            'list'   => 'List of tours',
        ],
        'payments' => [
            'single' => 'Individual payment details',
            'list'   => 'List of payments',
        ],
    ],
];
<?php

return [
    /**
     * Application security code or signature to encrypt the data
     */
    'signature' => env('VITE_TRAVEL_SASS_SIGNATURE', 'hsYhHvdHHbd'),

    /**
     * Cache system
     */
    'max_cache_timing' => 7 * 24 * 60 * 60,
    'cache_timing' => 1 * 24 * 60 * 60,

    /**
     * Subdomain domain
     */
    'subdomain_url' => env('SUBDOMAIN_URL', 'localhost:8000'),

    /**
     * Search page per item count
     */
    'search_per_page' => env('SEARCH_PER_PAGE', 9),

    /**
     * Local route subdomain or sub-domain usage
     */
    'use_local_subdomain' => (bool) env('LOCAL_SUBDOMAIN_SETUP', false),

    /**
     * Subdomain hosting url
     */
    'subdomain_hosting_url' => env('HOSTING_DOMAIN', 'localhost:8000'),
    /**
     * URL of pdf generator microservice
     */
    'pdf_generator_url' => env('HTML_TO_PDF_API_URL'),

    /**
     * API key of pdf generator microservice
     */
    'pdf_generator_key' => env('HTML_TO_PDF_API_KEY'),

    /**
     * Brevo API Key
     */
    'brevo_api_key' => env('BREVO_API'),

    /**
     * Trip cart user list id
     */
    'trip_cart_user_list_id' => env('TRIP_CART_USER_LIST_ID'),

    /**
     * Trip cart user expired days
     */
    'trip_cart_user_expired_days' => env('TRIP_CART_USER_EXPIRED_DAYS',30),

    /*
    * URLs
    */
    'support_email' => env('SUPPORT_EMAIL', 'support@tripcart.com'),
    'feedback_url' => env('FEEDBACK_URL', 'https://feedback.tripcart.com'),
    /**
     * Cloudflare Credentials
     */
    'cloudflare' => [
        'purge'=>[
            'url' => env('CLOUDFLARE_PURGE_URL',''),
            'email' => env('CLOUDFLARE_PURGE_EMAIL',''),
            'key' => env('CLOUDFLARE_PURGE_KEY',''),
            'token' => env('CLOUDFLARE_PURGE_TOKEN','')
        ],

        "email" => env('CLOUDFLARE_EMAIL',''),
        "account_id" => env('CLOUDFLARE_ACCOUNT_ID',''),
        "auth_token" => env('CLOUDFLARE_AUTH_TOKEN',''),
        "global_api_key" => env('CLOUDFLARE_GLOBAL_API_KEY',''),
    ],
    'default_password' => 'J3V1@gB&!Sf4h2hjMwzYK',
    /**
     * Encryption
     */
    'encryption' => [
        'key' => env('ENCRYPTION_KEY','my_secret_key'),
        'iv' => env('ENCRYPTION_IV','1234567890123456'),
    ],
];

<?php

return [
    /**
     * Application name
     */
    'server_ip' => env('SERVER_IP', ''),
    'zone_id' => env('ZONE_ID', ''),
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
     * Tripcart user list id
     */
    'trip_cart_user_list_id' => env('TRIP_CART_USER_LIST_ID'),

    /**
     * Tripcart usages notification percentage
     */
    'notify_on_email_usages_percentage' => env('NOTIFY_ON_EMAIL_USAGES_PERCENTAGE', 95),
    'notify_on_storage_usages_percentage' => env('NOTIFY_ON_STORAGE_USAGES_PERCENTAGE', 95),
    'notify_on_team_usages_percentage' => env('NOTIFY_ON_TEAM_USAGES_PERCENTAGE', 95),
    /**
     * Tripcart access controlling
     */
    'allow_basic_plan_to_trial_access' => env('ALLOW_BASIC_PLAN_TO_TRIAL_ACCESS', false),
    'allowed_email_notifications_size_to_trial_access' => env('ALLOWED_EMAIL_NOTIFICATIONS_SIZE_TO_TRIAL_ACCESS', 1000),
    'allowed_team_members_size_to_trial_access' => env('ALLOWED_TEAM_MEMBERS_SIZE_TO_TRIAL_ACCESS', 3),
    'allowed_files_storage_size_to_trial_access' => env('ALLOWED_FILES_STORAGE_SIZE_TO_TRIAL_ACCESS', 10),
    'allowed_deposit_payment_size_to_trial_access' => env('ALLOWED_DEPOSIT_PAYMENT_SIZE_TO_TRIAL_ACCESS', 1),
    'allowed_accommodation_size_to_trial_access' => env('ALLOWED_ACCOMMODATION_SIZE_TO_TRIAL_ACCESS', 1),
    'allowed_booking_fee_size_to_trial_access' => env('ALLOWED_BOOKING_FEE_SIZE_TO_TRIAL_ACCESS', 1),
    'allowed_discount_coupon_trial_access' => env('ALLOWED_DISCOUNT_COUPON_TRAIL_ACCESS', 1),
    'allowed_custom_payment_trial_access' => env('ALLOWED_CUSTOM_PAYMENT_TRAIL_ACCESS', 1),
    'allowed_custom_booking_link_trial_access' => env('ALLOWED_CUSTOM_BOOKING_LINK_TRAIL_ACCESS', 1),
    'allowed_white_label_trial_access' => env('ALLOWED_WHITE_LABEL_TRIAL_ACCESS', false),
    'allowed_access_credentials_trial_access' => env('ALLOWED_ACCESS_CREDENTIALS_TRIAL_ACCESS', false),
    'allowed_webhooks_trial_access' => env('ALLOWED_WEBHOOKS_TRIAL_ACCESS', false),
    'allowed_travel_insurance_trial_access' => env('ALLOWED_TRAVEL_INSURANCE_TRIAL_ACCESS', false),
    /**
     * Tripcart user expired days
     */
    'trip_cart_user_expired_days' => env('TRIP_CART_USER_EXPIRED_DAYS', 30),
    'website_deletion_days_after_trial_expired' => env('WEBSITE_DELETION_DAYS_AFTER_TRIAL_EXPIRED', 30),

    /*
    * URLs
    */
    'notification_email' => env('NOTIFICATION_EMAIL', 'notifications@tripcart.com'),
    'support_email' => env('SUPPORT_EMAIL', 'support@tripcart.com'),
    'feedback_url' => env('FEEDBACK_URL', 'https://tripcart.com/feedback'),
    /**
     * Cloudflare Credentials
     */
    'cloudflare' => [
        "email" => env('CLOUDFLARE_EMAIL', ''),
        "account_id" => env('CLOUDFLARE_ACCOUNT_ID', ''),
        "auth_token" => env('CLOUDFLARE_AUTH_TOKEN', ''),
        "global_api_key" => env('CLOUDFLARE_GLOBAL_API_KEY', ''),
    ],
    'default_password' => 'J3V1@gB&!Sf4h2hjMwzYK',
    /**
     * Encryption
     */
    'encryption' => [
        'key' => env('ENCRYPTION_KEY', 'my_secret_key'),
        'iv' => env('ENCRYPTION_IV', '1234567890123456'),
    ],
    /**
     *     Secondary Mail SMTP Config
     */
    'secondary_smtp_config' => [
        'transport' => env('SECONDARY_MAIL_MAILER', 'smtp'),
        'host' => env('SECONDARY_MAIL_HOST', 'smtp.maileroo.com'),
        'port' => env('SECONDARY_MAIL_PORT', '587'),
        'encryption' => env('SECONDARY_MAIL_ENCRYPTION', 'tls'),
        'username' => env('SECONDARY_MAIL_USERNAME', 'notifications@ontripcart.com'),
        'password' => env('SECONDARY_MAIL_PASSWORD', '54b690df89e35fd360bbdde1'),
        'from_address' => env('SECONDARY_MAIL_FROM_ADDRESS', 'notifications@ontripcart.com'),
    ],
    /**
     *     Google Tag Manager
     */
    'gtm' => [
        'id' => env('GTM_ID'),
    ],
    /**
     * Log viewer
     */
    'log_accessing_emails' => [
        'alokcdhy@gmail.com',
        'alok.codewing@gmail.com',
        'bibek.jaiswal.codewing@gmail.com',
        'krishna.codewing@gmail.com',
        'pujan.codewing@gmail.com',
        'pragati.codewing@gmail.com',
        'ashish11stha.codewing@gmail.com',
    ],
    /**
     * Cybersource Checkout URL
     */
    'cybersource_checkout_url' => env('CYBERSOURCE_CHECKOUT_URL', 'https://testsecureacceptance.cybersource.com/pay'),

    /**
     * Himalayan Bank Checkout URL
     */
    'himalayan_bank_checkout_url' => env('HIMALAYAN_BANK_CHECKOUT_URL', 'https://core.demo-paco.2c2p.com/'),
];

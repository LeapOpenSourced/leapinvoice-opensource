<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'perfex_crm' => [
        'base_url' => env('PERFEX_CRM_BASE_URL'),
        'token' => env('PERFEX_CRM_TOKEN'),
        'cron_url' => env('PERFEX_CRON_URL'),
        'invoice_currency_id' => env('PERFEX_CRM_INVOICE_CURRENCY_ID', '1'),
        'invoice_payment_modes' => env('PERFEX_CRM_INVOICE_PAYMENT_MODES', '1'),
        'payments_endpoint' => env('PERFEX_CRM_PAYMENTS_ENDPOINT', '/api/payments'),
    ],

    'claude' => [
        'key' => env('CLAUDE_KEY'),
        'model' => env('CLAUDE_MODEL', 'claude-sonnet-4-6'),

    ],

    'passport' => [
        'grant_type' => env('PASSPORT_GRANT_TYPE', 'authorization_code'),
        'client_id' => env('PASSPORT_CLIENT_ID'),
        'client_secret' => env('PASSPORT_CLIENT_SECRET'),
        'redirect_uri' => env('PASSPORT_REDIRECT_URI'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],
    'stripe' => [
        'monthly' => env('STRIPE_PRICE_MONTHLY'),
        'yearly' => env('STRIPE_PRICE_YEARLY'),
    ],

    'paddle' => [
        'enabled' => env('PADDLE_ENABLED', false),
        'environment' => env('PADDLE_ENVIRONMENT', 'sandbox'),
        'monthly_checkout_id' => env('PADDLE_MONTHLY_CHECKOUT_ID'),
        'yearly_checkout_id' => env('PADDLE_YEARLY_CHECKOUT_ID'),
    ],

    'economic' => [
        'app_secret_token' => env('ECONOMIC_APP_SECRET_TOKEN'),
        'public_token' => env('ECONOMIC_APP_PUBLIC_TOKEN'),
    ],
];

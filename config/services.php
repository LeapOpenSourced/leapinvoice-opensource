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


    'claude' => [
        'key' => env('CLAUDE_KEY'),
        'model' => env('CLAUDE_MODEL', 'claude-sonnet-4-6'),

    ],

    // OAuth server (Laravel Passport) for AI assistants (MCP) and the API.
    // Off until set up: OAUTH_SERVER_ENABLED=true and `php artisan passport:keys`.
    'passport' => [
        'enabled' => (bool) env('OAUTH_SERVER_ENABLED', false),
        'grant_type' => env('PASSPORT_GRANT_TYPE', 'authorization_code'),
        'client_id' => env('PASSPORT_CLIENT_ID'),
        'client_secret' => env('PASSPORT_CLIENT_SECRET'),
        'redirect_uri' => env('PASSPORT_REDIRECT_URI'),
    ],

    // "Sign in with Google". Off until set up: GOOGLE_LOGIN_ENABLED=true plus
    // the client ID and secret from Google Cloud Console.
    'google' => [
        'enabled' => (bool) env('GOOGLE_LOGIN_ENABLED', false),
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],
    'economic' => [
        'app_secret_token' => env('ECONOMIC_APP_SECRET_TOKEN'),
        'public_token' => env('ECONOMIC_APP_PUBLIC_TOKEN'),
    ],
];

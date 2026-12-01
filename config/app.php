<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application, which will be used when the
    | framework needs to place the application's name in a notification or
    | other UI elements where an application name needs to be displayed.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    // Legacy Perfex CRM backend (hosted product only; being replaced by local tables).
    'perfex' => [
        'url' => env('PERFEX_URL'),
        'api_key' => env('PERFEX_API_KEY'),
        'client_id' => env('PERFEX_CLIENT_ID'),
        'admin_api_key' => env('PERFEX_ADMIN_API_KEY'),
        'db' => env('PERFEX_DB'),
        'user' => env('PERFEX_USER'),
        'host' => env('PERFEX_HOST'),
        'password' => env('PERFEX_PASSWORD'),
        'port' => env('PERFEX_PORT'),
        'token' => env('PERFEX_CRM_TOKEN'),
    ],

    /*
    | Optional transactional email trigger API (e.g. a marketing-automation
    | service that renders templates). Leave the URLs empty to disable; the
    | verification and password reset emails then use Laravel's own mailer.
    */
    'email_trigger' => [
        'api_url' => env('EMAIL_TRIGGER_API_URL'),
        'api_key' => env('EMAIL_TRIGGER_API_KEY'),
    ],

    'email_trigger_reminder' => [
        'api_url' => env('EMAIL_TRIGGER_API_PAYMENT_REMINDER_URL'),
        'api_key' => env('EMAIL_TRIGGER_API_KEY_Re', env('EMAIL_TRIGGER_API_KEY')),
    ],

    'email_trigger_paid' => [
        'api_url' => env('EMAIL_TRIGGER_API_PAID_URL'),
        'api_key' => env('EMAIL_TRIGGER_API_KEY'),
    ],

    'email_trigger_overdue' => [
        'api_url' => env('EMAIL_TRIGGER_API_OVERDUE_URL'),
        'api_key' => env('EMAIL_TRIGGER_API_KEY'),
    ],

    'email_trigger_verification' => [
        'api_url' => env('EMAIL_TRIGGER_VERIFICATION_URL'),
        'api_key' => env('EMAIL_TRIGGER_API_KEY'),
    ],

    'email_trigger_password_reset' => [
        'api_url' => env('EMAIL_TRIGGER_PASSWORD_RESET_URL', env('EMAIL_TRIGGER_VERIFICATION_URL')),
        'api_key' => env('EMAIL_TRIGGER_API_KEY'),
    ],

    'currency' => [
        'url' => env('CURRENCY_API_URL', 'https://api.freecurrencyapi.com/v1/latest'),
        'api_key' => env('CURRENCY_API_KEY'),

        // Must end with "/"; the base currency code is appended (exchangerate-api.com v6 format).
        'new_url' => env('CURRENCY_NEW_API_URL'),
    ],

    'deploy' => [
        'url' => env('DEPLOY_API_URL'),
    ],

    // Optional analytics; nothing is loaded when these are empty.
    'analytics' => [
        'google_id' => env('GOOGLE_ANALYTICS_ID'),
        'meta_pixel_id' => env('META_PIXEL_ID'),
        'google_site_verification' => env('GOOGLE_SITE_VERIFICATION'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | This value determines the "environment" your application is currently
    | running in. This may determine how you prefer to configure various
    | services the application utilizes. Set this in your ".env" file.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When your application is in debug mode, detailed error messages with
    | stack traces will be shown on every error that occurs within your
    | application. If disabled, a simple generic error page is shown.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | This URL is used by the console to properly generate URLs when using
    | the Artisan command line tool. You should set this to the root of
    | the application so that it's available within Artisan commands.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default timezone for your application, which
    | will be used by the PHP date and date-time functions. The timezone
    | is set to "UTC" by default as it is suitable for most use cases.
    |
    */

    'timezone' => 'UTC',

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | The application locale determines the default locale that will be used
    | by Laravel's translation / localization methods. This option can be
    | set to any locale for which you plan to have translation strings.
    |
    */

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | This key is utilized by Laravel's encryption services and should be set
    | to a random, 32 character string to ensure that all encrypted values
    | are secure. You should do this prior to deploying the application.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Maintenance Mode Driver
    |--------------------------------------------------------------------------
    |
    | These configuration options determine the driver used to determine and
    | manage Laravel's "maintenance mode" status. The "cache" driver will
    | allow maintenance mode to be controlled across multiple machines.
    |
    | Supported drivers: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];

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

    'software_name' => env('APP_NAME', 'Laravel'),
    'url' => env('NAV_URL', 'https://api-test.onlineszamla.nav.gov.hu/invoiceService/v3'),
    'login' => env('NAV_LOGIN', ''),
    'password' => env('NAV_PASSWORD', ''),
    'tax' => env('NAV_TAX', ''),
    'sign' => env('NAV_SIGN_KEY', ''),
    'exchange' => env('NAV_EX_KEY', ''),

    'software_id' => env('SOFTWARE_ID', ''),
    'software_operation' => env('SOFTWARE_OPERATION', ''),

    'software_main_version' => env('SOFTWARE_MAIN_VERSION', ''),
    'software_dev_name' => env('SOFTWARE_DEV_NAME', ''),
    'software_dev_contact' => env('SOFTWARE_DEV_CONTACT', ''),
    'software_dev_country' => env('SOFTWARE_DEV_COUNTRY', ''),
    'software_dev_tax' => env('SOFTWARE_DEV_TAX', ''),

];

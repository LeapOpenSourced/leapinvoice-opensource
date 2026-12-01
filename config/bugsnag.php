<?php

return [

    'api_key' => env('BUGSNAG_API_KEY', ''),

    'app_version' => env('BUGSNAG_APP_VERSION'),

    'release_stage' => env('BUGSNAG_RELEASE_STAGE', env('APP_ENV')),

    'notify_release_stages' => explode(',', env('BUGSNAG_NOTIFY_RELEASE_STAGES', 'production')),

    'send_code' => true,

];

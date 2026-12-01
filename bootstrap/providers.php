<?php

use App\Providers\AppServiceProvider;
use App\Providers\DesktopServiceProvider;
use Bugsnag\BugsnagLaravel\BugsnagServiceProvider;
use Laravel\Passport\PassportServiceProvider;

return [
    PassportServiceProvider::class,
    AppServiceProvider::class,
    DesktopServiceProvider::class,
    BugsnagServiceProvider::class,

];

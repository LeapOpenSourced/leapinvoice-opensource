<?php

use App\Providers\AppServiceProvider;
use Bugsnag\BugsnagLaravel\BugsnagServiceProvider;
use Laravel\Passport\PassportServiceProvider;

return [
    PassportServiceProvider::class,
    AppServiceProvider::class,
    BugsnagServiceProvider::class,

];

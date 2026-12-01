<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('app:get-daily-rates')->dailyAt('2:00');

Schedule::command('app:reset-parsing-limit')->everyFiveMinutes();

Schedule::command('app:check-free-usage-limit')->everyFifteenMinutes();

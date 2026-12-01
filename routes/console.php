<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('app:get-daily-rates')->dailyAt('2:00');


<?php

use App\Console\Commands\ExpireListings;
use Illuminate\Support\Facades\Schedule;

Schedule::command(ExpireListings::class)->dailyAt('00:05');

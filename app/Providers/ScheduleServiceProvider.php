<?php

namespace App\Providers;

use App\Jobs\SyncLocationsToDatabase;
use Illuminate\Support\ServiceProvider;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Log;

class ScheduleServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $schedule = app(Schedule::class);

        $schedule->job(new SyncLocationsToDatabase())->everyMinute();

    }
}
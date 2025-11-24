<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Events\LocationUpdated;
use Carbon\Carbon;
use App\Models\User;

class SimulateUserLocations extends Command
{
    protected $signature = 'simulate:locations {total=10000}';
    protected $description = 'Simulate real-time location updates for many users';

    public function handle()
    {
        $total = $this->argument('total');

        $this->info("Fetching $total users...");

        $this->info("Starting broadcast...");

        User::chunk(500, function($usersChunk) {
            $timestamp = now()->timestamp;

            foreach ($usersChunk as $user) {
                $lat = 23.70 + rand(0, 1000)/10000;
                $lon = 90.40 + rand(0, 1000)/10000;

                broadcast(new LocationUpdated($user->id, $lat, $lon, $timestamp));
            }
        });

        $this->info("Simulation complete!");
    }
}

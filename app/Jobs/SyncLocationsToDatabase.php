<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SyncLocationsToDatabase implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $keys = Redis::keys('loc:user:*');

        $batch = [];

        foreach ($keys as $key) {
            $userId = str_replace('loc:user:', '', $key);
            $data = Redis::hgetall($key);

            if (!empty($data)) {
                $batch[] = [
                    'user_id' => $userId,
                    'lat' => $data['lat'] ?? null,
                    'lon' => $data['lon'] ?? null,
                    'updated_at' => now(),
                ];
            }
        }

        if (!empty($batch)) {
            DB::table('user_locations')->upsert(
                $batch,
                ['user_id'], 
                ['lat', 'lon', 'updated_at']
            );
        }
    }
}

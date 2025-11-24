<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Hash;

class CreateBulkUsersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $startIndex;

    public function __construct(int $startIndex)
    {
        // For example: 1, 1001, 2001, 3001 ...
        $this->startIndex = $startIndex;
    }

    public function handle()
    {
        $password = Hash::make('12345678');

        $batch = [];

        for ($i = $this->startIndex; $i < $this->startIndex + 1000; $i++) {

            $batch[] = [
                'name'       => 'User ' . $i,
                'email'      => "user{$i}@example.com",
                'password'   => $password,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // insert in smaller chunks to avoid memory overflow
            if (count($batch) >= 200) {
                User::insert($batch);
                $batch = [];
            }
        }

        // insert remaining users
        if (!empty($batch)) {
            User::insert($batch);
        }
    }
}

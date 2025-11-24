<?php

namespace Database\Seeders;

use App\Jobs\CreateBulkUsersJob;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // 10 jobs * 1000 users each = 10,000 users
        for ($start = 1; $start <= 10000; $start += 1000) {
            CreateBulkUsersJob::dispatch($start);
        }
    }
}

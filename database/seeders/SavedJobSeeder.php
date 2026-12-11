<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SavedJobSeeder extends Seeder
{
    public function run()
    {
        DB::table('saved_jobs')->insert([
            [
                'id' => 2,
                'user_id' => 1,
                'job_id' => 43,
                'created_at' => '2026-10-25 09:30:00',
                'updated_at' => '2026-10-25 09:30:00',
            ],
            [
                'id' => 5,
                'user_id' => 13,
                'job_id' => 47,
                'created_at' => '2026-11-01 07:52:20',
                'updated_at' => '2026-11-01 07:52:20',
            ],
            [
                'id' => 6,
                'user_id' => 13,
                'job_id' => 48,
                'created_at' => '2026-11-01 07:52:44',
                'updated_at' => '2026-11-01 07:52:44',
            ],
            [
                'id' => 7,
                'user_id' => 13,
                'job_id' => 46,
                'created_at' => '2026-11-01 07:52:48',
                'updated_at' => '2026-11-01 07:52:48',
            ],
            [
                'id' => 13,
                'user_id' => 1,
                'job_id' => 48,
                'created_at' => '2026-12-09 22:58:26',
                'updated_at' => '2026-12-09 22:58:26',
            ],
        ]);
    }
}

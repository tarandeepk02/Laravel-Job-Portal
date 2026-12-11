<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DatabaseSeeder extends Seeder
{
    public function run()
    {
        if (!app()->environment('local', 'testing')) {
            throw new \RuntimeException('Demo seeders are restricted to local and testing environments.');
        }
        DB::transaction(function () {
            $this->call([AdminSeeder::class, CategorySeeder::class, SettingSeeder::class, UserSeeder::class, JobSeeder::class, JobApplicationSeeder::class, SavedJobSeeder::class]);
        });
    }
}

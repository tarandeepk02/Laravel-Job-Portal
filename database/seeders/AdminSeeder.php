<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        DB::table('admins')->insert([
            [
                'id' => 1,
                'name' => 'Tarandeep Kaur',
                'email' => 'admin@codewithtaran.com',
                'password' => Hash::make('Jobportal123#'),
                'phone' => '9876543210',
                'picture' => 'admin/profile/foQpPZS1IxbBk6aOLHWvtAsmliORrqsyGduKO8d0.png',
                'utype' => 'Super',
                'created_at' => null,
                'updated_at' => '2026-10-25 23:30:33',
            ],
        ]);
    }
}

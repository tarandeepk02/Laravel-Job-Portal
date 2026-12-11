<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JobApplicationSeeder extends Seeder
{
    public function run()
    {
        DB::table('job_applications')->insert([
            [
                'id' => 1,
                'job_id' => 46,
                'user_id' => 1,
                'name' => 'test',
                'email' => 'test@gmail.com',
                'phone' => '',
                'cover_letter' => 'test',
                'resume' => 'job-resumes/VAv3X1ZbqT80gUsGaRCuvHrd0fnUhPeM9F4z9xiw.pdf',
                'status' => 'Pending',
                'created_at' => '2026-10-25 05:54:09',
                'updated_at' => '2026-10-25 05:54:09',
            ],
            [
                'id' => 2,
                'job_id' => 47,
                'user_id' => 1,
                'name' => 'test',
                'email' => 'test@gmail.com',
                'phone' => '',
                'cover_letter' => 'asdasds',
                'resume' => 'job-resumes/Xgw81Aal0PsQmwp8MaobH8k5UyPDIGUjHE0YZeVS.pdf',
                'status' => 'Pending',
                'created_at' => '2026-10-25 05:59:36',
                'updated_at' => '2026-10-25 05:59:36',
            ],
            [
                'id' => 3,
                'job_id' => 26,
                'user_id' => 1,
                'name' => 'test',
                'email' => 'test@gmail.com',
                'phone' => '9876543210',
                'cover_letter' => 'dasdasdasdas',
                'resume' => 'job-resumes/xquT44SPtV77fHkwpLMLp2uhE81mw3GH1n0cNFMv.pdf',
                'status' => 'Shortlisted',
                'created_at' => '2026-10-25 08:14:00',
                'updated_at' => '2026-12-07 23:06:55',
            ],
            [
                'id' => 4,
                'job_id' => 48,
                'user_id' => 13,
                'name' => 'Test user',
                'email' => 'testuser@gmail.com',
                'phone' => '9876543210',
                'cover_letter' => 'testkjhjg akshdgy akshdg jsidufc',
                'resume' => 'job-resumes/pGrPALGMwuJTUZPcXyRbBsTn9BpP9NlfCziyN1RQ.pdf',
                'status' => 'Pending',
                'created_at' => '2026-11-01 07:47:20',
                'updated_at' => '2026-11-01 07:47:20',
            ],
            [
                'id' => 7,
                'job_id' => 48,
                'user_id' => 1,
                'name' => 'Mike Dalzell',
                'email' => 'jobseeker@gmail.com',
                'phone' => '9876543210',
                'cover_letter' => 'test',
                'resume' => 'job-resumes/GlRP8St8aGNjYRbZVVzqGg6hgQIcYB32ohYkXVW8.pdf',
                'status' => 'Pending',
                'created_at' => '2026-12-09 23:12:53',
                'updated_at' => '2026-12-09 23:12:53',
            ],
        ]);
    }
}

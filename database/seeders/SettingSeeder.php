<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run()
    {
        DB::table('settings')->insert([
            [
                'id' => 1,
                'project_title' => 'Job Portal',
                'project_icon' => 'bi-briefcase-fill',
                'logo' => 'settings/oIEz2mf1WetF3Gjf01hW5j0Ty5goJejb7hDTYusj.png',
                'meta_title' => 'Job Portal - Find Jobs and Hire Talent',
                'meta_description' => 'Find job opportunities, apply online, and connect with employers.',
                'meta_keywords' => 'jobs, careers, job portal, recruitment, hiring',
                'contact_no' => '+1 (604) 555-1234',
                'email' => 'info@codewithtaran.com',
                'address' => 'Surrey, BC, Canada',
                'terms_conditions' => 'Welcome to our Job Portal. By using this website, you agree to follow our terms and conditions. Job seekers must provide accurate information when creating profiles and submitting applications. Employers are responsible for posting genuine job opportunities and maintaining accurate job descriptions. Users must not submit misleading, fraudulent, or inappropriate content. We reserve the right to remove job postings, suspend accounts, or restrict access when these terms are violated. We do not guarantee employment, interviews, or successful recruitment. Users should independently verify job opportunities before sharing sensitive information. Continued use of our platform indicates acceptance of these terms and any future updates.',
                'privacy_policy' => 'We respect your privacy and are committed to protecting your personal information. Our Job Portal collects details such as names, email addresses, contact numbers, resumes, and employment information to provide recruitment services. Job seekers\' application information may be shared with employers when they apply for positions. We use personal data to manage accounts, process applications, improve website functionality, and communicate important updates. We do not sell personal information to third parties. We implement reasonable security measures to protect user data, although complete security cannot be guaranteed. Users may contact us to request access, correction, or deletion of their personal information, subject to applicable laws.',
                'created_at' => null,
                'updated_at' => '2026-10-25 23:02:18',
            ],
        ]);
    }
}

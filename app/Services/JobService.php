<?php

namespace App\Services;

use App\Models\Job;
use Illuminate\Support\Str;

class JobService
{
    public function create(array $data): Job
    {
        // Generate unique slug
        $baseSlug = Str::slug($data['title']) ?: 'job';

        $slug = $baseSlug;
        $count = 1;

        while (Job::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        $data['slug'] = $slug;

        // Generate job code if empty
        if (empty($data['job_code'])) {

            do {
                $jobCode = 'JOB-' . strtoupper(Str::random(10));
            } while (Job::where('job_code', $jobCode)->exists());

            $data['job_code'] = $jobCode;
        }

        // Default values
        $data['vacancies'] = $data['vacancies'] ?? 1;
        $data['views'] = 0;

        return Job::create($data);
    }
	
	public function update(Job $job, array $data): Job
	{
		$job->update($data);
	
		return $job->refresh();
	}
}
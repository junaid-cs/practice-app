<?php

namespace Database\Seeders;

use App\Models\Application;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $applications = [
[
            'company_name' => 'Google',
            'role' => 'Frontend Developer',
            'applied_at' => '2026-08-01',
            'status' => 'applied',
            'job_url' => 'https://careers.google.com/jobs/1',
            'salary_range' => '$90k - $110k',
            'notes' => 'Applied via referral.',
        ],[
            'company_name' => 'Microsoft',
            'role' => 'Backend Developer',
            'applied_at' => '2026-08-03',
            'status' => 'applied',
            'job_url' => 'https://careers.microsoft.com/jobs/2',
            'salary_range' => '$95k - $115k',
            'notes' => 'Waiting for response.',
        ],
        [
            'company_name' => 'Amazon',
            'role' => 'Full Stack Developer',
            'applied_at' => '2026-07-20',
            'status' => 'interview',
            'job_url' => 'https://amazon.jobs/jobs/3',
            'salary_range' => '$100k - $120k',
            'notes' => 'First interview scheduled.',
        ],[
            'company_name' => 'Meta',
            'role' => 'Laravel Developer',
            'applied_at' => '2026-07-15',
            'status' => 'interview',
            'job_url' => 'https://metacareers.com/jobs/4',
            'salary_range' => '$105k - $130k',
            'notes' => 'Technical round completed, awaiting next round.',
        ],
        [
            'company_name' => 'Netflix',
            'role' => 'Software Engineer',
            'applied_at' => '2026-06-10',
            'status' => 'offer',
            'job_url' => 'https://jobs.netflix.com/jobs/5',
            'salary_range' => '$120k - $140k',
            'notes' => 'Offer received, negotiating salary.',
        ]
        ];
        foreach($applications as $application){
            Application::create($application);

        }

       
    }
}

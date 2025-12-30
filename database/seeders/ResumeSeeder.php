<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Project;
use App\Models\Skill;

class ResumeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Profile Information
        Profile::create([
            'name' => 'Godwin Miles Ricafort',
            'email' => 'gmricafort05@gmail.com', // Update this if you want your real email
            'address' => 'Santa Rosa City, Laguna, Philippines',
            'about_me' => 'I am a 3rd-year BS Computer Science student at Batangas State University. I have a strong interest in programming and emerging technologies.',
            'profile_picture' => 'images/me.jpg', // placeholder path
        ]);

        // 2. Education History
        Education::create([
            'school' => 'Batangas State University, The National Engineering University - Alangilan Campus',
            'degree' => 'Bachelor of Science in Computer Science',
            'start_date' => '2023-08-01', // Approximate start date
            'end_date' => null, // null means "Present"
            'description' => 'Currently a 3rd-year student of the College of Informatics and Computing Sciences.',
        ]);
        
        Education::create([
            'school' => 'Santa Rosa Science and Technology High School',
            'degree' => 'Science, Technology, Engineering, and Mathematics (STEM) Strand',
            'start_date' => '2017-07-01', // Approximate start date
            'end_date' => '2023-06-30', 
            'description' => 'Science High School in Santa Rosa City, wherein I graduated with Honors.',
        ]);

                Education::create([
            'school' => 'Santa Rosa Elementary School - Central III',
            'degree' => 'N/A',
            'start_date' => '2011-07-01', // Approximate start date
            'end_date' => '2017-06-30', 
            'description' => 'Elementary School in Santa Rosa City where I graduated with Honors.',
        ]);

        // 3. Projects
        Project::create([
            'title' => 'Beehive',
            'description' => 'A Programming Learning Management System Mobile Application.',
            'tech_stack' => 'Flutter, Dart, Firebase, Supabase',
            'project_link' => 'https://github.com/jimcsy/Beehive',
        ]);

        Project::create([
            'title' => 'EDU-AKSYON',
            'description' => 'A Centralized Web-Based Scholarship Management and Tracking System.',
            'tech_stack' => 'PHP, Laravel, Tailwind CSS, PostgreSQL',
            'project_link' => 'https://github.com/godwinricafort/EDU-AKSYON',
        ]);

        // 4. Skills (Tech Stack)
        $skills = [
            ['name' => 'Java', 'category' => 'Backend'],
            ['name' => 'Python', 'category' => 'Backend'],
            ['name' => 'C++', 'category' => 'Backend'],
            ['name' => 'PHP', 'category' => 'Backend'],
            ['name' => 'Laravel', 'category' => 'Framework'],
            ['name' => 'Flutter', 'category' => 'Mobile'],
            ['name' => 'Tailwind CSS', 'category' => 'Frontend'],
            ['name' => 'PostgreSQL', 'category' => 'Database'],
            ['name' => 'MySQL', 'category' => 'Database'],
            ['name' => 'Dart', 'category' => 'Programming Language'],
            ['name' => 'JavaScript', 'category' => 'Programming Language'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}
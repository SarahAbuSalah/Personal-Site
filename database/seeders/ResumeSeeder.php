<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResumeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('experiences')->insert([
            [
                'title' => 'Full-Stack Web Developer (Laravel & Bootstrap)',
                'company' => 'Freelance',
                'location' => 'Palestine, Gaza',
                'start_date' => '2022',
                'end_date' => 'Present',
                'description' => 'Engineered high-performance, responsive web applications using Laravel backend architecture and Bootstrap/Tailwind CSS frontend. Architected RESTful APIs and integrated Eloquent ORM, MVC pattern, and Authentication modules.',
            ],
            [
                'title' => 'Full-Stack Developer',
                'company' => 'Freelance',
                'location' => 'Palestine, Gaza',
                'start_date' => '2021',
                'end_date' => '2022',
                'description' => 'Designed and maintained scalable web solutions utilizing modular CSS architectures and custom component layouts. Implemented secure data handling, custom frontend-backend integrations, and resolved performance bottlenecks.',
            ],
            [
                'title' => 'PHP Laravel Development (60 Hours | Grade: Excellent)',
                'company' => 'Top Tech Company for Training & Development',
                'location' => 'Gaza, Palestine',
                'start_date' => 'Sep 2022',
                'end_date' => 'Oct 2022',
                'description' => 'Intensive professional training focusing on advanced PHP Laravel development principles, database interactions, and backend logic.',
            ],
            [
                'title' => 'Full Stack Web Developer Course (70 Hours)',
                'company' => 'Kuwait Career Center',
                'location' => 'Gaza, Palestine',
                'start_date' => 'Feb 2021',
                'end_date' => 'Jun 2021',
                'description' => 'Comprehensive full-stack web development training covering foundational and practical web technologies.',
            ],
            [
                'title' => 'Frontend Web Development & Practical Training (130 Hours | Grade: Excellent)',
                'company' => 'Top Tech Gaza',
                'location' => 'Gaza, Palestine',
                'start_date' => 'Oct 2020',
                'end_date' => 'Apr 2021',
                'description' => 'Practical frontend training focusing on responsive design, UI implementation, and modern web layouts.',
            ],
            [
                'title' => 'Advanced Java Programming (40 Hours | Grade: Excellent)',
                'company' => 'Top Tech Company for Training & Development',
                'location' => 'Gaza, Palestine',
                'start_date' => 'Aug 2021',
                'end_date' => 'Sep 2021',
                'description' => 'Advanced training in Java programming paradigms, OOP concepts, and algorithmic problem solving.',
            ],
        ]);

        DB::table('education')->insert([
            [
                'collage' => 'Al-Azhar University',
                'location' => 'Gaza, Palestine',
                'degree' => 'Bachelor of Engineering in Computer Systems Engineering | GPA: 86.42%',
                'start_date' => '2021-08-01',
                'end_date' => '2025-08-01',
                'description' => 'Relevant Coursework: Computer Systems, Software Engineering, Database Systems, Advanced Programming.',
            ],
            [
                'collage' => 'Al-Khansaa High School',
                'location' => 'Gaza, Palestine',
                'degree' => 'High School Diploma | Full Honors, GPA: 93.6%',
                'start_date' => '2019-08-01',
                'end_date' => '2020-08-01',
                'description' => 'General Secondary Education Certificate (Tawjihi) with Full Honors.',
            ],
        ]);

        $skills = [
            'PHP, JavaScript (ES6+), Java',
            'Laravel Framework & RESTful APIs',
            'MVC Architecture & Eloquent ORM',
            'Bootstrap & Tailwind CSS',
            'MySQL & Firebase Firestore',
            'Performance Optimization & Debugging',
        ];

        foreach ($skills as $skill) {
            DB::table('skills')->insert([
                'title' => $skill,
            ]);
        }

        $languages = [
            'Arabic - Native Speaker',
            'English - Upper-Intermediate (B2)',
        ];

        foreach ($languages as $lang) {
            DB::table('languages')->insert([
                'title' => $lang,
            ]);
        }
    }
}

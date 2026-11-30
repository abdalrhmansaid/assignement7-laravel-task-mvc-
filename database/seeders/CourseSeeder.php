<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'title' => 'PHP Course',
                'description' => 'Learn PHP from scratch',
                'price' => 1500,
                'duration_hours' => 40,
            ],
            [
                'title' => 'Laravel Course',
                'description' => 'Build web apps with Laravel',
                'price' => 2500,
                'duration_hours' => 60,
            ],
            [
                'title' => 'Python Course',
                'description' => 'Python programming basics',
                'price' => 1800,
                'duration_hours' => 45,
            ],
            [
                'title' => 'Web Development Course',
                'description' => 'HTML, CSS, JavaScript',
                'price' => 2000,
                'duration_hours' => 50,
            ],
        ];

        foreach ($courses as $course) {
            Course::firstOrCreate(['title' => $course['title']], $course);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['name' => 'Ahmed Mohamed', 'email' => 'ahmed@example.com', 'phone' => '01000000001', 'course' => 'PHP Course'],
            ['name' => 'Mohamed Ali', 'email' => 'mohamed@example.com', 'phone' => '01000000002', 'course' => 'PHP Course'],
            ['name' => 'Sara Ahmed', 'email' => 'sara@example.com', 'phone' => '01000000003', 'course' => 'PHP Course'],
            ['name' => 'Omar Hassan', 'email' => 'omar@example.com', 'phone' => '01000000004', 'course' => 'Laravel Course'],
            ['name' => 'Ali Mahmoud', 'email' => 'ali@example.com', 'phone' => '01000000005', 'course' => 'Laravel Course'],
        ];

        foreach ($students as $data) {
            $course = Course::where('title', $data['course'])->first();

            if (! $course) {
                continue;
            }

            Student::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'course_id' => $course->id,
                ]
            );
        }
    }
}

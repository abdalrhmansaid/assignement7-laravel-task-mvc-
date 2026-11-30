<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_total_courses_and_students_counts(): void
    {
        $php = Course::create([
            'title' => 'PHP Course',
            'description' => 'Learn PHP from scratch',
            'price' => 1500,
            'duration_hours' => 40,
        ]);
        Course::create([
            'title' => 'Laravel Course',
            'description' => 'Build web apps with Laravel',
            'price' => 2500,
            'duration_hours' => 60,
        ]);

        Student::create(['name' => 'Ahmed Mohamed', 'email' => 'ahmed@example.com', 'course_id' => $php->id]);
        Student::create(['name' => 'Sara Ahmed', 'email' => 'sara@example.com', 'course_id' => $php->id]);
        Student::create(['name' => 'Omar Hassan', 'email' => 'omar@example.com', 'course_id' => $php->id]);

        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('2');
        $response->assertSee('3');
        $response->assertSee('PHP Course');
        $response->assertSee('Ahmed Mohamed');
    }
}

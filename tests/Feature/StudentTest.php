<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    protected function makeCourse(array $overrides = []): Course
    {
        return Course::create(array_merge([
            'title' => 'PHP Course',
            'description' => 'Learn PHP from scratch',
            'price' => 1500,
            'duration_hours' => 40,
        ], $overrides));
    }

    public function test_can_create_student_assigned_to_course(): void
    {
        $course = $this->makeCourse();

        $response = $this->post(route('students.store'), [
            'name' => 'Ahmed Mohamed',
            'email' => 'ahmed@example.com',
            'phone' => '01000000001',
            'course_id' => $course->id,
        ]);

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseHas('students', [
            'email' => 'ahmed@example.com',
            'course_id' => $course->id,
        ]);
    }

    public function test_email_must_be_valid(): void
    {
        $course = $this->makeCourse();

        $response = $this->post(route('students.store'), [
            'name' => 'Ahmed Mohamed',
            'email' => 'not-an-email',
            'course_id' => $course->id,
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('students', 0);
    }

    public function test_email_must_be_unique(): void
    {
        $course = $this->makeCourse();

        Student::create([
            'name' => 'Ahmed Mohamed',
            'email' => 'ahmed@example.com',
            'phone' => '01000000001',
            'course_id' => $course->id,
        ]);

        $response = $this->post(route('students.store'), [
            'name' => 'Another Ahmed',
            'email' => 'ahmed@example.com',
            'course_id' => $course->id,
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseCount('students', 1);
    }

    public function test_student_requires_course_id(): void
    {
        $response = $this->post(route('students.store'), [
            'name' => 'Ahmed Mohamed',
            'email' => 'ahmed@example.com',
        ]);

        $response->assertSessionHasErrors('course_id');
        $this->assertDatabaseCount('students', 0);
    }

    public function test_search_filters_by_name(): void
    {
        $course = $this->makeCourse();

        Student::create(['name' => 'Ahmed Mohamed', 'email' => 'ahmed@example.com', 'course_id' => $course->id]);
        Student::create(['name' => 'Sara Ahmed', 'email' => 'sara@example.com', 'course_id' => $course->id]);

        $response = $this->get(route('students.index', ['search' => 'Sara']));

        $response->assertOk();
        $response->assertSee('Sara Ahmed');
        $response->assertDontSee('Ahmed Mohamed');
    }

    public function test_filter_by_course_id_works(): void
    {
        $php = $this->makeCourse(['title' => 'PHP Course']);
        $laravel = $this->makeCourse(['title' => 'Laravel Course']);

        Student::create(['name' => 'Ahmed Mohamed', 'email' => 'ahmed@example.com', 'course_id' => $php->id]);
        Student::create(['name' => 'Omar Hassan', 'email' => 'omar@example.com', 'course_id' => $laravel->id]);

        $response = $this->get(route('students.index', ['course_id' => $laravel->id]));

        $response->assertOk();
        $response->assertSee('Omar Hassan');
        $response->assertDontSee('Ahmed Mohamed');
    }

    public function test_pagination_returns_ten_per_page(): void
    {
        $course = $this->makeCourse();

        for ($i = 1; $i <= 12; $i++) {
            Student::create([
                'name' => 'Student '.$i,
                'email' => 'student'.$i.'@example.com',
                'course_id' => $course->id,
            ]);
        }

        $response = $this->get(route('students.index'));

        $response->assertOk();
        $this->assertCount(10, $response->viewData('students'));
        $this->assertEquals(12, $response->viewData('students')->total());
    }
}

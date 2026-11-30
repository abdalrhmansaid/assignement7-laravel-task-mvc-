<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_course_with_valid_data(): void
    {
        $response = $this->post(route('courses.store'), [
            'title' => 'PHP Course',
            'description' => 'Learn PHP from scratch',
            'price' => 1500,
            'duration_hours' => 40,
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseHas('courses', ['title' => 'PHP Course', 'price' => 1500]);
    }

    public function test_validation_fails_when_title_missing(): void
    {
        $response = $this->post(route('courses.store'), [
            'description' => 'No title',
            'price' => 1500,
            'duration_hours' => 40,
        ]);

        $response->assertSessionHasErrors('title');
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_price_negative_fails(): void
    {
        $response = $this->post(route('courses.store'), [
            'title' => 'Bad Course',
            'price' => -100,
            'duration_hours' => 40,
        ]);

        $response->assertSessionHasErrors('price');
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_duration_zero_fails(): void
    {
        $response = $this->post(route('courses.store'), [
            'title' => 'Bad Course',
            'price' => 100,
            'duration_hours' => 0,
        ]);

        $response->assertSessionHasErrors('duration_hours');
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_cannot_delete_course_with_students(): void
    {
        $course = Course::create([
            'title' => 'PHP Course',
            'description' => 'Learn PHP from scratch',
            'price' => 1500,
            'duration_hours' => 40,
        ]);

        Student::create([
            'name' => 'Ahmed Mohamed',
            'email' => 'ahmed@example.com',
            'phone' => '01000000001',
            'course_id' => $course->id,
        ]);

        $response = $this->delete(route('courses.destroy', $course));

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Cannot delete this course because students are registered in it.');
        $this->assertDatabaseHas('courses', ['id' => $course->id]);
    }

    public function test_can_delete_empty_course(): void
    {
        $course = Course::create([
            'title' => 'Empty Course',
            'description' => 'No students here',
            'price' => 1000,
            'duration_hours' => 10,
        ]);

        $response = $this->delete(route('courses.destroy', $course));

        $response->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_course_list_shows_students_count(): void
    {
        $course = Course::create([
            'title' => 'PHP Course',
            'description' => 'Learn PHP from scratch',
            'price' => 1500,
            'duration_hours' => 40,
        ]);

        Student::create([
            'name' => 'Ahmed Mohamed',
            'email' => 'ahmed@example.com',
            'phone' => '01000000001',
            'course_id' => $course->id,
        ]);
        Student::create([
            'name' => 'Sara Ahmed',
            'email' => 'sara@example.com',
            'phone' => '01000000003',
            'course_id' => $course->id,
        ]);

        $response = $this->get(route('courses.index'));

        $response->assertOk();
        $response->assertSee('PHP Course');
        $response->assertSee('2');
    }
}

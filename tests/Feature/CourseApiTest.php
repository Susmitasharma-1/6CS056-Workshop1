<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validCourseData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Laravel Fundamentals',
            'description' => 'Learn the basics of Laravel.',
            'duration' => 12,
            'fee' => '499.99',
            'difficulty' => 'Easy',
            'is_active' => true,
        ], $overrides);
    }

    public function test_api_courses_index_returns_all_courses(): void
    {
        Course::factory()->create(['name' => 'Laravel Fundamentals']);
        Course::factory()->create(['name' => 'Python Basics']);

        $response = $this->getJson('/api/courses');

        $response->assertOk();
        $response->assertJsonCount(2, 'data');
        $response->assertJsonPath('data.0.name', 'Laravel Fundamentals');
        $response->assertJsonPath('data.1.name', 'Python Basics');
    }

    public function test_api_course_can_be_created(): void
    {
        $response = $this->postJson('/api/courses', $this->validCourseData());

        $response->assertCreated();
        $response->assertJsonPath('data.name', 'Laravel Fundamentals');
        $response->assertJsonPath('data.description', 'Learn the basics of Laravel.');
        $response->assertJsonPath('data.duration', 12);
        $response->assertJsonPath('data.fee', '499.99');
        $response->assertJsonPath('data.difficulty', 'Easy');
        $response->assertJsonPath('data.is_active', true);
        $this->assertDatabaseHas('courses', ['name' => 'Laravel Fundamentals']);
    }

    public function test_api_course_creation_validates_invalid_input_as_json(): void
    {
        $response = $this->withHeader('Accept', 'application/json')
            ->post('/api/courses', [
                'name' => '',
                'description' => 'Some description',
                'duration' => 0,
                'fee' => '-10',
                'difficulty' => 'Extreme',
                'is_active' => 'not-a-boolean',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name', 'duration', 'fee', 'difficulty', 'is_active']);
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_api_course_show_returns_one_course(): void
    {
        $course = Course::factory()->create([
            'name' => 'Laravel Fundamentals',
            'description' => 'Learn the basics of Laravel.',
            'duration' => 12,
            'fee' => '499.99',
            'difficulty' => 'Medium',
            'is_active' => false,
        ]);

        $response = $this->getJson("/api/courses/{$course->id}");

        $response->assertOk();
        $response->assertJsonPath('data.id', $course->id);
        $response->assertJsonPath('data.name', 'Laravel Fundamentals');
        $response->assertJsonPath('data.duration', 12);
        $response->assertJsonPath('data.fee', '499.99');
        $response->assertJsonPath('data.difficulty', 'Medium');
        $response->assertJsonPath('data.is_active', false);
    }

    public function test_api_course_show_returns_404_for_missing_course(): void
    {
        $response = $this->getJson('/api/courses/999999');

        $response->assertNotFound();
        $response->assertJsonStructure(['message']);
    }

    public function test_api_course_can_be_updated(): void
    {
        $course = Course::factory()->create([
            'name' => 'Old Course Name',
            'is_active' => true,
        ]);

        $response = $this->putJson("/api/courses/{$course->id}", $this->validCourseData([
            'name' => 'Laravel Advanced',
            'duration' => 24,
            'difficulty' => 'Hard',
            'is_active' => false,
        ]));

        $response->assertOk();
        $response->assertJsonPath('data.name', 'Laravel Advanced');
        $response->assertJsonPath('data.duration', 24);
        $response->assertJsonPath('data.difficulty', 'Hard');
        $response->assertJsonPath('data.is_active', false);

        $course->refresh();
        $this->assertSame('Laravel Advanced', $course->name);
        $this->assertFalse($course->is_active);
    }

    public function test_api_course_update_validates_invalid_input(): void
    {
        $course = Course::factory()->create(['name' => 'Laravel Fundamentals']);

        $response = $this->putJson("/api/courses/{$course->id}", $this->validCourseData([
            'fee' => '-5',
        ]));

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['fee']);
    }

    public function test_api_course_can_be_deleted(): void
    {
        $course = Course::factory()->create();

        $response = $this->deleteJson("/api/courses/{$course->id}");

        $response->assertNoContent();
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }
}

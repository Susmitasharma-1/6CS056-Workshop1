<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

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
            'is_active' => '1',
        ], $overrides);
    }

    public function test_courses_index_lists_courses(): void
    {
        Course::factory()->create([
            'name' => 'Laravel Fundamentals',
            'user_id' => $this->user->id,
        ]);

        $response = $this->get(route('courses.index'));

        $response->assertOk();
        $response->assertSee('Laravel Fundamentals');
    }

    public function test_courses_index_search_filters_courses(): void
    {
        Course::factory()->create([
            'name' => 'Laravel Fundamentals',
            'user_id' => $this->user->id,
        ]);
        Course::factory()->create([
            'name' => 'Python Basics',
            'user_id' => $this->user->id,
        ]);

        $response = $this->get(route('courses.index', ['search' => 'Python']));

        $response->assertOk();
        $response->assertSee('Python Basics');
        $response->assertDontSee('Laravel Fundamentals');
    }

    public function test_courses_search_returns_matching_courses_as_json(): void
    {
        Course::factory()->create([
            'name' => 'Laravel Fundamentals',
            'user_id' => $this->user->id,
        ]);
        Course::factory()->create([
            'name' => 'Python Basics',
            'user_id' => $this->user->id,
        ]);

        $response = $this->getJson(route('courses.search', ['search' => 'Python']));

        $response->assertOk();
        $response->assertJsonCount(1);
        $response->assertJsonFragment(['name' => 'Python Basics']);
        $response->assertJsonMissing(['name' => 'Laravel Fundamentals']);
    }

    public function test_courses_search_with_an_empty_term_returns_the_users_courses(): void
    {
        Course::factory()->count(2)->create(['user_id' => $this->user->id]);

        $response = $this->getJson(route('courses.search'));

        $response->assertOk();
        $response->assertJsonCount(2);
    }

    public function test_courses_search_returns_an_empty_array_when_nothing_matches(): void
    {
        Course::factory()->create([
            'name' => 'Laravel Fundamentals',
            'user_id' => $this->user->id,
        ]);

        $response = $this->getJson(route('courses.search', ['search' => 'Nonexistent']));

        $response->assertOk();
        $response->assertJsonCount(0);
    }

    public function test_course_can_be_created_with_valid_data(): void
    {
        $response = $this->post(route('courses.store'), $this->validCourseData());

        $response->assertRedirect(route('courses.index'));
        $response->assertSessionHas('success', 'Course created successfully.');

        $course = Course::query()->first();
        $this->assertNotNull($course);
        $this->assertSame('Laravel Fundamentals', $course->name);
        $this->assertSame(12, $course->duration);
        $this->assertEquals('499.99', $course->fee);
        $this->assertSame('Easy', $course->difficulty);
        $this->assertTrue($course->is_active);
        $this->assertSame($this->user->id, $course->user_id);
    }

    public function test_course_creation_requires_a_name(): void
    {
        $response = $this->post(route('courses.store'), $this->validCourseData(['name' => '']));

        $response->assertSessionHasErrors(['name']);
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_duration_must_be_a_positive_integer(): void
    {
        $response = $this->post(route('courses.store'), $this->validCourseData(['duration' => 0]));

        $response->assertSessionHasErrors(['duration']);
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_fee_cannot_be_negative(): void
    {
        $response = $this->post(route('courses.store'), $this->validCourseData(['fee' => '-10']));

        $response->assertSessionHasErrors(['fee']);
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_difficulty_must_be_easy_medium_or_hard(): void
    {
        $response = $this->post(route('courses.store'), $this->validCourseData(['difficulty' => 'Extreme']));

        $response->assertSessionHasErrors(['difficulty']);
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_is_active_must_be_a_valid_boolean(): void
    {
        $response = $this->post(route('courses.store'), $this->validCourseData(['is_active' => 'not-a-boolean']));

        $response->assertSessionHasErrors(['is_active']);
        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_show_and_edit_pages_display_the_course(): void
    {
        $course = Course::factory()->create([
            'name' => 'Laravel Fundamentals',
            'user_id' => $this->user->id,
        ]);

        $this->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Laravel Fundamentals');

        $this->get(route('courses.edit', $course))
            ->assertOk()
            ->assertSee('Laravel Fundamentals');
    }

    public function test_course_can_be_updated(): void
    {
        $course = Course::factory()->create([
            'name' => 'Old Course Name',
            'user_id' => $this->user->id,
            'is_active' => true,
        ]);

        $response = $this->put(route('courses.update', $course), $this->validCourseData([
            'name' => 'Laravel Advanced',
            'duration' => 24,
            'difficulty' => 'Hard',
            'is_active' => '0',
        ]));

        $response->assertRedirect(route('courses.index'));
        $response->assertSessionHas('success', 'Course updated successfully.');

        $course->refresh();
        $this->assertSame('Laravel Advanced', $course->name);
        $this->assertSame(24, $course->duration);
        $this->assertSame('Hard', $course->difficulty);
        $this->assertFalse($course->is_active);
    }

    public function test_course_update_rejects_an_invalid_duration(): void
    {
        $course = Course::factory()->create([
            'name' => 'Laravel Fundamentals',
            'user_id' => $this->user->id,
        ]);

        $response = $this->put(route('courses.update', $course), $this->validCourseData(['duration' => -5]));

        $response->assertSessionHasErrors(['duration']);
        $this->assertSame('Laravel Fundamentals', $course->refresh()->name);
    }

    public function test_course_can_be_deleted(): void
    {
        $course = Course::factory()->create(['user_id' => $this->user->id]);

        $response = $this->delete(route('courses.destroy', $course));

        $response->assertRedirect(route('courses.index'));
        $response->assertSessionHas('success', 'Course deleted successfully.');
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_course_attributes_are_cast_to_the_correct_types(): void
    {
        $course = Course::factory()->create([
            'duration' => '5',
            'fee' => '123.4',
            'is_active' => 1,
        ]);

        $this->assertSame(5, $course->duration);
        $this->assertSame('123.40', $course->fee);
        $this->assertTrue($course->is_active);
    }
}

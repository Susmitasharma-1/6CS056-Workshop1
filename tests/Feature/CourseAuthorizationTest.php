<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private User $otherUser;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create();
        $this->otherUser = User::factory()->create();
        $this->admin = User::factory()->admin()->create();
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

    public function test_normal_user_only_sees_their_own_courses_in_the_listing(): void
    {
        Course::factory()->create([
            'name' => 'My Own Course',
            'user_id' => $this->owner->id,
        ]);
        Course::factory()->create([
            'name' => 'Other User Course',
            'user_id' => $this->otherUser->id,
        ]);

        $response = $this->actingAs($this->owner)->get(route('courses.index'));

        $response->assertOk();
        $response->assertSee('My Own Course');
        $response->assertDontSee('Other User Course');
    }

    public function test_admin_sees_all_courses_in_the_listing(): void
    {
        Course::factory()->create([
            'name' => 'My Own Course',
            'user_id' => $this->owner->id,
        ]);
        Course::factory()->create([
            'name' => 'Other User Course',
            'user_id' => $this->otherUser->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('courses.index'));

        $response->assertOk();
        $response->assertSee('My Own Course');
        $response->assertSee('Other User Course');
    }

    public function test_normal_user_only_searches_their_own_courses(): void
    {
        Course::factory()->create([
            'name' => 'Owner Laravel Course',
            'user_id' => $this->owner->id,
        ]);
        Course::factory()->create([
            'name' => 'Owner Python Course',
            'user_id' => $this->owner->id,
        ]);
        Course::factory()->create([
            'name' => 'Other Laravel Course',
            'user_id' => $this->otherUser->id,
        ]);

        $response = $this->actingAs($this->owner)
            ->getJson(route('courses.search', ['search' => 'Course']));

        $response->assertOk();
        $response->assertJsonCount(2);
        $response->assertJsonFragment(['name' => 'Owner Laravel Course']);
        $response->assertJsonFragment(['name' => 'Owner Python Course']);
        $response->assertJsonMissing(['name' => 'Other Laravel Course']);
    }

    public function test_admin_searches_all_courses(): void
    {
        Course::factory()->create([
            'name' => 'Owner Laravel Course',
            'user_id' => $this->owner->id,
        ]);
        Course::factory()->create([
            'name' => 'Other Laravel Course',
            'user_id' => $this->otherUser->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->getJson(route('courses.search', ['search' => 'Laravel']));

        $response->assertOk();
        $response->assertJsonCount(2);
        $response->assertJsonFragment(['name' => 'Owner Laravel Course']);
        $response->assertJsonFragment(['name' => 'Other Laravel Course']);
    }

    public function test_normal_user_cannot_view_another_users_course(): void
    {
        $course = Course::factory()->create(['user_id' => $this->otherUser->id]);

        $this->actingAs($this->owner)
            ->get(route('courses.show', $course))
            ->assertForbidden();
    }

    public function test_normal_user_cannot_edit_another_users_course(): void
    {
        $course = Course::factory()->create(['user_id' => $this->otherUser->id]);

        $this->actingAs($this->owner)
            ->get(route('courses.edit', $course))
            ->assertForbidden();
    }

    public function test_normal_user_cannot_update_another_users_course(): void
    {
        $course = Course::factory()->create([
            'name' => 'Other User Course',
            'user_id' => $this->otherUser->id,
        ]);

        $this->actingAs($this->owner)
            ->put(route('courses.update', $course), $this->validCourseData([
                'name' => 'Hijacked Course',
            ]))
            ->assertForbidden();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Other User Course',
        ]);
    }

    public function test_normal_user_cannot_delete_another_users_course(): void
    {
        $course = Course::factory()->create(['user_id' => $this->otherUser->id]);

        $this->actingAs($this->owner)
            ->delete(route('courses.destroy', $course))
            ->assertForbidden();

        $this->assertDatabaseHas('courses', ['id' => $course->id]);
    }

    public function test_admin_can_view_and_edit_any_course(): void
    {
        $course = Course::factory()->create([
            'name' => 'Other User Course',
            'user_id' => $this->otherUser->id,
        ]);

        $this->actingAs($this->admin)
            ->get(route('courses.show', $course))
            ->assertOk()
            ->assertSee('Other User Course');

        $this->actingAs($this->admin)
            ->get(route('courses.edit', $course))
            ->assertOk()
            ->assertSee('Other User Course');
    }

    public function test_admin_can_update_any_course(): void
    {
        $course = Course::factory()->create([
            'name' => 'Other User Course',
            'user_id' => $this->otherUser->id,
        ]);

        $this->actingAs($this->admin)
            ->put(route('courses.update', $course), $this->validCourseData([
                'name' => 'Admin Updated Course',
            ]))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Admin Updated Course',
        ]);
    }

    public function test_admin_can_delete_any_course(): void
    {
        $course = Course::factory()->create(['user_id' => $this->otherUser->id]);

        $this->actingAs($this->admin)
            ->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_created_course_belongs_to_the_authenticated_user(): void
    {
        $this->actingAs($this->owner)
            ->post(route('courses.store'), $this->validCourseData())
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel Fundamentals',
            'user_id' => $this->owner->id,
        ]);
    }

    public function test_submitted_user_id_is_ignored_when_creating_a_course(): void
    {
        $this->actingAs($this->owner)
            ->post(route('courses.store'), $this->validCourseData([
                'user_id' => $this->admin->id,
            ]))
            ->assertRedirect(route('courses.index'));

        $course = Course::query()->where('name', 'Laravel Fundamentals')->firstOrFail();
        $this->assertSame($this->owner->id, $course->user_id);
    }

    public function test_admin_created_course_belongs_to_the_admin(): void
    {
        $this->actingAs($this->admin)
            ->post(route('courses.store'), $this->validCourseData())
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel Fundamentals',
            'user_id' => $this->admin->id,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_dashboard_shows_totals_and_recent_records(): void
    {
        Student::factory()->create(['name' => 'Alice Johnson']);
        Student::factory()->create(['name' => 'Bob Smith']);
        Course::factory()->create(['name' => 'Laravel Fundamentals']);
        Course::factory()->create(['name' => 'Python Basics']);

        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('totalStudents', 2);
        $response->assertViewHas('totalCourses', 2);
        $response->assertSee('Alice Johnson');
        $response->assertSee('Bob Smith');
        $response->assertSee('Laravel Fundamentals');
        $response->assertSee('Python Basics');
        $response->assertSee('Add Student');
        $response->assertSee('Add Course');
    }

    public function test_dashboard_shows_empty_state_when_no_records_exist(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewHas('totalStudents', 0);
        $response->assertViewHas('totalCourses', 0);
        $response->assertSee('No students have been added yet.');
        $response->assertSee('No courses have been added yet.');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validStudentData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Alice Johnson',
            'email' => 'alice@example.com',
            'phone' => '07123456789',
            'address' => '123 High Street',
            'date_of_birth' => '2000-06-15',
        ], $overrides);
    }

    public function test_api_students_index_returns_all_students(): void
    {
        Student::factory()->create(['email' => 'first@example.com']);
        Student::factory()->create(['email' => 'second@example.com']);

        $response = $this->getJson('/api/students');

        $response->assertOk();
        $response->assertJsonCount(2, 'data');
        $response->assertJsonPath('data.0.email', 'first@example.com');
        $response->assertJsonPath('data.1.email', 'second@example.com');
    }

    public function test_api_student_can_be_created(): void
    {
        $response = $this->postJson('/api/students', $this->validStudentData());

        $response->assertCreated();
        $response->assertJsonPath('data.name', 'Alice Johnson');
        $response->assertJsonPath('data.email', 'alice@example.com');
        $response->assertJsonPath('data.phone', '07123456789');
        $response->assertJsonPath('data.address', '123 High Street');
        $response->assertJsonPath('data.date_of_birth', '2000-06-15');
        $response->assertJsonPath('data.age', Carbon::parse('2000-06-15')->age);
        $this->assertDatabaseHas('students', ['email' => 'alice@example.com']);
    }

    public function test_api_student_without_date_of_birth_has_null_age(): void
    {
        $response = $this->postJson('/api/students', $this->validStudentData([
            'email' => 'nodob@example.com',
            'date_of_birth' => null,
        ]));

        $response->assertCreated();
        $response->assertJsonPath('data.date_of_birth', null);
        $response->assertJsonPath('data.age', null);
    }

    public function test_api_student_creation_validates_invalid_input_as_json(): void
    {
        $response = $this->withHeader('Accept', 'application/json')
            ->post('/api/students', [
                'name' => '',
                'email' => 'not-an-email',
                'phone' => str_repeat('1', 21),
                'date_of_birth' => 'not-a-date',
            ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name', 'email', 'phone', 'date_of_birth']);
        $this->assertDatabaseCount('students', 0);
    }

    public function test_api_student_email_must_be_unique(): void
    {
        Student::factory()->create(['email' => 'taken@example.com']);

        $response = $this->postJson('/api/students', $this->validStudentData([
            'email' => 'taken@example.com',
        ]));

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
        $this->assertDatabaseCount('students', 1);
    }

    public function test_api_student_show_returns_one_student(): void
    {
        $student = Student::factory()->create([
            'name' => 'Bob Smith',
            'email' => 'bob@example.com',
            'phone' => '07000000000',
            'address' => '9 King Street',
            'date_of_birth' => '1998-01-20',
        ]);

        $response = $this->getJson("/api/students/{$student->id}");

        $response->assertOk();
        $response->assertJsonPath('data.id', $student->id);
        $response->assertJsonPath('data.name', 'Bob Smith');
        $response->assertJsonPath('data.email', 'bob@example.com');
        $response->assertJsonPath('data.date_of_birth', '1998-01-20');
        $response->assertJsonPath('data.age', Carbon::parse('1998-01-20')->age);
    }

    public function test_api_student_show_returns_404_for_missing_student(): void
    {
        $response = $this->getJson('/api/students/999999');

        $response->assertNotFound();
        $response->assertJsonStructure(['message']);
    }

    public function test_api_student_can_be_updated_keeping_the_same_email(): void
    {
        $student = Student::factory()->create([
            'name' => 'Emma Davis',
            'email' => 'emma@example.com',
        ]);

        $response = $this->putJson("/api/students/{$student->id}", $this->validStudentData([
            'name' => 'Emma Wilson',
            'email' => 'emma@example.com',
            'phone' => '07999999999',
        ]));

        $response->assertOk();
        $response->assertJsonPath('data.name', 'Emma Wilson');
        $response->assertJsonPath('data.email', 'emma@example.com');
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Emma Wilson',
        ]);
    }

    public function test_api_student_update_rejects_another_students_email(): void
    {
        Student::factory()->create(['email' => 'first@example.com']);
        $student = Student::factory()->create(['email' => 'second@example.com']);

        $response = $this->putJson("/api/students/{$student->id}", $this->validStudentData([
            'email' => 'first@example.com',
        ]));

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['email']);
    }

    public function test_api_student_can_be_deleted(): void
    {
        $student = Student::factory()->create();

        $response = $this->deleteJson("/api/students/{$student->id}");

        $response->assertNoContent();
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}

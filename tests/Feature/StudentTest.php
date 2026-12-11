<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_students_index_lists_students(): void
    {
        Student::factory()->create([
            'name' => 'Alice Johnson',
            'email' => 'alice@example.com',
        ]);

        $response = $this->get(route('students.index'));

        $response->assertOk();
        $response->assertSee('Alice Johnson');
        $response->assertSee('alice@example.com');
    }

    public function test_students_index_search_filters_students(): void
    {
        Student::factory()->create([
            'name' => 'Alice Johnson',
            'email' => 'alice@example.com',
        ]);
        Student::factory()->create([
            'name' => 'Bob Smith',
            'email' => 'bob@example.com',
        ]);

        $response = $this->get(route('students.index', ['search' => 'Alice']));

        $response->assertOk();
        $response->assertSee('Alice Johnson');
        $response->assertDontSee('Bob Smith');
    }

    public function test_student_can_be_created_with_valid_data(): void
    {
        $response = $this->post(route('students.store'), [
            'name' => 'Carol White',
            'email' => 'carol@example.com',
            'phone' => '07123456789',
            'address' => '123 High Street',
            'date_of_birth' => '2000-05-17',
        ]);

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success', 'Student created successfully.');
        $this->assertDatabaseHas('students', [
            'name' => 'Carol White',
            'email' => 'carol@example.com',
            'phone' => '07123456789',
        ]);
    }

    public function test_student_creation_requires_name_valid_email_phone_and_valid_date(): void
    {
        $response = $this->post(route('students.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
            'date_of_birth' => 'not-a-date',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'phone', 'date_of_birth']);
        $this->assertDatabaseCount('students', 0);
    }

    public function test_student_email_must_be_unique_when_creating(): void
    {
        Student::factory()->create(['email' => 'taken@example.com']);

        $response = $this->post(route('students.store'), [
            'name' => 'Another Person',
            'email' => 'taken@example.com',
            'phone' => '07123456789',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseCount('students', 1);
    }

    public function test_student_show_and_edit_pages_display_the_student(): void
    {
        $student = Student::factory()->create([
            'name' => 'David Brown',
            'email' => 'david@example.com',
        ]);

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('David Brown')
            ->assertSee('david@example.com');

        $this->get(route('students.edit', $student))
            ->assertOk()
            ->assertSee('David Brown')
            ->assertSee('david@example.com');
    }

    public function test_student_can_be_updated_keeping_the_same_email(): void
    {
        $student = Student::factory()->create([
            'name' => 'Emma Davis',
            'email' => 'emma@example.com',
            'phone' => '07000000000',
        ]);

        $response = $this->put(route('students.update', $student), [
            'name' => 'Emma Wilson',
            'email' => 'emma@example.com',
            'phone' => '07999999999',
            'address' => '45 Queen Street',
            'date_of_birth' => '2001-01-01',
        ]);

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success', 'Student updated successfully.');
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Emma Wilson',
            'phone' => '07999999999',
        ]);
    }

    public function test_student_update_rejects_another_students_email(): void
    {
        Student::factory()->create(['email' => 'first@example.com']);
        $student = Student::factory()->create(['email' => 'second@example.com']);

        $response = $this->put(route('students.update', $student), [
            'name' => $student->name,
            'email' => 'first@example.com',
            'phone' => $student->phone,
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'email' => 'second@example.com',
        ]);
    }

    public function test_student_can_be_deleted(): void
    {
        $student = Student::factory()->create();

        $response = $this->delete(route('students.destroy', $student));

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success', 'Student deleted successfully.');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_student_age_is_calculated_from_the_date_of_birth(): void
    {
        $student = Student::factory()->create([
            'date_of_birth' => now()->subYears(25)->subDay()->toDateString(),
        ]);

        $this->assertSame(25, $student->age);

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('25 years');
    }

    public function test_student_age_is_null_when_no_date_of_birth_is_recorded(): void
    {
        $student = Student::factory()->create(['date_of_birth' => null]);

        $this->assertNull($student->age);

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('Age');
    }

    public function test_student_phone_must_not_exceed_20_characters(): void
    {
        $response = $this->post(route('students.store'), [
            'name' => 'Frank Green',
            'email' => 'frank@example.com',
            'phone' => str_repeat('1', 21),
        ]);

        $response->assertSessionHasErrors(['phone']);
        $this->assertDatabaseCount('students', 0);
    }

    public function test_student_address_must_not_exceed_500_characters(): void
    {
        $response = $this->post(route('students.store'), [
            'name' => 'Frank Green',
            'email' => 'frank@example.com',
            'phone' => '07123456789',
            'address' => str_repeat('a', 501),
        ]);

        $response->assertSessionHasErrors(['address']);
        $this->assertDatabaseCount('students', 0);
    }
}

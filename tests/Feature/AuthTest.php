<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function validRegistrationData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ], $overrides);
    }

    public function test_guest_can_view_login_and_register_pages(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Login');
        $this->get(route('register'))->assertOk()->assertSee('Register');
    }

    public function test_user_can_register_successfully(): void
    {
        $response = $this->post(route('register'), $this->validRegistrationData());

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'newuser@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertNotSame('password123', $user->password);
    }

    public function test_registration_validates_required_fields_and_email_format(): void
    {
        $response = $this->post(route('register'), [
            'name' => '',
            'email' => 'not-an-email',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $response = $this->post(route('register'), $this->validRegistrationData([
            'email' => 'taken@example.com',
        ]));

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_requires_matching_password_confirmation(): void
    {
        $response = $this->post(route('register'), $this->validRegistrationData([
            'password_confirmation' => 'different123',
        ]));

        $response->assertSessionHasErrors(['password']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_users_cannot_register_themselves_as_admin(): void
    {
        $this->post(route('register'), $this->validRegistrationData([
            'role' => 'admin',
        ]));

        $user = User::query()->where('email', 'newuser@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post(route('login'), [
            'email' => 'login@example.com',
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_session_id_is_regenerated_after_login(): void
    {
        User::factory()->create([
            'email' => 'login@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $this->get(route('login'));
        $sessionIdBefore = session()->getId();

        $this->post(route('login'), [
            'email' => 'login@example.com',
            'password' => 'secret123',
        ]);

        $this->assertNotEmpty($sessionIdBefore);
        $this->assertNotSame($sessionIdBefore, session()->getId());
    }

    public function test_login_fails_with_generic_error_for_wrong_password_or_unknown_email(): void
    {
        User::factory()->create([
            'email' => 'login@example.com',
            'password' => Hash::make('secret123'),
        ]);

        $this->post(route('login'), [
            'email' => 'login@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
        $this->assertGuest();

        $this->post(route('login'), [
            'email' => 'nobody@example.com',
            'password' => 'secret123',
        ])->assertSessionHasErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
        $this->assertGuest();
    }

    public function test_guests_cannot_access_protected_pages(): void
    {
        foreach (['/', '/students', '/students/create', '/students/data', '/courses', '/courses/create', '/courses/search'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_authenticated_users_are_redirected_away_from_login_page(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('login'))->assertRedirect(route('dashboard'));
    }

    public function test_user_can_logout_and_protected_pages_are_no_longer_accessible(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_any_authenticated_user_can_manage_shared_students(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($user)
            ->post(route('students.store'), [
                'name' => 'Shared Student',
                'email' => 'shared@example.com',
                'phone' => '07123456789',
            ])
            ->assertRedirect(route('students.index'));

        $student = Student::query()->where('email', 'shared@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('Shared Student');
    }
}

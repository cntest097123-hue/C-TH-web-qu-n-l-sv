<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_authenticates_and_regenerates_the_session(): void
    {
        $admin = User::factory()->admin()->create();
        $this->get(route('login'));
        $previousSessionId = session()->getId();

        $response = $this->post(route('login.store'), [
            'username' => $admin->username,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNotSame($previousSessionId, session()->getId());
    }

    public function test_student_login_redirects_to_the_student_area(): void
    {
        $studentUser = User::factory()->student()->create();
        Student::factory()->for($studentUser)->create();

        $response = $this->post(route('login.store'), [
            'username' => $studentUser->username,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('student.schedule'));
        $this->assertAuthenticatedAs($studentUser);
    }

    public function test_invalid_password_does_not_authenticate_the_user(): void
    {
        $user = User::factory()->admin()->create();

        $response = $this->from(route('login'))->post(route('login.store'), [
            'username' => $user->username,
            'password' => 'incorrect',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_inactive_account_cannot_log_in(): void
    {
        $user = User::factory()->admin()->create(['is_active' => false]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'username' => $user->username,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_soft_deleted_account_cannot_log_in(): void
    {
        $user = User::factory()->admin()->create();
        $user->delete();

        $response = $this->from(route('login'))->post(route('login.store'), [
            'username' => $user->username,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_from_a_protected_admin_route(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_logout_invalidates_the_session_and_authentication(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->withSession(['logout_marker' => true]);

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'))
            ->assertSessionMissing('logout_marker');
        $this->assertGuest();
    }
}

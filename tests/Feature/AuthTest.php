<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_for_protected_routes(): void
    {
        $this->get(route('employees.index'))->assertRedirect(route('login'));
        $this->get(route('employees.create'))->assertRedirect(route('login'));
        $this->get(route('departments.index'))->assertRedirect(route('login'));
        $this->get(route('departments.create'))->assertRedirect(route('login'));
    }

    public function test_seeded_admin_can_login_and_logout(): void
    {
        $this->seed(AdminSeeder::class);

        $response = $this->post(route('login.submit'), [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('employees.index'));
        $this->assertAuthenticated();

        $logoutResponse = $this->post(route('logout'));
        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_invalid_credentials_fail_login(): void
    {
        $this->seed(AdminSeeder::class);

        $response = $this->from(route('login'))->post(route('login.submit'), [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_non_admin_user_cannot_login_or_access_admin_routes(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'password',
            'is_admin' => false,
        ]);

        $loginResponse = $this->from(route('login'))->post(route('login.submit'), [
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect(route('login'));
        $loginResponse->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($user)
            ->get(route('employees.index'))
            ->assertForbidden();
    }
}

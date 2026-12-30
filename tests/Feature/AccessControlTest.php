<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_backend_to_login(): void
    {
        $this->get(route('datamhs'))
            ->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_open_backend(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('datamhs'))
            ->assertForbidden();
    }

    public function test_admin_can_open_backend(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('datamhs'))
            ->assertOk();
    }

    public function test_frontend_remains_public(): void
    {
        $this->get(route('home'))
            ->assertOk();
    }

    public function test_admin_can_login_and_is_redirected_to_backend(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('datamhs'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_regular_user_login_is_redirected_to_frontend(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.test',
            'password' => 'password',
            'role' => 'user',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_login_shows_error(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'unknown@example.test',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}

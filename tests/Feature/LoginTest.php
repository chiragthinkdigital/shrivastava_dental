<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(string $password = 'password'): User
    {
        $user = User::factory()->create(['password' => $password]);
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    public function test_login_page_is_available_to_guests(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_admin_can_log_in_and_reach_the_admin_panel(): void
    {
        $admin = $this->adminUser();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.reels.index'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.reels.index'))->assertOk();
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $admin = $this->adminUser();

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_non_admin_users_cannot_log_in(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_admin_can_log_out(): void
    {
        $admin = $this->adminUser();

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}

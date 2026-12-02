<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_and_log_out(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'strong-password',
            'role' => 'admin',
        ]);

        $this->get(route('login'))->assertOk();

        $this->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'strong-password',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('home'))->assertOk();

        $adminRoutes = [
            'inventories',
            'categories',
            'stock-transactions',
            'borrowings',
            'returns',
            'maintenances',
            'reports',
            'settings',
        ];

        foreach ($adminRoutes as $routeName) {
            $this->get(route($routeName))->assertOk();
        }

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_user_role_cannot_access_admin_pages(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertForbidden();
    }

    public function test_login_rejects_non_admin_accounts(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'strong-password',
            'role' => 'user',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'user@example.com',
                'password' => 'strong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}

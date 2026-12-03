<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\TeacherSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_and_log_out(): void
    {
        $admin = User::factory()->create([
            'nis' => '12511180',
            'password' => '12511180',
            'role' => 'admin',
            'remember_token' => null,
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('Ingat saya')
            ->assertDontSee('name="remember"', false);

        $this->post(route('login.store'), [
            'nis' => '12511180',
            'password' => '12511180',
            'remember' => '1',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'remember_token' => null,
        ]);
        $this->get(route('home'))->assertOk();

        foreach (['inventories', 'categories', 'stock-transactions', 'borrowings', 'returns', 'maintenances', 'reports', 'settings'] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_siswa_can_log_in_but_cannot_access_management_pages(): void
    {
        $siswa = User::factory()->create([
            'nis' => '12510807',
            'password' => '12510807',
            'role' => 'siswa',
        ]);

        $this->post(route('login.store'), [
            'nis' => '12510807',
            'password' => '12510807',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($siswa);
        $this->get(route('home'))->assertRedirect(route('user.borrowings'));
        $this->get(route('user.borrowings'))->assertOk();
        $this->get(route('inventories'))->assertForbidden();
        $this->get(route('borrowings'))->assertForbidden();
    }

    public function test_seeded_teacher_accounts_can_log_in_with_their_nis(): void
    {
        $this->seed(TeacherSeeder::class);

        $teachers = [
            ['nis' => '90000001', 'role' => 'guru_pembimbing'],
            ['nis' => '90000002', 'role' => 'guru'],
            ['nis' => '90000003', 'role' => 'guru'],
            ['nis' => '90000004', 'role' => 'guru'],
        ];

        foreach ($teachers as $teacher) {
            $user = User::where('nis', $teacher['nis'])->firstOrFail();

            $this->post(route('login.store'), [
                'nis' => $teacher['nis'],
                'password' => $teacher['nis'],
            ])->assertRedirect(route('home'));

            $this->assertAuthenticatedAs($user);
            $this->assertSame($teacher['role'], $user->role);
            $this->post(route('logout'))->assertRedirect(route('login'));
            $this->assertGuest();
        }
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'nis' => '12510807',
            'password' => '12510807',
            'role' => 'siswa',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'nis' => '12510807',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('nis');

        $this->assertGuest();
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    public function test_registration_always_creates_a_resident_account(): void
    {
        $this->createUsersTable();

        $response = $this->post(route('register.store'), [
            'name' => 'Warga Baru',
            'email' => 'warga@example.test',
            'phone' => '+6281234567890',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('resident.dashboard'));
        $user = User::query()->where('email', 'warga@example.test')->firstOrFail();
        $this->assertSame('masyarakat', $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_routes_all_roles_to_their_own_dashboard(): void
    {
        $this->createUsersTable();

        $users = [
            ['role' => 'masyarakat', 'dashboard' => 'resident.dashboard'],
            ['role' => 'petugas', 'dashboard' => 'officer.dashboard'],
            ['role' => 'admin', 'dashboard' => 'admin.dashboard'],
        ];

        foreach ($users as $account) {
            $user = User::factory()->create(['role' => $account['role']]);

            $this->post(route('login.store'), [
                'identity' => $user->email,
                'password' => 'password',
            ])->assertRedirect(route($account['dashboard']));
            $this->assertAuthenticatedAs($user);

            $this->post(route('logout'))->assertRedirect(route('home'));
            $this->assertGuest();
        }
    }

    public function test_roles_cannot_open_another_roles_dashboard(): void
    {
        $this->createUsersTable();

        $resident = User::factory()->create(['role' => 'masyarakat']);
        $admin = User::factory()->create(['role' => 'admin']);
        $officer = User::factory()->create(['role' => 'petugas']);

        $this->actingAs($resident)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('officer.dashboard'))->assertForbidden();
        $this->actingAs($officer)->get(route('resident.dashboard'))->assertForbidden();
    }

    private function createUsersTable(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('email', 150)->nullable()->unique();
            $table->string('phone', 20)->nullable()->unique();
            $table->string('password');
            $table->string('role');
            $table->text('address')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }
}

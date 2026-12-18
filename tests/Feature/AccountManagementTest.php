<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AccountManagementTest extends TestCase
{
    public function test_user_can_update_their_profile(): void
    {
        $this->createUsersTable();
        $user = User::factory()->create(['role' => 'masyarakat']);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Nama Diperbarui',
                'email' => 'baru@example.test',
                'phone' => '+6281234567891',
                'address' => 'Alamat Diperbarui',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Diperbarui',
            'email' => 'baru@example.test',
            'phone' => '+6281234567891',
            'address' => 'Alamat Diperbarui',
        ]);
    }

    public function test_user_can_view_and_mark_notifications_as_read(): void
    {
        $this->createUsersTable();
        $this->createNotificationsTable();
        $user = User::factory()->create(['role' => 'petugas']);
        $notification = AppNotification::create([
            'user_id' => $user->id,
            'title' => 'Tugas baru',
            'message' => 'Ada tugas yang perlu ditangani.',
            'type' => 'complaint',
            'is_read' => false,
        ]);
        $anotherNotification = AppNotification::create([
            'user_id' => $user->id,
            'title' => 'Pembaruan tugas',
            'message' => 'Tugas Anda diperbarui.',
            'type' => 'status',
            'is_read' => false,
        ]);

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk();

        $this->patch(route('notifications.read', $notification))
            ->assertRedirect();
        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'is_read' => true,
        ]);

        $this->patch(route('notifications.read-all'))
            ->assertRedirect();
        $this->assertDatabaseHas('notifications', [
            'id' => $anotherNotification->id,
            'is_read' => true,
        ]);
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

    private function createNotificationsTable(): void
    {
        Schema::create('notifications', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title', 150);
            $table->text('message');
            $table->string('type', 50)->nullable();
            $table->unsignedBigInteger('related_complaint_id')->nullable();
            $table->boolean('is_read')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }
}

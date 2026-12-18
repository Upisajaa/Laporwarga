<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\ComplaintCategory;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    public function test_admin_can_create_update_and_deactivate_managed_users(): void
    {
        $this->createUsersTable();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Petugas Baru',
                'email' => 'petugas@example.test',
                'phone' => '+6281234567890',
                'role' => 'petugas',
                'password' => 'StrongPass123',
                'address' => 'Desa Melati',
                'is_active' => true,
            ])
            ->assertRedirect(route('admin.users.index'));

        $managedUser = User::query()->where('email', 'petugas@example.test')->firstOrFail();
        $this->assertDatabaseHas('users', [
            'id' => $managedUser->id,
            'name' => 'Petugas Baru',
            'role' => 'petugas',
            'is_active' => true,
        ]);

        $this->put(route('admin.users.update', $managedUser), [
            'name' => 'Petugas Diperbarui',
            'email' => 'petugas@example.test',
            'phone' => '+6281234567890',
            'role' => 'masyarakat',
            'password' => '',
            'address' => 'Desa Anggrek',
            'is_active' => true,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $managedUser->id,
            'name' => 'Petugas Diperbarui',
            'role' => 'masyarakat',
            'address' => 'Desa Anggrek',
        ]);

        $this->delete(route('admin.users.destroy', $managedUser))
            ->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $managedUser->id,
            'is_active' => false,
        ]);
    }

    public function test_admin_can_create_update_and_delete_categories(): void
    {
        $this->createUsersTable();
        $this->createCategoryTables();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Infrastruktur',
                'description' => 'Fasilitas dan jalan desa',
                'icon' => 'road',
                'is_active' => true,
            ])
            ->assertRedirect();

        $category = ComplaintCategory::query()->where('name', 'Infrastruktur')->firstOrFail();
        $this->assertDatabaseHas('complaint_categories', [
            'id' => $category->id,
            'is_active' => true,
        ]);

        $this->put(route('admin.categories.update', $category), [
            'name' => 'Fasilitas Umum',
            'description' => 'Fasilitas umum desa',
            'icon' => 'building',
            'is_active' => true,
        ])->assertRedirect();

        $this->assertDatabaseHas('complaint_categories', [
            'id' => $category->id,
            'name' => 'Fasilitas Umum',
        ]);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect();
        $this->assertDatabaseMissing('complaint_categories', ['id' => $category->id]);
    }

    public function test_admin_can_create_update_and_delete_announcements(): void
    {
        $this->createUsersTable();
        $this->createAnnouncementsTable();
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);
        $image = UploadedFile::fake()->image('announcement.jpg');

        $this->actingAs($admin)
            ->post(route('admin.announcements.store'), [
                'title' => 'Kerja Bakti',
                'content' => 'Kerja bakti dilaksanakan hari Minggu.',
                'status' => 'draft',
                'image' => $image,
            ])
            ->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::query()->where('title', 'Kerja Bakti')->firstOrFail();
        $imagePath = $announcement->image;
        Storage::disk('local')->assertExists($imagePath);
        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'admin_id' => $admin->id,
            'status' => 'draft',
        ]);

        $this->put(route('admin.announcements.update', $announcement), [
            'title' => 'Jadwal Kerja Bakti',
            'content' => 'Kerja bakti dimulai pukul 07.00.',
            'status' => 'published',
        ])->assertRedirect(route('admin.announcements.index'));

        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'title' => 'Jadwal Kerja Bakti',
            'status' => 'published',
        ]);
        $this->assertNotNull($announcement->fresh()->published_at);
        $this->get(route('media.announcement-image', $announcement))->assertOk();

        $this->delete(route('admin.announcements.destroy', $announcement))
            ->assertRedirect();
        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
        Storage::disk('local')->assertMissing($imagePath);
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

    private function createCategoryTables(): void
    {
        Schema::create('complaint_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('icon', 100)->nullable();
            $table->boolean('is_active')->nullable();
            $table->timestamps();
        });

        Schema::create('complaints', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->timestamps();
        });
    }

    private function createAnnouncementsTable(): void
    {
        Schema::create('announcements', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('admin_id');
            $table->string('title', 200);
            $table->longText('content');
            $table->string('image')->nullable();
            $table->string('status')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }
}

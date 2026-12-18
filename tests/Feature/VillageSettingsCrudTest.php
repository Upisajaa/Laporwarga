<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VillageSetting;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VillageSettingsCrudTest extends TestCase
{
    public function test_admin_can_create_update_village_settings_and_upload_a_logo(): void
    {
        $this->createSchema();
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);
        $logo = UploadedFile::fake()->image('logo.png');

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'village_name' => 'Desa Melati',
                'village_code' => '123456',
                'district' => 'Kecamatan Utara',
                'regency' => 'Kabupaten Sejahtera',
                'province' => 'Jawa Barat',
                'office_address' => 'Jalan Desa No. 1',
                'phone' => '+6281234567890',
                'email' => 'desa@example.test',
                'logo' => $logo,
            ])
            ->assertRedirect();

        $settings = VillageSetting::query()->sole();
        $this->assertDatabaseHas('village_settings', [
            'id' => $settings->id,
            'village_name' => 'Desa Melati',
            'village_code' => '123456',
        ]);
        Storage::disk('local')->assertExists($settings->logo);

        $this->put(route('admin.settings.update'), [
            'village_name' => 'Desa Melati Baru',
            'village_code' => '123456',
        ])->assertRedirect();

        $this->assertDatabaseHas('village_settings', [
            'id' => $settings->id,
            'village_name' => 'Desa Melati Baru',
            'logo' => $settings->logo,
        ]);
    }

    private function createSchema(): void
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

        Schema::create('village_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('village_name', 150);
            $table->string('village_code', 50)->nullable();
            $table->string('district', 150)->nullable();
            $table->string('regency', 150)->nullable();
            $table->string('province', 150)->nullable();
            $table->text('office_address')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('logo')->nullable();
            $table->timestamps();
        });
    }
}

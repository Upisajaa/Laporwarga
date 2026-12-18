<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Tests\TestCase;

class PasswordResetFlowTest extends TestCase
{
    public function test_reset_request_stores_a_token_and_sends_a_mail(): void
    {
        $this->createUsersTable();
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('status', 'Jika akun dengan email tersebut tersedia, tautan reset akan dikirim.');

        $this->assertSame(true, Cache::has('password-reset:'.$user->id));
        $this->assertSame(1, Mail::mailer()->getSymfonyTransport()->messages()->count());
    }

    public function test_valid_reset_link_updates_the_password_and_is_consumed(): void
    {
        $this->createUsersTable();
        $user = User::factory()->create();
        $token = Str::random(64);
        Cache::put('password-reset:'.$user->id, Hash::make($token), now()->addMinutes(30));
        $url = URL::temporarySignedRoute(
            'password.reset',
            now()->addMinutes(30),
            ['user' => $user->id, 'token' => $token],
        );

        $this->get($url)->assertOk();
        $this->post($url, [
            'password' => 'NewStrongPass123',
            'password_confirmation' => 'NewStrongPass123',
        ])->assertRedirect(route('login'));

        $this->assertSame(true, Hash::check('NewStrongPass123', $user->fresh()->password));
        $this->assertSame(false, Cache::has('password-reset:'.$user->id));
    }

    public function test_reset_link_is_rejected_when_token_does_not_match(): void
    {
        $this->createUsersTable();
        $user = User::factory()->create();
        Cache::put('password-reset:'.$user->id, Hash::make('different-token'), now()->addMinutes(30));
        $url = URL::temporarySignedRoute(
            'password.reset',
            now()->addMinutes(30),
            ['user' => $user->id, 'token' => 'presented-token'],
        );

        $this->get($url)->assertForbidden();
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

<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('laporwarga:create-admin')]
#[Description('Create the first LaporWarga village administrator interactively')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        if (User::query()->where('role', 'admin')->exists()) {
            $this->error('Admin desa sudah tersedia. Gunakan panel admin untuk mengelola akun berikutnya.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Nama admin'));
        $email = trim((string) $this->ask('Email admin'));
        $phone = trim((string) $this->ask('Nomor HP admin'));
        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '') {
            $this->error('Nama, email yang valid, dan nomor HP wajib diisi.');

            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->orWhere('phone', $phone)->exists()) {
            $this->error('Email atau nomor HP sudah digunakan.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Kata sandi (minimal 8 karakter)');
        if (mb_strlen($password) < 8 || $password !== (string) $this->secret('Ulangi kata sandi')) {
            $this->error('Kata sandi tidak valid atau konfirmasi tidak cocok.');

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => $password,
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->info('Admin desa berhasil dibuat.');

        return self::SUCCESS;
    }
}

<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:create-superadmin {email} {name} {--password=}', function (string $email, string $name) {
    $password = $this->option('password') ?: $this->secret('Masukkan password SuperAdmin (minimal 10 karakter)');

    if (!is_string($password) || strlen($password) < 10) {
        $this->error('Password minimal harus 10 karakter.');
        return 1;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Format email tidak valid.');
        return 1;
    }

    $user = User::updateOrCreate(
        ['email' => $email],
        [
            'name' => $name,
            'password' => Hash::make($password),
            'role' => 'superadmin',
            'tenant_id' => null,
        ]
    );

    $this->info("SuperAdmin berhasil disimpan: {$user->email}");
    return 0;
})->purpose('Buat atau perbarui akun SuperAdmin secara aman di production');

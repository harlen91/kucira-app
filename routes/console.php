<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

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
            'email_verified_at' => now(),
        ]
    );

    $this->info("SuperAdmin berhasil disimpan: {$user->email}");
    return 0;
})->purpose('Buat atau perbarui akun SuperAdmin secara aman di production');

Artisan::command('app:test-mail {to}', function (string $to) {
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $this->error('Format email tujuan tidak valid.');
        return 1;
    }

    try {
        Mail::send('emails.test-smtp', ['recipient' => $to], function ($message) use ($to) {
            $message->to($to)
                ->subject('Uji Koneksi SMTP — ' . config('app.name', 'Kucira'));
        });

        $this->info("Email uji berhasil dikirim ke {$to} melalui " . config('mail.mailers.smtp.host') . ':' . config('mail.mailers.smtp.port'));
        return 0;
    } catch (\Throwable $e) {
        $this->error('Gagal mengirim email uji: ' . $e->getMessage());
        return 1;
    }
})->purpose('Kirim email uji untuk memverifikasi konfigurasi SMTP');

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            Log::error('Password reset email failed', [
                'email' => $request->email,
                'error' => $e->getMessage(),
            ]);

            return back()->withInput()->with(
                'error',
                'Gagal mengirim email reset password. Silakan coba beberapa saat lagi atau hubungi support.'
            );
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withInput()->with(
                'error',
                'Mohon tunggu 1 menit sebelum meminta tautan reset password lagi.'
            );
        }

        // Pesan seragam agar tidak membocorkan status registrasi email
        return back()->with(
            'status',
            'Jika alamat email tersebut terdaftar di Kucira, tautan reset password telah dikirim ke kotak masuk Anda. Silakan cek Inbox atau folder Spam.'
        );
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with(
                'status',
                'Password Anda berhasil diperbarui. Silakan masuk dengan password baru.'
            );
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Tautan reset password tidak valid atau sudah kedaluwarsa. Silakan ajukan permintaan baru.',
            ]);
    }
}

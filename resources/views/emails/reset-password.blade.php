@extends('emails.layout')

@section('title', 'Reset Password Akun — Kucira')
@section('preheader', 'Kami menerima permintaan untuk mengatur ulang password akun Kucira Anda.')

@section('content')
    <h1 style="margin: 0 0 12px 0; font-size: 22px; font-weight: 700; color: #0f172a; line-height: 1.3;">
        Permintaan Reset Password
    </h1>

    <p style="margin: 0 0 16px 0;">
        Halo <strong>{{ $user->name }}</strong>,
    </p>

    <p style="margin: 0 0 24px 0;">
        Kami menerima permintaan untuk mengatur ulang password akun <strong>Kucira</strong> yang terhubung dengan email <strong>{{ $user->email }}</strong>. Klik tombol di bawah ini untuk membuat password baru Anda.
    </p>

    <!-- CTA Button -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin: 0 0 24px 0;">
        <tr>
            <td align="center">
                <a href="{{ $resetUrl }}" target="_blank" style="display: inline-block; background-color: #0F5257; color: #FFFFFF; font-size: 15px; font-weight: 700; text-decoration: none; padding: 14px 36px; border-radius: 8px;">
                    Atur Ulang Password
                </a>
            </td>
        </tr>
    </table>

    <!-- Security callout -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #FEF3C7; border-left: 4px solid #B45309; border-radius: 4px; margin: 0 0 20px 0;">
        <tr>
            <td style="padding: 12px 16px; font-size: 13px; color: #92400E; line-height: 1.55;">
                <strong>Peringatan Keamanan:</strong>
                <ul style="margin: 6px 0 0 16px; padding: 0;">
                    <li style="margin-bottom: 4px;">Tautan ini hanya berlaku selama <strong>{{ $expireMinutes }} menit</strong> dan hanya dapat digunakan satu kali.</li>
                    <li>Jika Anda tidak merasa meminta reset password, <strong>abaikan email ini</strong> — password akun Anda tetap aman dan tidak berubah.</li>
                </ul>
            </td>
        </tr>
    </table>

    <!-- Fallback URL -->
    <p style="margin: 0 0 6px 0; font-size: 12px; color: #64748b;">
        Jika tombol di atas tidak dapat diklik, salin dan tempel tautan berikut ke browser Anda:
    </p>
    <p style="margin: 0; font-size: 12px; background-color: #FAF8F4; border: 1px solid #E2DDD2; border-radius: 6px; padding: 10px 12px; word-break: break-all; color: #0F5257;">
        <a href="{{ $resetUrl }}" style="color: #0F5257; text-decoration: none;">{{ $resetUrl }}</a>
    </p>
@endsection

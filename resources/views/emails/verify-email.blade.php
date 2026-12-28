@extends('emails.layout')

@section('title', 'Konfirmasi Pendaftaran Akun — Kucira')
@section('preheader', 'Satu langkah lagi untuk mengaktifkan akun outlet laundry Anda dan memulai Free Trial 14 Hari di Kucira.')

@section('content')
    <h1 style="margin: 0 0 12px 0; font-size: 22px; font-weight: 700; color: #0f172a; line-height: 1.3;">
        Konfirmasi Email Pendaftaran Anda
    </h1>

    <p style="margin: 0 0 16px 0;">
        Halo <strong>{{ $user->name }}</strong>,
    </p>

    <p style="margin: 0 0 20px 0;">
        Terima kasih telah mendaftar di <strong>Kucira</strong>. Satu langkah lagi untuk mengaktifkan akun Anda dan mulai mengelola operasional kasir, cetak struk thermal, serta laporan laba rugi laundry secara otomatis.
    </p>

    <!-- Account summary card -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; margin: 0 0 24px 0;">
        <tr>
            <td style="padding: 16px 20px;">
                <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: #64748b; margin-bottom: 10px;">
                    Ringkasan Akun Anda
                </div>
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size: 14px; color: #1e293b;">
                    <tr>
                        <td style="padding: 4px 0; color: #64748b; width: 40%;">Nama Outlet</td>
                        <td style="padding: 4px 0; font-weight: 600;">{{ $tenant->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 0; color: #64748b;">Email Login</td>
                        <td style="padding: 4px 0; font-weight: 600;">{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 0; color: #64748b;">Paket Aktif</td>
                        <td style="padding: 4px 0;">
                            <span style="display: inline-block; background-color: #dbeafe; color: #1d4ed8; font-size: 12px; font-weight: 700; padding: 2px 10px; border-radius: 999px;">
                                Free Trial 14 Hari
                            </span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- CTA Button -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin: 0 0 24px 0;">
        <tr>
            <td align="center">
                <a href="{{ $verificationUrl }}" target="_blank" style="display: inline-block; background-color: #2563eb; color: #ffffff; font-size: 15px; font-weight: 700; text-decoration: none; padding: 14px 32px; border-radius: 8px; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);">
                    Konfirmasi Email &amp; Aktifkan Akun
                </a>
            </td>
        </tr>
    </table>

    <!-- Info notice -->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #eff6ff; border-left: 4px solid #2563eb; border-radius: 4px; margin: 0 0 20px 0;">
        <tr>
            <td style="padding: 12px 16px; font-size: 13px; color: #1e40af; line-height: 1.55;">
                Tautan konfirmasi ini berlaku selama <strong>{{ $expireMinutes }} menit</strong>. Jika Anda tidak merasa mendaftar di Kucira, abaikan email ini dan akun tersebut tidak akan diaktifkan.
            </td>
        </tr>
    </table>

    <!-- Fallback URL -->
    <p style="margin: 0 0 6px 0; font-size: 12px; color: #64748b;">
        Jika tombol di atas tidak dapat diklik, salin dan tempel tautan berikut ke browser Anda:
    </p>
    <p style="margin: 0; font-size: 12px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 12px; word-break: break-all; color: #2563eb;">
        <a href="{{ $verificationUrl }}" style="color: #2563eb; text-decoration: none;">{{ $verificationUrl }}</a>
    </p>
@endsection

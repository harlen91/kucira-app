@extends('emails.layout')

@section('title', 'Uji Koneksi SMTP — Kucira')
@section('preheader', 'Konfigurasi email SMTP SSL/TLS Kucira berhasil terhubung.')

@section('content')
    <h1 style="margin: 0 0 12px 0; font-size: 22px; font-weight: 700; color: #0f172a; line-height: 1.3;">
        Koneksi Email SMTP Berhasil!
    </h1>

    <p style="margin: 0 0 16px 0;">
        Email ini dikirim sebagai pengujian koneksi SMTP SSL/TLS untuk aplikasi <strong>Kucira</strong> ke alamat <strong>{{ $recipient }}</strong>.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #ecfdf5; border-left: 4px solid #10b981; border-radius: 4px; margin: 0;">
        <tr>
            <td style="padding: 12px 16px; font-size: 13px; color: #065f46; line-height: 1.55;">
                Konfigurasi email keluar (konfirmasi pendaftaran &amp; reset password) sudah aktif dan siap digunakan.
            </td>
        </tr>
    </table>
@endsection

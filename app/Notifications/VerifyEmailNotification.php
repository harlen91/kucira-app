<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends VerifyEmail
{
    /**
     * Build the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);
        $expireMinutes = (int) config('auth.verification.expire', 60);

        return (new MailMessage)
            ->subject('Konfirmasi Pendaftaran & Aktivasi Akun — ' . config('app.name', 'Kucira'))
            ->view('emails.verify-email', [
                'user' => $notifiable,
                'tenant' => $notifiable->tenant,
                'verificationUrl' => $verificationUrl,
                'expireMinutes' => $expireMinutes,
            ]);
    }
}

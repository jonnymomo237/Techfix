<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordResetCodeNotification extends Notification
{
    use Queueable;

    public string $code;

    public function __construct(string $code)
    {
        $this->code = $code;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(__('Password Reset Verification Code'))
            ->line(__('A request was received to reset your password.'))
            ->line(__('Use the code below to verify your identity and choose a new password.'))
            ->line("{$this->code}")
            ->line(__('This code will expire in 30 minutes.'))
            ->action(__('Reset Password'), url(route('password.reset', ['email' => $notifiable->email], false)))
            ->line(__('If you did not request a password reset, no further action is required.'));
    }
}

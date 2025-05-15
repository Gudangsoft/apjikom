<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class EmailVerifyAccount extends VerifyEmail
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }


    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->greeting(__('mail.verification.greeting',['web'=>config('app.name')]))
            ->subject(__('mail.verification.subject',['web'=>config('app.name')]))
            ->line(new HtmlString(__('mail.verification.guide')))
            ->action(__('mail.verification.button_label'),$verificationUrl)
            ->line(__('mail.verification.footer'));
    }

}

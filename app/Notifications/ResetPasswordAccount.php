<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class ResetPasswordAccount extends ResetPassword
{

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {

        $url =$this->resetUrl($notifiable);

        return (new MailMessage)
                ->subject(__('mail.reset_password.subject',['web'=>config('app.name')]))
                ->greeting(__('mail.reset_password.greeting'))
                ->line(new HtmlString(__('mail.reset_password.guide',['count' => config('auth.passwords.'.config('auth.defaults.passwords').'.expire')])))
                ->action(__('mail.reset_password.button_label'),$url);
    }

}

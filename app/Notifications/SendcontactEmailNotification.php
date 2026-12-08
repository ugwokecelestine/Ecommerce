<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendcontactEmailNotification extends Notification
{
    use Queueable;

    /**
     * $details comes from the controller:
     * greeting, firstline, body, button, url, lastline
     */
    public function __construct(public array $details)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->greeting($this->details['greeting'] ?? 'Hello')
            ->line($this->details['firstline'] ?? '')
            ->line($this->details['body'] ?? '');

        // action() needs both a button text and a URL, so only add it when both were filled in
        if (!empty($this->details['button']) && !empty($this->details['url'])) {
            $mail->action($this->details['button'], $this->details['url']);
        }

        return $mail->line($this->details['lastline'] ?? '');
    }
}

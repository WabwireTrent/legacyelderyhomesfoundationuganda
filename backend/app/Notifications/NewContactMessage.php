<?php

namespace App\Notifications;

use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewContactMessage extends Notification
{
    use Queueable;

    public function __construct(public Contact $contact) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New contact message: '.$this->contact->subject)
            ->greeting('Hello '.$notifiable->name)
            ->line('A new message arrived through the website contact form:')
            ->line('From: '.$this->contact->name.' <'.$this->contact->email.'>')
            ->lineIf(filled($this->contact->phone), 'Phone: '.$this->contact->phone)
            ->line('Message:')
            ->line($this->contact->message);
    }
}

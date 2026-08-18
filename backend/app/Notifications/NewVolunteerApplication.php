<?php

namespace App\Notifications;

use App\Models\VolunteerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewVolunteerApplication extends Notification
{
    use Queueable;

    public function __construct(public VolunteerApplication $application) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New volunteer application: '.$this->application->first_name.' '.$this->application->last_name)
            ->greeting('Hello '.$notifiable->name)
            ->line('A new volunteer application has been submitted.')
            ->line('Name: '.$this->application->first_name.' '.$this->application->last_name)
            ->line('Email: '.$this->application->email)
            ->lineIf(filled($this->application->phone), 'Phone: '.$this->application->phone)
            ->action('Review application', url('/admin/volunteers/applications/'.$this->application->id));
    }
}

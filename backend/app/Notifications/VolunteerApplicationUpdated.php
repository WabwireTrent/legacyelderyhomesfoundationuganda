<?php

namespace App\Notifications;

use App\Models\VolunteerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VolunteerApplicationUpdated extends Notification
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
            ->subject('Your volunteer application — '.config('app.name'))
            ->greeting('Dear '.$this->application->first_name)
            ->line('Thank you for your interest in volunteering with us.')
            ->line('Your application status is now: **'.strtoupper($this->application->status).'**.')
            ->lineIf(filled($this->application->review_notes), 'Our team added this note: '.$this->application->review_notes)
            ->line('We will be in touch with the next steps. Thank you for caring for our elders.');
    }
}

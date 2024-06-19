<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AgencyDeletedNotification extends Notification
{
    use Queueable;

    public mixed $feedbackUrl;

    /**
     * Create a new notification instance.
     */
    public function __construct($feedbackUrl)
    {
        $this->feedbackUrl = $feedbackUrl;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Your ".config('app.name', 'TripCart')." Account has been successfully deleted!")
            ->markdown("mail.agency-deleted-email", [
                'notifiable' =>$notifiable,
                'feedbackUrl' => $this->feedbackUrl
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}

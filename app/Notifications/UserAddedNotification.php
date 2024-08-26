<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserAddedNotification extends Notification
{
    use Queueable;

    public mixed $authUser;
    public mixed $agency;
    public mixed $url;
    public mixed $user;
    /**
     * Create a new notification instance.
     */
    public function __construct($authUser, $user, $agency, $url)
    {
        $this->authUser = $authUser;
        $this->agency = $agency;
        $this->url = $url;
        $this->user = $user;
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
            ->markdown('mail.user-added-email', [
                'authUser' => $this->authUser,
                'user' => $this->user,
                'agency' => $this->agency,
                'url' => $this->url
            ])
            ->subject("You’re invited to join {$this->agency->title}");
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

<?php

namespace App\Notifications;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TrialNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected $type; // '1_week', 'same_day', 'expired'
    protected $agency;

    public function __construct($agency, $type)
    {
        $this->type = $type;
        $this->agency = $agency;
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
        $appName = config('app.name', 'Tripcart');
        $subject = match ($this->type) {
            '1_week' => 'Your trial ends in 7 days!',
            'same_day' => "Your $appName access expires today!",
            'expired' => 'Your website will be deleted in 29 days!',
            'deletion_warning' => 'Your website is set to be deleted tomorrow!',
            '7_day_deletion_warning' => 'Only a week before your website gets deleted!',
            default => 'Trial notification',
        };
        $mailView = match ($this->type) {
            '1_week' => 'mail.7-days-before-trial-expire',
            'same_day' => "mail.same-day-trial-expire",
            'expired' => 'mail.next-day-after-trial-expires',
            'deletion_warning' => 'mail.day-before-website-deletion',
            '7_day_deletion_warning' => 'mail.7-day-before-website-deletion',
            default => 'mail.7-days-before-trial-expire',
        };
        return (new MailMessage)
            ->subject($subject)
            ->markdown($mailView, [
                'notifiable' => $notifiable,
                'trial_ends_at' => Carbon::parse($this->agency->trial_ends_at)->format('d M, Y'),
                'type' => $this->type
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

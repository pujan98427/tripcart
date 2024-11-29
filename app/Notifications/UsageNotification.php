<?php

namespace App\Notifications;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UsageNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected $agency;
    protected $usageType;
    protected $usages;
    protected $threshold;
    protected $currentUsage;

    public function __construct($agency, $usageType, $usages, $threshold, $currentUsage)
    {
        $this->agency = $agency;
        $this->usageType = $usageType;
        $this->usages = $usages;
        $this->threshold = $threshold;
        $this->currentUsage = $currentUsage;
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
        $subject = match ($this->usageType) {
            'email_usages' => 'Your email will be full soon!',
            'storage_usages' => "Your website storage is almost at its limit!",
            default => 'Usages notification',
        };
        $mailView = match ($this->usageType) {
            'email_usages' => 'mail.email-is-about-to-be-full',
            'storage_usages' => 'mail.storage-is-about-to-be-full',
            default => '',
        };
        return (new MailMessage)
            ->subject($subject)
            ->markdown($mailView, [
                'notifiable' => $notifiable,
                'currentUsage' => $this->currentUsage,
                'usageType' => $this->usageType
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

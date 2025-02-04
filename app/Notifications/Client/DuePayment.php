<?php

namespace App\Notifications\Client;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DuePayment extends Notification
{
    use Queueable;

    public $traveller_name, $paymentDetail, $booking, $paymentProcessorName, $endsOn, $trip, $currency, $to;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        $traveller_name,
        $paymentDetail,
        $booking,
        $paymentProcessorName,
        $endsOn,
        $trip,
        $currency,
        $to = 'client'
    ) {
        $this->traveller_name        = $traveller_name;
        $this->paymentDetail         = $paymentDetail;
        $this->booking               = $booking;
        $this->paymentProcessorName  = $paymentProcessorName;
        $this->endsOn                = $endsOn;
        $this->trip                  = $trip;
        $this->currency              = $currency;
        $this->to                    = $to;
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
        $markDown = $this->to == 'client' ? 'mail.client-due-payment' : 'mail.admin-due-payment';

        return (new MailMessage)
            ->subject("Your Payment is Complete")
            ->markdown($markDown, [
                'traveller_name'   => $this->traveller_name,
                'payment'          => $this->paymentDetail,
                'booking'          => $this->booking,
                'paymentProcessor' => $this->paymentProcessorName,
                'endsOn'           => $this->endsOn,
                'trip'             => $this->trip,
                'currency'         => $this->currency,
                'agency'           => $this->booking->agency,
            ]);
    }
}

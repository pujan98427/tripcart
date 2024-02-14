<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ClientBookingDetails extends Notification
{
    use Queueable;
    public $traveller_name,$paymentDetail,$booking,$paymentProcessorName,$endsOn,$trip,$travellerSumAmount,$extraServiceSumAmount;
    /**
     * Create a new notification instance.
     */
    public function __construct($traveller_name,$paymentDetail,$booking,$paymentProcessorName,$endsOn,$trip,$travellerSumAmount,$extraServiceSumAmount)
    {
        $this->traveller_name = $traveller_name;
        $this->paymentDetail = $paymentDetail;
        $this->booking = $booking;
        $this->paymentProcessorName = $paymentProcessorName;
        $this->endsOn = $endsOn;
        $this->trip = $trip;
        $this->travellerSumAmount = $travellerSumAmount;
        $this->extraServiceSumAmount = $extraServiceSumAmount;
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
                    ->subject("Congratulation on your booking here is the mail for it.")
                    ->markdown('mail.client-booking',[
                        'traveller_name' => $this->traveller_name,
                        'payment' => $this->paymentDetail,
                        'booking' => $this->booking,
                        'paymentProcessor' => $this->paymentProcessorName,
                        'endsOn' => $this->endsOn,
                        'trip' => $this->trip,
                        'travellerSum' => $this->travellerSumAmount,
                        'extraServiceSum' => $this->extraServiceSumAmount]);
    }
}

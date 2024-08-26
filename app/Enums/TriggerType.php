<?php

namespace App\Enums;

enum TriggerType: string
{
    case BookingConfirmed = 'booking_confirmed';
    case PaymentPending = 'payment_pending';
}

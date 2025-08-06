<?php

namespace App\Enums;

enum WebhookEvents: string
{
    case BOOKING_CREATED = 'booking.created';
    case BOOKING_UPDATED = 'booking.updated';
    case PAYMENT_CREATED = 'payment.created';
    case PAYMENT_UPDATED = 'payment.updated';
    case PAYMENT_COMPLETED = 'payment.completed';
    case FORM_SUBMITTED = 'form.submitted';
    case PENDING = 'pending';
    case SENT = 'sent';
    case FAILED = 'failed';
}

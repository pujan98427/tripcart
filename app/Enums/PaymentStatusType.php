<?php

namespace App\Enums;

enum PaymentStatusType: string
{
    case STARTED = 'started';
    case PENDING = 'pending';
    case COMPLETED = 'completed';
    case CANCELED = 'canceled';
    case PROCESSING = 'processing';
}

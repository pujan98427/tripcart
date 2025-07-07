<?php

namespace App\Enums;

enum PaymentStatusType: string
{
    case STARTED = 'started';
    case PENDING = 'pending';
    case COMPLETED = 'completed';
    case CANCELED = 'canceled';
    case PROCESSING = 'processing';
    case EXPIRED = 'expired';
    case PAUSED = 'paused';
    case RESUMED = 'resumed';
    case SCHEDULED = 'scheduled';
    case REFUNDED = 'refunded';
    case PARTIALLY_REFUNDED = 'partially_refunded';
    case PARTIALLY_PAID = 'partially_paid';
    case FAILED = 'failed';
    case INCOMPLETE = 'incomplete';
    case DELETED = 'deleted';
}

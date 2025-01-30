<?php

namespace App\Enums;

enum PaymentGatewayCredentialFieldKeyType: string
{
    case PUBLIC = 'public';
    case SECRET = 'secret';
    case PROFILE_ID = 'profile_id';
    case WEBHOOK_VERIFICATION_TOKEN = 'webhook_verification_token';
}

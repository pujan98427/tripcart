<?php

namespace App\Enums;

enum PaymentGatewayCredentialFieldKeyType: string
{
    case PUBLIC = 'public';
    case SECRET = 'secret';
}

<?php

namespace App\Enums;

enum PaymentGatewayCredentialFieldKeyType: string
{
    case PUBLIC = 'public';
    case SECRET = 'secret';
    case PROFILE_ID = 'profile_id';
    case API_KEY = 'api_key';
    case ENCRYPTION_KEY_ID = 'encryption_key_id';
    case OFFICE_ID = 'office_id';
    case MERCHANT_SIGNING_PRIVATE_KEY = 'merchant_signing_private_key';
    case MERCHANT_DECRYPTION_PRIVATE_KEY = 'merchant_decryption_private_key';
    case PACO_SIGNING_PUBLIC_KEY = 'paco_signing_public_key';
    case PACO_ENCRYPTION_PUBLIC_KEY = 'paco_encryption_public_key';
    case PAP_INFO = 'pap_info';
    case OPR_KEY = 'opr_key';
    case KEY_ID = 'key_id';
    case MERCHANT_ID = 'merchant_id';
    case CLIENT_KEY = 'client_key';
    case SERVER_KEY = 'server_key';
}

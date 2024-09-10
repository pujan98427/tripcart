<?php

namespace App\Enums;

enum DepositType: string
{
    case PERCENT = 'percent';
    case FIXED_AMOUNT = 'fixed_amount';
}

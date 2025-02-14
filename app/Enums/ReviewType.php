<?php

namespace App\Enums;

enum ReviewType: string
{
    case GOOGLE = 'google';
    case TRUSTPILOT = 'trustpilot';
    case TRIPADVISOR = 'tripadvisor';
} 
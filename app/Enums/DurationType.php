<?php

namespace App\Enums;

enum DurationType: string
{
    case HOUR = 'Hour';
    case DAY = 'Day';
    case WEEK = 'Week';
    case MONTH = 'Month';
}

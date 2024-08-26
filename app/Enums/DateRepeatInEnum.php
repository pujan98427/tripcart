<?php

namespace App\Enums;

enum DateRepeatInEnum: string
{
    case DAILY = 'daily';
    case WEEKLY = 'weekly';
    case MONTHLY = 'monthly';
    case YEARLY = 'yearly';

    /**
     * Method provides backed values as an array
     *
     * @return array<string>
     */
    public static function toArray(): array
    {
        return array_column(DateRepeatInEnum::cases(), 'value');
    }

    public static function whenSpecificRequired(): array
    {
        return [
            self::WEEKLY->value,
            self::MONTHLY->value
        ];
    }
}

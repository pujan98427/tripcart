<?php

namespace App\Enums;

enum SellingType: string
{
    case PER_PERSON = 'per_person';
    case PER_GROUP = 'per_group';

    /**
     * Method provides backed values as an array
     *
     * @return array<string>
     */
    public static function toArray(): array
    {
        return array_column(SellingType::cases(), 'value');
    }
}
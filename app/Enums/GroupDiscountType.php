<?php

namespace App\Enums;

enum GroupDiscountType: string
{
    case GROUP_RANGE_DISCOUNT = 'group_range_discount';
    case GROUP_SIZE_DISCOUNT = 'group_size_discount';

    /**
     * Method provides backed values as an array
     *
     * @return array<string>
     */
    public static function toArray(): array
    {
        return array_column(GroupDiscountType::cases(), 'value');
    }
}

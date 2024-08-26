<?php

namespace App\Enums;

enum FaqType: string
{
    case SUBTITLE = 'subtitle';
    case FAQ = 'faq';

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
<?php

namespace App\Enums;

enum UserType: string
{
    case ADMIN = 'admin';
    case MAINTAINER = 'maintainer';
    case TRAVELADMIN = 'travel_admin';
    case TRAVELAGENT = 'travel_agent';
    case USER = 'user';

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

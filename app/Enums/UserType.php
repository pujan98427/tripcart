<?php

namespace App\Enums;

enum UserType: string
{
    case ADMIN = 'admin';
    case MAINTAINER = 'maintainer';
    case TRAVELADMIN = 'travel_admin';
    case TRAVELAGENT = 'travel_agent';
    case USER = 'user';
}

<?php

namespace App\Enums;

enum SellingType: string
{
    case PER_PERSON = 'per_person';
    case PER_GROUP = 'per_group';
}
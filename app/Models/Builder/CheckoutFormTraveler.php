<?php

namespace App\Models\Builder;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckoutFormTraveler extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'type',
        'form_fields',
    ];
}

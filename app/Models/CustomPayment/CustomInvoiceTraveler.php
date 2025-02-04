<?php

namespace App\Models\CustomPayment;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomInvoiceTraveler extends Model
{
    use HasFactory;
    protected $fillable = ['custom_invoice_id', 'honorific', 'first_name', 'last_name', 'email', 'notes', 'is_lead_traveler', 'payment_code','nationality','phone_number','dob'];

    protected $casts = [
        'dob'=>'datetime'
    ];
}

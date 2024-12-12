<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'page', 'date', 'other_details', 'custom_form_id'];

    protected $casts = [
        'other_details' => 'array', // Automatically cast JSON to array
    ];
}

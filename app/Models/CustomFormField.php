<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomFormField extends Model
{
    use HasFactory;
    protected $fillable = [
        'custom_form_id',
        'label',
        'type',
        'is_required',
        'Placeholder',
        'description',
        'is_active',
    ];
}

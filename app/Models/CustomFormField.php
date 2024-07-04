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
        'slug',
        'type',
        'is_required',
        'Placeholder',
        'hint',
        'options',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'is_active' => 'boolean',
        'options' => 'array',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomFormSetting extends Model
{
    use HasFactory;
    protected $fillable = [
        'custom_form_id',
        'admin_notification_to_address',
        'admin_notification_subject',
        'from_name',
        'from_address',
        'reply_to',
        'email_subject',
        'email_message',
        'confirmation_message',
    ];

    protected $casts = [
        'admin_notification_to_address' => 'array',
    ];
    
    public function customForm()
    {
        return $this->belongsTo(CustomForm::class);
    }
}

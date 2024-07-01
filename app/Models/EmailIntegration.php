<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailIntegration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agency_id',
        'integration_type',
        'sender_name',
        'sender_email',
    ];

    protected $casts = [
        'brevo' => 'Brevo',
        'send_grid' => 'SendGrid',
        'other' => 'SMTP',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

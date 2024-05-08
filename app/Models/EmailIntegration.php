<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailIntegration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'integration_type',
        'sender_name',
        'sender_email',
    ];

    protected $casts = [
        'brevo' => 'Brevo',
        'send_in_grid' => 'SendInGrid',
        'other' => 'SMTP',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

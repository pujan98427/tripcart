<?php

namespace App\Models\Webhook;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'webhook_id', 'event', 'payload', 'response', 'status', 'error_message'
    ];

    protected $casts = [
        'payload' => 'array',
    ];
}

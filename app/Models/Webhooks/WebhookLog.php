<?php

namespace App\Models\Webhooks;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'webhook_id',
        'event',
        'payload',
        'http_status',
        'response',
    ];
}

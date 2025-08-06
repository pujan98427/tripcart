<?php

namespace App\Models\Webhook;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'webhook_event_id', 'response', 'status_code', 'error_message'
    ];

    public function webhookEvent()
    {
        return $this->belongsTo(WebhookEvent::class);
    }
}

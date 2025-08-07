<?php

namespace App\Models\Webhook;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookEvent extends Model
{
    use HasFactory;
    protected $fillable = ['agency_id', 'webhook_id', 'event', 'eventable_id', 'eventable_type', 'payload', 'status'];

    protected $casts = [
        'payload' => 'array',
    ];

    public function webhook()
    {
        return $this->belongsTo(Webhook::class);
    }

    public function eventable()
    {
        return $this->morphTo();
    }

    public function logs()
    {
        return $this->hasMany(WebhookLog::class);
    }
}

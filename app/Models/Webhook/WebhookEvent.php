<?php

namespace App\Models\Webhook;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookEvent extends Model
{
    use HasFactory;
    protected $fillable = ['webhook_id', 'event', 'eventable_id', 'eventable_type'];

    public function webhook()
    {
        return $this->belongsTo(Webhook::class);
    }

    public function eventable()
    {
        return $this->morphTo();
    }
}

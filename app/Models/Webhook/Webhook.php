<?php

namespace App\Models\Webhook;

use App\Models\Agency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Webhook extends Model
{
    use HasFactory;

    protected $fillable = ['agency_id', 'url', 'access_type', 'is_active', 'error_count'];

    protected $casts = [
        'access_type' => 'array',
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function events()
    {
        return $this->hasMany(WebhookEvent::class);
    }

    public function logs()
    {
        return $this->hasMany(WebhookLog::class);
    }
}

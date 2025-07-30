<?php

namespace App\Models\Webhooks;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Webhook extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'url',
        'events',
        'access_credential_id',
        'is_active',
        'retry_count',
    ];

    protected $casts = [
        'events' => 'array',
    ];

    public function accessCredential()
    {
        return $this->belongsTo(AccessCredential::class);
    }
}

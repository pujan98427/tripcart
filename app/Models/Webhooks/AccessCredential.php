<?php

namespace App\Models\Webhooks;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessCredential extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'api_key',
        'api_secret',
        'is_active',
    ];

}

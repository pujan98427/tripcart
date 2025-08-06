<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessCredential extends Model
{
    use HasFactory;
    protected $fillable = ['uuid', 'agency_id', 'name', 'access_type', 'api_key', 'api_secret', 'is_active'];

    protected $casts = [
        'access_type' => 'array',
        'is_active' => 'boolean',
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}

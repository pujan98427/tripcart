<?php

namespace App\Models\Webhooks;

use App\Models\Agency;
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

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function webhooks()
    {
        return $this->hasMany(Webhook::class);
    }

}

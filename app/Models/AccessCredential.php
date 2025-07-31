<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessCredential extends Model
{
    use HasFactory;
    protected $fillable = ['agency_id', 'name', 'api_key', 'api_secret', 'is_active'];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}

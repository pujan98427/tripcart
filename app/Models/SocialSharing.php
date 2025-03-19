<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialSharing extends Model
{
    use HasFactory;
    protected $table = 'social_sharing';
    protected $fillable = [
        'name',
        'enabled',
        'order',
        'agency_id',
    ];
    protected $casts = [
        'enabled' => 'boolean',
    ];
   

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}

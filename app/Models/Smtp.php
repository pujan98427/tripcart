<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Smtp extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agency_id',
        'host',
        'port',
        'username',
        'password',
        'encryption'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

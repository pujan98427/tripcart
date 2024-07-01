<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brevo extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agency_id',
        'api_key',
        'list_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

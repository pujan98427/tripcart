<?php

namespace App\Models\Client;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class ClientUser extends Model
{
    use HasFactory, Notifiable;
    protected $fillable = ['agency_id', 'name', 'email', 'password', 'slug', 'avatar', 'phone', 'email_verified_at', 'last_login_at', 'is_active','remember_token'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
}

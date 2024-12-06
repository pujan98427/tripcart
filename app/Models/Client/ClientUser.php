<?php

namespace App\Models\Client;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class ClientUser extends Model
{
    use HasFactory, Notifiable;
    protected $fillable = ['name', 'email', 'password', 'slug', 'avatar', 'phone', 'email_verified_at', 'last_login_at', 'is_active'];
}

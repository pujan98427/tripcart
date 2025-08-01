<?php

namespace App\Models\Client;

use App\Models\Agency;
use App\Models\BookingTraveller;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class ClientUser extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = ['agency_id', 'name', 'email', 'password', 'slug', 'avatar', 'phone', 'email_verified_at', 'last_login_at', 'is_active', 'remember_token'];
    // protected $visible = ['agency_id', 'name', 'email', 'slug', 'avatar', 'phone', 'last_login_at', 'is_active'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function clientUserAddress()
    {
        return $this->hasOne(ClientUserAddress::class);
    }

    public function bookingTraveller()
    {
        return $this->belongsTo(BookingTraveller::class, 'email', 'email');
    }
}

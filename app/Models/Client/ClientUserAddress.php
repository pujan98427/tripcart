<?php

namespace App\Models\Client;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
class ClientUserAddress extends Model
{
    protected $fillable = [
        'company_name',
        'billing_name',
        'billing_address',
        'city',
        'zip_postal',
        'tax_vat_no',
        'country',
        'country_id',
        'client_user_id',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    public function clientUser(): BelongsTo
    {
        return $this->belongsTo(ClientUser::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgencyCurrencySetting extends Model
{
    use HasFactory;

    public function provider()
    {
        return $this->belongsTo(CurrencyExchangeProvider::class, 'exchange_provider_id');
    }
}

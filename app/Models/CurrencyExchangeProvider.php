<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrencyExchangeProvider extends Model
{
    use HasFactory;
    protected $fillable = ['provider_name', 'provider_url', 'base_currency', 'exchange_rate', 'last_updated_at', 'link'];
}

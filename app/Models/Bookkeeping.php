<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Bookkeeping extends Model
{
    use HasFactory;

    protected $table = 'bookkeepings';

    protected $fillable = [
        'booking_id',
        'accountable_type',
        'accountable_id',
        'quantity',
        'base_price',
        'discount_amount'
    ];

    public function accountable(): MorphTo
    {
        return $this->morphTo();
    }
}

<?php

namespace App\Models;

use App\Enums\PaymentStatusType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'user_id',
        'amount',
    ];

    public function completedPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->where('status', PaymentStatusType::COMPLETED);
    }

}

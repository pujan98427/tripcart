<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class TripGroupDiscount extends Model
{
    use HasFactory;

    protected $table = 'trip_group_discounts';

    protected $fillable = [
        'group_name',
        'discountable_type',
        'discountable_id',
        'min_person',
        'max_person',
        'price',
        'is_active'
    ];

    public function discountable(): MorphTo
    {
        return $this->morphTo();
    }
}

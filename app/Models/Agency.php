<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Agency extends Model
{
    use HasFactory;

    protected $table = 'agencies';

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'travel_category_id'
    ];

    public function category(): HasOne
    {
        return $this->hasOne(TravelCategory::class);
    }
}

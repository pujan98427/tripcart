<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripFaq extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'faqable_id',
        'faqable_type',
        'order'
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

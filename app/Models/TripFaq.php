<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripFaq extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'trip_id'
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}

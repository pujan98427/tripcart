<?php

namespace App\Models;

use App\Traits\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TravelCategory extends Model
{
    use HasFactory, Sluggable;

    protected $table = 'travel_categories';

    protected $fillable = [
        'title',
        'slug',
        'disabled'
    ];
}

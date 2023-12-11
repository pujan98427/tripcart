<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripIncludeExclude extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $fillable = [
        'includes',
        'excludes',
        'trip_id'
    ];
}

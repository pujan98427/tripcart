<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sluggable;

class Trip extends Model
{
    use HasFactory, Sluggable;

    protected $guarded = ['id'];
}

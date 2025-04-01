<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomTourCategory extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'order', 'agency_id'];

    public function trips()
    {
        return $this->hasMany(Trip::class);
    }
}

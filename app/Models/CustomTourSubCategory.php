<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomTourSubCategory extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'order', 'custom_tour_category_id'];

    public function customTourCategory()
    {
        return $this->belongsTo(CustomTourCategory::class);
    }

    public function trips()
    {
        return $this->belongsToMany(Trip::class, 'category_tours', 'custom_tour_sub_category_id', 'trip_id');
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomTourCategory extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'slug', 'order', 'agency_id', 'icon'];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function subCategories()
    {
        return $this->hasMany(CustomTourSubCategory::class);
    }
    public function scopeUserAgency($query)
    {
        return $query->where('agency_id', userAgency('id'));
    }
}

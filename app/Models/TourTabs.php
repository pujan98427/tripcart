<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourTabs extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'name',
        'slug',
        'status',
        'order',
        'target_id',
        'is_default',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function customTourTabs() : HasMany
    {
        return $this->hasMany(CustomTourTab::class);
    }
}

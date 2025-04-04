<?php

namespace App\Models\Tour;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlobalExcludes extends Model
{
    use HasFactory;
    protected $fillable = ['agency_id', 'title', 'order'];

    public function scopeUserAgency($query)
    {
        return $query->where('agency_id', userAgency('id'));
    }
}

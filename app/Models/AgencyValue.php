<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgencyValue extends Model
{
    use HasFactory, Cacheable;

    protected $fillable = [
        'agency_id',
        'key',
        'value',
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}

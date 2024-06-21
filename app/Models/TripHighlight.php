<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripHighlight extends Model
{
    use HasFactory;

    protected $fillable = ['agency_id', 'description'];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}

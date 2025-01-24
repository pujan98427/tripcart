<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class ContactNumber extends Model
{
    use HasFactory;
    protected $fillable = ['agency_id', 'type', 'name', 'number', 'tagline'];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function gallery(): MorphOne
    {
        return $this->morphOne(Galleryable::class, 'galleryable');
    }
}

<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class ContactNumber extends Model
{
    use HasFactory, Cacheable;
    protected $fillable = ['agency_id', 'type', 'name', 'number', 'tagline', 'initial_message', 'sticky'];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function galleryable(): MorphOne
    {
        return $this->morphOne(Galleryable::class, 'galleryable');
    }
}

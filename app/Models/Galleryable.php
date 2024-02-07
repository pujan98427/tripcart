<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Galleryable extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function galleries()
    {
        return $this->morphToMany(Gallery::class, 'galleryable');
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Gallery::class, 'gallery_id');
    }
}

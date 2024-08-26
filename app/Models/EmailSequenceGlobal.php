<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class EmailSequenceGlobal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agency_id',
        'header_image',
        'footer_note',
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function galleries(): MorphToMany
    {
        return $this->morphToMany(Gallery::class, 'galleryable');
    }
}

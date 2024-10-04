<?php

namespace App\Models;

use App\Services\GalleryService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'image',
        'title',
        'caption',
        'user_id',
        'agency_id',
        'alt_text',
        'width',
        'height',
        'size',
        'full_path',
        'blur_hash',
        'thumbnail',
        'mobile_thumbnail',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function galleryable()
    {
        return $this->morphToMany(Galleryable::class, 'galleryable');
    }

    protected static function booted(): void
    {
        static::deleted(function (Gallery $gallery) {
            Storage::delete(GalleryService::getImageStoragePath() . DIRECTORY_SEPARATOR . $gallery->image);
            $thumbnailPath = str_replace('storage', 'public', $gallery->thumbnail);
            Storage::delete($thumbnailPath);
        });
    }
}

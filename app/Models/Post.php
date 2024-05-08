<?php

namespace App\Models;

use App\Enums\PageType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    use HasFactory;

    protected $casts = [
        'identifier' => PageType::class,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function postCategories(): BelongsToMany
    {
        return $this->belongsToMany(PostCategory::class);
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, "author_post", "post_id", "author_id");
    }
}


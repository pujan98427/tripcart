<?php

namespace App\Models;

use App\Enums\PageType;
use App\QueryFilters\SearchPost;
use App\QueryFilters\SearchStatus;
use App\QueryFilters\SearchCategory;
use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Routing\Pipeline;

class Post extends Model
{
    use HasFactory, Cacheable;

    protected $guarded = ["id"];

    protected $casts = [
        'identifier'     => PageType::class,
        'focus_keywords' => 'array',
        'is_sticky'      => 'boolean',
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

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, "author_id");
    }

    public function galleries(): MorphToMany
    {
        return $this->morphToMany(Gallery::class, 'galleryable');
    }

    public static function filteredPostList()
    {
        $posts = Post::query()
            ->with('galleries')
            ->select(['id', 'title', 'published_on', 'published', 'slug', 'status', 'description', 'created_at', 'is_sticky'])
            ->where('agency_id', userAgency('id'))
            ->orderBy('id', 'desc')
            ->latest();

        return app(Pipeline::class)
            ->send($posts)
            ->through([
                SearchPost::class,
                SearchStatus::class,
                SearchCategory::class,
            ])
            ->thenReturn()
            ->paginate(request()->input('perPage', 10));
    }

    public static function filteredPostListByUserId($userId)
    {
        $posts = Post::query()
            ->with('galleries')
            ->select(['id', 'title', 'slug', 'status', 'description', 'created_at'])
            ->where('agency_id', userAgency('id'))
            ->latest();

        return app(Pipeline::class)
            ->send($posts)
            ->through([
                SearchPost::class,
            ])
            ->thenReturn()
            ->paginate(request()->input('perPage', 10));
    }

    public function seoSetting(): MorphOne
    {
        return $this->morphOne(PageSeoSetting::class, 'seoable');
    }

    public function seoSocialSetting(): MorphMany
    {
        return $this->morphMany(PageSocialSeoSetting::class, 'seoable');
    }

    public function defaultImage(): MorphOne
    {
        return $this->morphOne(Galleryable::class, 'galleryable')->oldest();
    }

    public function scopeFilterByUserAgency($query)
    {
        return $query->where('agency_id', userAgency('id'));
    }
}

<?php

namespace App\Models;

use App\QueryFilters\SearchBlogPage;
use App\QueryFilters\SearchStatus;
use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Routing\Pipeline;

class BlogPage extends Model
{
    use HasFactory,Cacheable;
    protected $guarded = ["id"];
    protected $casts = [
        'focus_keywords' => 'array',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(BlogPage::class, 'parent_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, "author_id");
    }


    public function galleries(): MorphToMany
    {
        return $this->morphToMany(Gallery::class, 'galleryable');
    }

    public static function filteredBlogPageList()
    {
        $pages = BlogPage::query()
            ->with(['galleries', 'parent'])
            ->select(['id', 'title', 'slug', 'status', 'published', 'parent_id', 'author_id', 'published_on', 'description', 'created_at'])
            ->where('agency_id', userAgency('id'))
            ->latest();

        return app(Pipeline::class)
            ->send($pages)
            ->through([
                SearchBlogPage::class,
                SearchStatus::class,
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


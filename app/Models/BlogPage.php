<?php

namespace App\Models;

use App\Enums\PageType;
use App\QueryFilters\SearchBlogPage;
use App\QueryFilters\SearchPost;
use App\QueryFilters\SearchTrip;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Routing\Pipeline;

class BlogPage extends Model
{
    use HasFactory;
    protected $guarded = ["id"];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function galleries(): MorphToMany
    {
        return $this->morphToMany(Gallery::class, 'galleryable');
    }

    public static function filteredBlogPageList()
    {
        $pages = BlogPage::query()
            ->with('galleries')
            ->select(['id', 'title', 'slug', 'status', 'description', 'created_at'])
            ->whereUserId(auth()->id())
            ->latest();

        return app(Pipeline::class)
            ->send($pages)
            ->through([
                SearchBlogPage::class,
            ])
            ->thenReturn()
            ->paginate(request()->input('perPage', 10));
    }
}


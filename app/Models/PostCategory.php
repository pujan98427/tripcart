<?php

namespace App\Models;

use App\QueryFilters\SearchPostCategory;
use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Routing\Pipeline;

class PostCategory extends Model
{
    use HasFactory, Cacheable;
    protected $fillable = ['title', 'slug', 'user_id', 'agency_id'];
    protected $guarded = ["id"];

    public static function filteredPostCategoryList()
    {
        $posts = PostCategory::query()
            ->select(['id', 'title', 'slug', 'description', 'status', 'created_at', 'parent_id'])
            ->with([
                'galleries',
                'parentPostCategory',
                'childPostCategories' => function ($query) {
                    $query->withCount('posts');
                },
                'childPostCategories.galleries'
            ])
            ->withCount('posts')
            ->where('agency_id', userAgency('id'))
            ->whereNull('parent_id')
            ->latest();

        return app(Pipeline::class)
            ->send($posts)
            ->through([
                SearchPostCategory::class,
            ])
            ->thenReturn()
            ->paginate(request()->input('perPage', 10));
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }

    public function childPostCategories()
    {
        return $this->hasMany(PostCategory::class, 'parent_id');
    }

    public function parentPostCategory()
    {
        return $this->belongsTo(PostCategory::class, 'parent_id');
    }

    public function galleries(): MorphToMany
    {
        return $this->morphToMany(Gallery::class, 'galleryable');
    }
}

<?php

namespace App\Models;

use App\QueryFilters\SearchReusableBlock;
use App\QueryFilters\SearchStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Routing\Pipeline;

class ReusableBlock extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'agency_id',
        'sync_content',
        'published',
    ];
    use HasFactory;

    public static function filteredReusableBlockList()
    {
        $blocks = ReusableBlock::query()
            ->select(['id', 'title', 'slug', 'published', 'created_at'])
            ->where('agency_id', userAgency('id'))
            ->latest();

        return app(Pipeline::class)
            ->send($blocks)
            ->through([
                SearchReusableBlock::class,
                SearchStatus::class,
            ])
            ->thenReturn()
            ->paginate(request()->input('perPage', 10));
    }
}

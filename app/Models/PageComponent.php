<?php

namespace App\Models;

use App\Enums\PageComponentType;
use App\Enums\PageType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;

class PageComponent extends Model implements Sortable
{
    use SortableTrait;

    public $sortable = [
        'order_column_name' => 'order',
        'sort_when_creating' => true,
    ];

    protected $fillable = [
        'user_id',
        'page_type',
        'component_type',
        'order',
        'configs',
    ];
    protected $casts = [
        'page_type' => PageType::class,
        'component_Type' => PageComponentType::class,
        'configs' => 'json'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function buildSortQuery()
    {
        return static::query()->where('page_type', $this->page_type);
    }
}

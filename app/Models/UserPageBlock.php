<?php

namespace App\Models;

use App\Services\Cache\PageBlockCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPageBlock extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agency_id',
        'page_id',
        'block_layout_id',
        'order',
        'settings'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function blockLayout(): BelongsTo
    {
        return $this->belongsTo(BlockLayout::class);
    }
    public function scopeFilterByAgency($query)
    {
        return $query->where('agency_id', agency('id'));
    }
    protected static function booted()
    {
        static::saved(function ($model) {
            PageBlockCacheService::clearCacheByPageBlock($model);
        });
        static::deleted(function ($model) {
            PageBlockCacheService::clearCacheByPageBlock($model);
        });
    }
}

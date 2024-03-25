<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PageLayout extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'page_layout_id',
    ];

    public function blockLayouts(): BelongsToMany
    {
        return $this->belongsToMany(BlockLayout::class)->orderByPivot('id');
    }

    public function userPageLayouts(): HasMany
    {
        return $this->hasMany(UserPageLayout::class);
    }
}

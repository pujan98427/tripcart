<?php

namespace App\Models;

use App\Enums\PageType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Page extends Model
{
    use HasFactory;

    protected $casts = [
        'identifier' => PageType::class,
    ];

    public function layouts(): HasMany
    {
        return $this->hasMany(PageLayout::class);
    }

    public function userPageBlocks(): HasMany
    {
        return $this->hasMany(UserPageBlock::class);
    }
}

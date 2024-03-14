<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PageLayout extends Model
{
    use HasFactory;

    public function blockLayouts(): BelongsToMany
    {
        return $this->belongsToMany(BlockLayout::class);
    }
}

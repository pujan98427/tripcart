<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BlockLayout extends Model
{
    use HasFactory;

    public function pageLayouts(): BelongsToMany
    {
        return $this->belongsToMany(PageLayout::class);
    }
}

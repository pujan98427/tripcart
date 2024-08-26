<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPageLayout extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agency_id',
        'page_layout_id'
    ];

    public function pageLayout(): BelongsTo
    {
        return $this->belongsTo(PageLayout::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

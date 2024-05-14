<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seo extends Model
{
    protected $fillable = [
        'user_id',
        'trip',
        'activity',
        'destination',
        'post_category',
        'post',
        'blog_page',
        'is_breadcrumb_enabled',
        'breadcrumb_separator',
        'homepage_label',
        'is_trip_schema_enabled',
        'is_post_schema_enabled',
        'is_faq_schema_enabled',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}

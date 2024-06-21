<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeoDetail extends Model
{
    protected $fillable = ['title', 'description', 'seo_page_type_id', 'seo_id'];
    use HasFactory;

    public function seo(): BelongsTo
    {
        return $this->belongsTo(Seo::class);
    }

    public function seoPageType(): BelongsTo
    {
        return $this->belongsTo(SeoPageType::class);
    }

}

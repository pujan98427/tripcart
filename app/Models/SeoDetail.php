<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoDetail extends Model
{
    protected $fillable = ['title', 'description', 'seo_page_type_id', 'seo_id'];
    use HasFactory;

    public function seo()
    {
        return $this->belongsTo(Seo::class);
    }
}

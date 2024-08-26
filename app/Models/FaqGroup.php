<?php

namespace App\Models;

use App\Traits\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FaqGroup extends Model
{
    use HasFactory, Sluggable;

    protected $table = 'faq_groups';

    protected $fillable = [
        'user_id',
        'agency_id',
        'title',
        'description',
        'slug',
    ];

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class, 'faq_group_id', 'id');
    }
}

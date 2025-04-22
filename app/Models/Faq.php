<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory, Cacheable;

    protected $table = 'faqs';

    protected $fillable = [
        'user_id',
        'agency_id',
        'faq_group_id',
        'title',
        'description',
        'type',
        'order'
    ];

    public function scopeUserAgency($query)
    {
        return $query->where('agency_id', userAgency('id'));
    }

    public function scopeGlobalFaq($query)
    {
        return $query->where('type', 'global-faq');
    }
}

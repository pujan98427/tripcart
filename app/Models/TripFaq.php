<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripFaq extends Model
{
    use HasFactory, Cacheable;

    protected $fillable = [
        'trip_id',
        'faqable_id',
        'faqable_type',
        'order'
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function faq()
    {
        return $this->belongsTo(Faq::class, 'faqable_id');
    }

    public function faqable()
    {
        return $this->morphTo();
    }
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}

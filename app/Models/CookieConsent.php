<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CookieConsent extends Model
{
    use HasFactory;
    protected $fillable = [
        'consent_message',
        'button_label',
        'blog_page_id',
        'agency_id',
    ];
    public function page()
    {
        return $this->belongsTo(BlogPage::class, 'blog_page_id');
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoticeBar extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'button_label',
        'button_link',
        'open_in_new_tab',
        'background_color',
        'agency_id',
    ];

    protected $casts = [
        'open_in_new_tab' => 'boolean',
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}
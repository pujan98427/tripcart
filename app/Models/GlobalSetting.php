<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlobalSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agency_id',
        'color_setting',
        'typography_setting',
        'button_setting',
        'scroll_to_top_setting',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}

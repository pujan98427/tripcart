<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agency_id',
        'is_redirection_enabled',
        'is_custom_script_enabled',
        'is_custom_css_enabled',
        'redirection_from',
        'redirection_to',
        'redirection_type',
        'custom_scripts_header',
        'custom_scripts_body',
        'custom_scripts_footer',
        'custom_css',
    ];

    public function user() 
    {
        return $this->belongsTo(User::class);
    }

    public function agency() 
    {
        return $this->belongsTo(Agency::class);
    }
    
}

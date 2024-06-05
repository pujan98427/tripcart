<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Feature extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agency_id',
        'is_redirection_enabled',
        'is_custom_script_enabled',
        'is_custom_css_enabled',
        'custom_scripts_header',
        'custom_scripts_body',
        'custom_scripts_footer',
        'custom_css',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function redirections(): HasMany
    {
        return $this->hasMany(FeatureRedirection::class);
    }
}

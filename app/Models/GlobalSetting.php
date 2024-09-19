<?php

namespace App\Models;

use App\Services\Cache\GlobalSettingCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }
    protected static function booted()
    {
        static::saved(function ($model) {
            GlobalSettingCacheService::clearCacheByGlobalSetting($model);
        });
        static::deleted(function ($model) {
            GlobalSettingCacheService::clearCacheByGlobalSetting($model);
        });
    }
}

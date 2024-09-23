<?php

namespace App\Models;

use App\Services\Cache\AgencyCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DifficultyLevel extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agency_id',
        'title',
        'slug',
        'icon',
        'description'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }
    protected static function booted()
    {
        static::saved(function ($model) {
            AgencyCacheService::clearCacheByDifficultyLevel($model);
        });
        static::deleted(function ($model) {
            AgencyCacheService::clearCacheByDifficultyLevel($model);
        });
    }
}

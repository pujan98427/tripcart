<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class GatewayMethod extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'icon', 'is_active', 'config', 'sort_order'
    ];

    public function conset(): HasOne
    {
        return $this->hasOne(GatewayMethodConset::class);
    }
}

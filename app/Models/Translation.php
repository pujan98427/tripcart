<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Cacheable;

class Translation extends Model
{
    use HasFactory, Cacheable;

    protected $guarded = [];

    public function agencyTranslations()
    {
        return $this->hasMany(AgencyTranslation::class, 'translation_id');
    }
}

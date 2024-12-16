<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgencyTranslation extends Model
{
    use HasFactory;

    protected $fillable=[
        'agency_id',
        'translation_id',
        'language_id',
        'translated_value',
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function translation()
    {
        return $this->belongsTo(Translation::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}

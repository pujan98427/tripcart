<?php

namespace App\Models\Widget;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AltitudeChartConfig extends Model
{
    use HasFactory;
    protected $table = 'altitude_chart_configs';
    protected $fillable = [
        'agency_id',
        'is_enabled',
        'title',
        'description',
        'position',
        'altitude_unit',
        'theme_color',
    ];
}

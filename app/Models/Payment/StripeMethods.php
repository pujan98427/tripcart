<?php

namespace App\Models\Payment;

use App\Models\Agency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StripeMethods extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'types',
    ];
    protected $casts = [
        'types' => 'array',
    ];
    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }
}

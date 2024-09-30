<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Bus;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        "agency_id",
        "user_id",
        "review_label",
        "rapid_api_key",
        "show_tripadvisor_review",
        "tripadvisor_business_url",
        "show_google_review",
        "google_place_id",
        "show_trustpilot_review",
        "trustpilot_business_url",
        "sort_order"
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

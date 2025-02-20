<?php

namespace App\Models;

use App\QueryFilters\SearchRedirection;
use App\QueryFilters\SortBy;
use Illuminate\Routing\Pipeline;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeatureRedirection extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'feature_id',
        'from',
        'to',
        'type',
    ];

    public static function filteredRedirectionList()
    {
        $authUser = auth()->user();
        $redirection = FeatureRedirection::query()
                        ->where('feature_id', $authUser->agency->feature->id)
                        ->where('agency_id', $authUser->agency_id);

        return app(Pipeline::class)
            ->send($redirection)
            ->through([
                SearchRedirection::class,
                SortBy::class,
            ])
            ->thenReturn()
            ->paginate(request()->input('perPage', 10));
    }

    public function feature(): BelongsTo
    {
        return $this->belongsTo(Feature::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }
}

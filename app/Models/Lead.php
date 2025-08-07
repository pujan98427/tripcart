<?php

namespace App\Models;

use App\QueryFilters\SearchLead;
use App\QueryFilters\SortBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Routing\Pipeline;
use Illuminate\Support\Str;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'slug', 'pageable_id', 'pageable_type', 'date', 'other_details', 'custom_form_id', 'agency_id'];

    protected $casts = [
        'other_details' => 'object',
        'date'          => 'datetime',
    ];

    public function pageable()
    {
        return $this->morphTo();
    }

    public static function filteredLeadList()
    {
        $leads = Lead::query()
            ->where('agency_id', userAgency('id'));

        if (request()->has('custom_form_id') && request()->input('custom_form_id') !== 'all') {
            $leads->whereHas('customForm', function ($query) {
                $query->where('slug', request()->input('custom_form_id'));
            });
        }
        return app(Pipeline::class)
            ->send($leads)
            ->through([
                SearchLead::class,
                SortBy::class,
            ])
            ->thenReturn()->paginate(request()->input('perpage', 10));
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($lead) {
            $lead->slug = self::generateUniqueSlug($lead->email);
        });
    }

    public static function generateUniqueSlug($email)
    {
        // Extract prefix from email (before '@')
        $emailPrefix = Str::slug(explode('@', $email)[0]);

        // Ensure uniqueness
        $count = Lead::where('slug', 'like', "{$emailPrefix}%")->count();
        $random = Str::random(5);
        return $count > 0 ? "{$emailPrefix}-{$random}" : $emailPrefix;
    }

    public function customForm()
    {
        return $this->belongsTo(CustomForm::class);
    }


    public function inquiryForm()
    {
        return $this->belongsTo(TripInquiryForm::class, 'custom_form_id','custom_form_id');
    }

    public function soldOutForm()
    {
        return $this->belongsTo(TripSoldOutForm::class, 'custom_form_id','custom_form_id');
    }
}

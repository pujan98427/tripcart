<?php

namespace App\Models;

use App\QueryFilters\SearchCoupon;
use App\QueryFilters\SortBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Routing\Pipeline;
use Ramsey\Collection\Sort;

class Coupon extends Model
{
    use HasFactory;

    public static function filteredList()
    {
        $coupons = Coupon::query()
            ->where('agency_id', userAgency('id'))->orderBy('created_at', 'asc');

        if (request()->has('status') and !blank(request()->input('status'))) {
            $coupons->where('status', request()->input('status'));
        }
        return app(Pipeline::class)
            ->send($coupons)
            ->through(
                SearchCoupon::class,
            )
            ->thenReturn()->paginate(request()->input('perpage', 10));
    }

    public function createdByUser(): object
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function agency(): object
    {
        return $this->belongsTo(Agency::class);
    }
}

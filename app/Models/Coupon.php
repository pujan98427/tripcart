<?php

namespace App\Models;

use App\QueryFilters\SearchCoupon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Routing\Pipeline;

class Coupon extends Model
{
    use HasFactory;

    public static function filteredList()
    {
        $coupons = Coupon::query()
            ->where('agency_id', userAgency('id'));

        // if (request()->has('status')) {
        //     $coupons->where('status', request()->input('status'));
        // }
        // dd($coupons->get());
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

    public function updatedByUser(): object
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedByUser(): object
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}

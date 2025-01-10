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

    public function isDateAvailable(): bool
    {
        return ($this->start_date > now() || $this->end_date < now());
    }

    public function isUsageLimitExceeded(): bool
    {
        return (!blank($this->usage_limit) and ($this->usage_count >= $this->usage_limit));
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isTripExcluded($trip): bool
    {
        if (!blank($this->required_trips) or !blank($this->excluded_trips)) {
            $requiredTrips = json_decode($this->required_trips, true) ?? [];
            $excludedTrips = json_decode($this->excluded_trips, true) ?? [];
            if (!blank($requiredTrips) and !in_array($trip->id, $requiredTrips)) {
                return true;
            }
            if (!blank($excludedTrips) and in_array($trip->id, $excludedTrips)) {
                return true;
            }
        }
        return false;
    }


    public function getDiscountValue($trip)
    {
        // $value = 0;
        if ($this->isDateAvailable() || $this->isUsageLimitExceeded() || !$this->isActive() || $this->isTripExcluded($trip)) {
            return null;
        }

        // if ($this->value_type === 'percentage') {
        //     dd('here');
        //     $value = $trip->price * ($this->value / 100);
        // }
        // if ($this->value_type === 'fixed') {
        //     $value = $this->value;
        // }
        return $this->value;
    }
}

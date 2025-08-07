<?php

namespace App\Models;

use App\Enums\CouponStatus;
use App\QueryFilters\SearchCoupon;
use App\QueryFilters\SortBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Routing\Pipeline;
use Ramsey\Collection\Sort;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = ['usage_count'];
    public static function filteredList()
    {
        $coupons = Coupon::query()->where('agency_id', userAgency('id'))->orderBy('created_at', 'desc');

        /**
         * Filter by status
         */
        if (request()->has('status') and !blank(request()->input('status'))) {
            if (request()->input('status') == CouponStatus::ACTIVE->value) {
                $coupons->where('status', CouponStatus::ACTIVE->value);
                $coupons->where('end_date', '>', now());
            } elseif (request()->input('status') == CouponStatus::INACTIVE->value) {
                $coupons->where('status', CouponStatus::INACTIVE->value);
            } elseif (request()->input('status') == CouponStatus::EXPIRED->value) {
                $coupons->where('end_date', '<', now());
            }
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
        $now = now();

        // If both dates are null, consider it always available
        if (is_null($this->start_date) && is_null($this->end_date)) {
            return true;
        }

        // If only start_date is set, check if current date is after or equal to start_date
        if (!is_null($this->start_date) && is_null($this->end_date)) {
            return $now->greaterThanOrEqualTo($this->start_date);
        }

        // If only end_date is set, check if current date is before or equal to end_date
        if (is_null($this->start_date) && !is_null($this->end_date)) {
            return $now->lessThanOrEqualTo($this->end_date);
        }

        // If both dates are set, check if current date is between them
        if (!is_null($this->start_date) && !is_null($this->end_date)) {
            return $now->between($this->start_date, $this->end_date);
        }

        return false;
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
        if (!$this->isDateAvailable() || $this->isUsageLimitExceeded() || !$this->isActive() || $this->isTripExcluded($trip)) {
            return null;
        }
        return $this->value;
    }
}

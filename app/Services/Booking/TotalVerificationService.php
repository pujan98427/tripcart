<?php

namespace App\Services\Booking;

use App\Models\Coupon;
use App\Models\ExtraServiceItem;
use App\Models\TripPriceCategory;
use App\Models\TripRoomSetting;
use Illuminate\Support\Collection;

class TotalVerificationService
{
    public float $total = 0;
    public float $discount = 0;
    public float $couponDiscountValue = 0;
    public $couponDiscountType = null;
    private $tripPackageId;
    public function __construct(
        public Collection $accounting,
        public Collection $datePrice,
        public Collection $tripPrice,
        public $appliedCoupon = null,
        public $trip = null,
        public $fullPaymentDiscount = 0,
        public $requireTravelInsurance = false,
    ) {}

    public function startProcess(): void
    {
        $this->couponDiscountValue = $this->appliedCoupon?->value ?? 0;
        $this->couponDiscountType = $this->appliedCoupon?->value_type;
        $total = $this->total;
        $this->accounting->each(function ($account) {
            if ($account['accountable_type'] === ExtraServiceItem::class) {
                $this->extraServiceVerification($account);
            }
            if ($account['accountable_type'] === TripPriceCategory::class) {
                $this->tripPriceVerificationService($account);
            }

            if ($account['accountable_type'] === TripRoomSetting::class) {
                $this->roomPriceVerification($account);
            }
        });

        // Add Insurance cost if required
        if ($this->requireTravelInsurance) {
            $travelerCount = request('travelerSize');
            $travelInsurancePlan = $this->trip->travelInsurancePlans()->where("travel_insurance_plan_id", request()->input('travel_insurance_plan_id'))->first();
            if ($travelInsurancePlan && $travelInsurancePlan->price) {
                if ($travelInsurancePlan->pivot->pricing_type === 'fixed') {
                    $this->total += $travelInsurancePlan->pivot->price * $travelerCount;
                } else {
                    $subTotalForInsurance = $this->total - $total;
//                    $this->total += request("insurance_total");
                    $this->total += ($travelInsurancePlan->pivot->price / 100) * $subTotalForInsurance;
                }
            }
        }

        // Apply coupon discount
        if ($this->appliedCoupon) {
            $this->applyCouponDiscount();
        }

        // Full payment discount
        if ($this->fullPaymentDiscount) {
            $this->total -= $this->fullPaymentDiscount;
            $this->discount += $this->fullPaymentDiscount;
        }
    }

    public function applyCouponDiscount()
    {
        if ($this->couponDiscountType === 'percentage') {
            $couponDiscountAmount = $this->total * $this->couponDiscountValue / 100;
        } else {
            $couponDiscountAmount = $this->couponDiscountValue;
        }
//        $couponDiscountAmount = ceil($couponDiscountAmount);
        $this->total -= $couponDiscountAmount;
        $this->discount += $couponDiscountAmount;
    }

    public function get(): array
    {
        return [$this->total, $this->discount];
    }

    private function extraServiceVerification(array $extraService): void
    {
        $item = $extraService['accountable_type']::where('id', $extraService['accountable_id'])->first('price');

        $this->total += $item->price * (int) $extraService['quantity'];
    }

    private function roomPriceVerification(array $tripRoom): void
    {
        $item = $tripRoom['accountable_type']::where('id', $tripRoom['accountable_id'])->first('price');

        $this->total += $item->price * (int) $tripRoom['quantity'];
    }

    private function tripPriceVerificationService(array $travelers): void
    {
        $filteredDatePrice = $this->getFilteredDatePrice($travelers['accountable_id']);
        $filteredTripPrice = $this->getFilteredTripPrice($travelers['accountable_id']);
        $groupDiscounts = $filteredDatePrice?->groupDiscounts->where('is_active', 1)->count() ? $filteredDatePrice->groupDiscounts : (($filteredDatePrice->selling_price == $filteredTripPrice->selling_price) ? $filteredTripPrice->groupDiscounts : []);
        //        $sellingPrice   = (int) ($filteredDatePrice?->groupDiscounts->count() ? $filteredDatePrice->selling_price : ($filteredDatePrice->selling_price ?? $filteredTripPrice->selling_price));
        $sellingPrice = $filteredDatePrice->selling_price ?? $filteredTripPrice->selling_price;
        $crossedPrice = $filteredDatePrice->crossed_price;

        foreach ($groupDiscounts as $discount) {
            //            for group range discount where group name is null
            if (is_null($discount->group_name) && $travelers['quantity'] >= $discount->min_person && ($travelers['quantity'] <= $discount->max_person || $discount->max_person === null)) {
                $this->total += (float) $discount->price * $travelers['quantity'];
                if ($crossedPrice) {
                    $discountAmount = ($crossedPrice - (float) $discount->price) * $travelers['quantity'];
                    $this->discount += $discountAmount;
                } else {
                    $this->discount += ((float) $sellingPrice - (float) $discount->price) * $travelers['quantity'];
                }
                return;
            }
            //            for group size discount where group name is not null
            if (!is_null($discount->group_name) && $travelers['quantity'] >= $discount->min_person && ($travelers['quantity'] <= $discount->max_person || $discount->max_person === null)) {
                $this->total    += (float) $discount->price * $travelers['quantity'];
                if ($crossedPrice) {
                    $this->discount += ($crossedPrice - (float) $discount->price) * $travelers['quantity'];
                }
                return;
            }
        }

        $this->total += $sellingPrice * $travelers['quantity'];

        if ($crossedPrice) {
            $discountAmount = ($crossedPrice - $sellingPrice) * $travelers['quantity'];
            $this->discount += $discountAmount;
        }
    }

    private function getFilteredDatePrice(int $accountableId)
    {
        if ($this->shouldFilterByPackage()) {
            return $this->datePrice->where('trip_price_category_id', $accountableId)
                ->where('trip_package_id', $this->getPackageId())
                ->first();
        }
        return $this->datePrice->firstWhere('trip_price_category_id', $accountableId);
    }

    private function getFilteredTripPrice(int $accountableId)
    {
        if ($this->shouldFilterByPackage()) {
            return $this->tripPrice->where('trip_price_category_id', $accountableId)
                ->where('trip_package_id', $this->getPackageId())
                ->first();
        }
        return $this->tripPrice->firstWhere('trip_price_category_id', $accountableId);
    }

    private function shouldFilterByPackage(): bool
    {
        return !is_null(request()->query('pkg'));
    }

    private function getPackageId(): ?int
    {
        if (!isset($this->tripPackageId)) {
            $this->tripPackageId = $this->trip->packages
                ->where('slug', request()->query('pkg'))
                ->first()
                ?->id;
        }
        return $this->tripPackageId;
    }
}

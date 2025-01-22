<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class CouponDiscount extends Component
{
    public $appliedCoupon;
    public $appliedCouponValue;

    public function render()
    {
        return view('livewire.coupon-discount');
    }

    #[On('coupon-applied')]
    public function handleCouponApplied($payload)
    {
        $this->appliedCoupon = $payload['coupon_code'];
        $this->appliedCouponValue = $payload['coupon_discount'];
    }
}

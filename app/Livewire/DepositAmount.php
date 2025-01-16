<?php

namespace App\Livewire;

use App\Enums\DepositType;
use App\Models\GatewayMethod;
use App\Models\GatewayMethodConset;
use App\Models\PaymentGateway;
use App\Models\Trip;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class DepositAmount extends Component
{
    public $depositType;
    public $depositValue;
    public $partialPayment = true;
    public $currency;
    public $depositAmount;
    public $trip;
    public $paymentOption;
    public $paymentMethod;
    public $appliedCoupon;
    public $appliedCouponValue;

    public function mount(Trip $trip, $currency, $defaultConsent)
    {
        $this->trip = $trip;
        $this->currency = $currency;
        $this->setDepositValue();
        $defaultGateway = null;
        if ($defaultConsent && $defaultConsent->payment_gateway_id) {
            $defaultGateway = PaymentGateway::find($defaultConsent->payment_gateway_id)->type;
        }
        $this->paymentMethod = $defaultGateway ? $defaultGateway->value : null;
    }

    public function setDepositValue()
    {
        if ($this->trip->deposit_value) {
            $this->depositType = $this->trip->deposit_type;
            $this->depositValue = $this->trip->deposit_value;
        } else {
            $this->depositType = agency()->deposit_type;
            $this->depositValue = agency()->deposit_value;
        }

        if ($this->depositType === DepositType::FIXED_AMOUNT->value) {
            $this->depositAmount = $this->depositValue;
        } elseif ($this->depositType === DepositType::PERCENTAGE->value) {
            $this->depositAmount = ($this->depositValue / 100) * $this->trip->selling_price;
        }
    }

    // #[Computed('paymentType')]
    // public function paymentOption()
    // {
    //     return Session::get('paymentOption');
    // }

    #[On('change-payment-type')]
    public function changePaymentType($type)
    {
        Session::put('paymentOption', $type);
        $this->paymentOption = $type;
        $this->dispatch('update-deposit-amount');
    }

    #[On('change-payment-method')]
    public function changePaymentMethod($type)
    {
        $this->paymentMethod = $type;
        if ($type == 'book_now_and_pay_later') {
            Session::put('paymentOption', 'full');
            $this->paymentOption = 'full';
            $this->dispatch('update-deposit-amount', 'full');
        }
    }

    #[On('update-deposit')]
    public function updateDepositAmount($amount)
    {
        $this->depositAmount = $amount;
    }

    #[On('coupon-applied')]
    public function handleCouponApplied($payload)
    {
        $this->appliedCoupon = $payload['coupon_code'];
        $this->appliedCouponValue = $payload['coupon_discount'];
    }

    public function render()
    {
        return view('livewire.deposit-amount');
    }
}

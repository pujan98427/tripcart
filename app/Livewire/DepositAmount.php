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
    public $isDepositBooking = false;
    public $checkoutMessage = null;

    // Discount On Full Payment
    public $discountOnFullPayment = false;
    public $discountOnFullValue = 0;
    public $discountOnFullDescription = '';
    public $isDepositAmountEnabled = true;
    public function mount(Trip $trip, $currency, $defaultConsent, $checkoutMessage = null, $isDepositBooking = false)
    {
        $this->trip = $trip;
        $this->currency = $currency;
        $this->checkoutMessage = $checkoutMessage;
        $this->setDepositValue();
        $this->setDiscountOnFullPayment();
        $defaultGateway = null;
        if ($defaultConsent && $defaultConsent->payment_gateway_id) {
            $defaultGateway = PaymentGateway::find($defaultConsent->payment_gateway_id)->type;
        }
        $this->isDepositBooking = $isDepositBooking;
        $this->dispatch('change-payment-method', $defaultGateway ? $defaultGateway->value : null);
        $this->paymentMethod = $defaultGateway ? $defaultGateway->value : null;
        $this->isDepositAmountEnabled = (bool)$trip->is_deposit_amount_enabled;
    }

    public function setDiscountOnFullPayment()
    {
        $agency = agency();
        if ($agency->discount_on_full_payment) {
            $this->discountOnFullPayment = $agency->discount_on_full_payment;
            $this->discountOnFullValue = $agency->discount_on_full_payment_value;
            $this->discountOnFullDescription = $agency->discount_on_full_payment_description;
        }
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

    #[On('change-payment-type')]
    public function changePaymentType($type)
    {
        Session::put('paymentOption', $type);
        $this->paymentOption = $type;
        $this->dispatch('update-deposit-amount');
        $this->dispatch('update-full-payment-discount', $this->paymentOption);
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
        $this->dispatch('update-payment-gateway', $this->paymentMethod);
        $this->dispatch('update-full-payment-discount', $this->paymentOption ?? 'full', $this->paymentMethod);
    }

    #[On('update-deposit')]
    public function updateDepositAmount($amount)
    {
        $this->depositAmount = $amount;
    }

    #[On('update-discount-on-full-payment')]
    public function updateDiscountOnFullPayment($amount)
    {
        $this->discountOnFullValue = $amount;
    }

    public function render()
    {
        return view('livewire.deposit-amount');
    }
}

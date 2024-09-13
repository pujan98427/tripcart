<?php

namespace App\Livewire;

use App\Enums\DepositType;
use App\Models\Trip;
use Livewire\Attributes\On;
use Livewire\Component;

class DepositAmount extends Component
{
    public $depositType;
    public $depositValue;
    public $partialPayment = false;
    public $currency;
    public $depositAmount;

    public function mount(Trip $trip, $currency)
    {
        $this->currency = $currency;
        if ($trip->deposit_value) {
            $this->depositType = $trip->deposit_type;
            $this->depositValue = $trip->deposit_value;
        } else {
            $this->depositType = agency()->deposit_type;
            $this->depositValue = agency()->deposit_value;
        }

        if ($this->depositType === DepositType::FIXED_AMOUNT->value) {
            $this->depositAmount = $this->depositValue;
        } elseif ($this->depositType === DepositType::PERCENTAGE->value) {
            $this->depositAmount = ($this->depositValue / 100) * $trip->selling_price;
        }
    }

    public function render()
    {
        return view('livewire.deposit-amount');
    }

    #[On('changePaymentOption')]
    public function changePaymentOption($type)
    {
        $this->dispatch('update-total-payment', $type, $this->depositAmount);
    }
}

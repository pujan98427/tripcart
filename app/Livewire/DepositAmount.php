<?php

namespace App\Livewire;

use App\Enums\DepositType;
use Livewire\Component;

class DepositAmount extends Component
{
    public $depositType;
    public $depositValue;

    public function render()
    {
        $this->depositType = DepositType::FIXED_AMOUNT->value;
        return view('livewire.deposit-amount');
    }
}

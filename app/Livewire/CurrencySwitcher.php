<?php

namespace App\Livewire;

use Livewire\Component;

class CurrencySwitcher extends Component
{
    public $currencies;
    public $selectedCurrency;
    public $fromBookingWidget = false;

    public function mount() {
        $this->currencies = [
            ['value' => "USD", 'label' => "USD", 'symbol' => "🇺🇸"], // US Dollar
            ['value' => "EUR", 'label' => "EUR", 'symbol' => "🇪🇺"], // Euro
            ['value' => "GBP", 'label' => "GBP", 'symbol' => "🇬🇧"], // British Pound
            ['value' => "JPY", 'label' => "JPY", 'symbol' => "🇯🇵"], // Japanese Yen
            ['value' => "CNY", 'label' => "CNY", 'symbol' => "🇨🇳"], // Chinese Yuan
            ['value' => "INR", 'label' => "INR", 'symbol' => "🇮🇳"], // Indian Rupee
            ['value' => "CAD", 'label' => "CAD", 'symbol' => "🇨🇦"], // Canadian Dollar
            ['value' => "AUD", 'label' => "AUD", 'symbol' => "🇦🇺"], // Australian Dollar
            ['value' => "CHF", 'label' => "CHF", 'symbol' => "🇨🇭"], // Swiss Franc
            ['value' => "RUB", 'label' => "RUB", 'symbol' => "🇷🇺"], // Russian Ruble
            ['value' => "KRW", 'label' => "KRW", 'symbol' => "🇰🇷"], // South Korean Won
            ['value' => "MXN", 'label' => "MXN", 'symbol' => "🇲🇽"], // Mexican Peso
            ['value' => "SGD", 'label' => "SGD", 'symbol' => "🇸🇬"], // Singapore Dollar
            ['value' => "HKD", 'label' => "HKD", 'symbol' => "🇭🇰"], // Hong Kong Dollar
            ['value' => "NZD", 'label' => "NZD", 'symbol' => "🇳🇿"], // New Zealand Dollar
            ['value' => "THB", 'label' => "THB", 'symbol' => "🇹🇭"], // Thai Baht
            ['value' => "TRY", 'label' => "TRY", 'symbol' => "🇹🇷"], // Turkish Lira
            ['value' => "PLN", 'label' => "PLN", 'symbol' => "🇵🇱"], // Polish Złoty
        ];
        $this->selectedCurrency = $this->currencies[0];
    }

    public function render()
    {
        return view('livewire.currency-switcher');
    }
}


<?php

namespace App\Livewire;

use App\Models\AgencyCurrencySetting;
use App\Models\Currency;
use Livewire\Attributes\On;
use Livewire\Component;

class CurrencySwitcher extends Component
{
    public $currencies;
    public $selectedCurrency;
    public $fromBookingWidget = false;
    public $fromMobileNavigation = false;
    public $fromSticky = false;
    public $exchangeCurrency;
    public $displayCurrencySwitcher = false;
    public $displayStickyCurrencySwitcher = false;
    public function mount()
    {
        $agency = userAgency() ?? agency();
        $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->first();
        $this->displayCurrencySwitcher = $agencyCurrency->display_currency_switcher;
        $this->displayStickyCurrencySwitcher = $agencyCurrency->sticky_switcher;
        $this->currencies = Currency::all();
        $this->exchangeCurrency = $agencyCurrency->exchange_rate;
        // Filter currencies to only include those with exchange rates
        if ($this->exchangeCurrency) {
            $exchangeRates = json_decode($this->exchangeCurrency, true) ?? [];
            $currencyIds = collect($exchangeRates)->pluck('currency_id')->toArray();

            // Filter currencies to only include those with exchange rates
            $this->currencies = $this->currencies->filter(function ($currency) use ($currencyIds) {
                return in_array($currency->id, $currencyIds);
            })->values();
        }

        // Ensure we have at least one currency
        if ($this->currencies->isEmpty()) {
            $this->currencies = Currency::all()->take(1);
        }
        $this->selectedCurrency = session('selectedCurrency') ?? $agencyCurrency->currency;
    }

    public function render()
    {
        return view('livewire.currency-switcher');
    }

    #[On('set-currency')]
    public function handleSetCurrency($currency)
    {
        $selectedCurrency = collect($this->currencies)->firstWhere('code', $currency);
        if ($selectedCurrency) {
            $this->selectedCurrency = $selectedCurrency;
            session(['selectedCurrency' => $selectedCurrency]);
        }
    }
}

<?php

namespace App\Livewire;

use App\Models\AgencyCurrencySetting;
use App\Models\Currency;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Services\Redis\Client\RedisService as ClientRedisService;
class CurrencySwitcher extends Component
{
    public $currencies;
    public $selectedCurrency;
    public $isSticky = false;
    public $exchangeCurrency;
    public $displayCurrencySwitcher = false;
    public $displayStickyCurrencySwitcher = false;
    public $selectedCurrencyKey;
    public function mount()
    {
        $this->selectedCurrencyKey = sessionID()."-selected-currency";
        Log::info('selectedCurrencyKey: ' . $this->selectedCurrencyKey);
        $agency = userAgency() ?? agency();
        $currencySetting = $agency ? $agency->currencySetting : null;
        $this->displayCurrencySwitcher = $currencySetting->display_currency_switcher ?? false;
        $this->displayStickyCurrencySwitcher = $currencySetting->sticky_switcher ?? false;
        $this->exchangeCurrency = $currencySetting->exchange_rate ?? null;

        // Initialize currencies as an empty collection
        $this->currencies = collect();

        if ($this->exchangeCurrency) {
            $exchangeRates = json_decode($this->exchangeCurrency, true) ?? [];

            // Filter out exchange rates with null values
            $filteredExchangeRates = array_filter($exchangeRates, function ($rate) {
                return isset($rate['exchange_rate']) && $rate['exchange_rate'] !== null;
            });

            // Extract currency IDs in original order after filtering
            $orderedCurrencyIds = array_column($filteredExchangeRates, 'currency_id');

            if (!empty($orderedCurrencyIds)) {
                // Fetch currencies preserving the order from filtered exchange rates
                $currencies = Currency::whereIn('id', $orderedCurrencyIds)->get();
                $currencyMap = $currencies->keyBy('id');

                $this->currencies = collect($orderedCurrencyIds)
                    ->map(function ($id) use ($currencyMap) {
                        return $currencyMap->get($id);
                    })
                    ->filter(); // Remove null entries in case of invalid IDs
            }
        }

        // Fallback if no valid currencies found
        // if ($this->currencies->isEmpty()) {
        //     $this->currencies = Currency::all()->take(1);
        // }
        $redisService = new ClientRedisService();
        if ($currencySetting && $currencySetting->display_currency_switcher && $currencySetting->geolocation && blank($redisService->get($this->selectedCurrencyKey))) {
            setGeoLocation();
        }
        $this->selectedCurrency = $redisService->get($this->selectedCurrencyKey) ?? $currencySetting->currency;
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
            $redisService = new ClientRedisService();
            $redisService->set($this->selectedCurrencyKey, $selectedCurrency);
        }
    }
}

<?php

namespace App\Services;

use App\Models\AgencyCurrencySetting;
use App\Models\Currency;
use App\Models\CurrencyExchangeProvider;
use App\Repositories\CurrencyExchange\CurrencyExchange;

class CurrencyExchangeRateService
{
    public $currencyExchange;
    public function __construct(CurrencyExchange $currencyExchange)
    {
        $this->currencyExchange = $currencyExchange;
    }

    /**
     * Update the exchange rates for the given agency currency setting.
     * @param AgencyCurrencySetting $agencyCurrency
     * @return array The fetched exchange rates
     */
    public function updateExchangeRate(AgencyCurrencySetting $agencyCurrency)
    {
        $currencyExchange = CurrencyExchange::create($agencyCurrency);
        $provider = $currencyExchange->create($agencyCurrency);
        $exchangeRate = $provider->fetchExchangeRate($agencyCurrency);

        $this->updateRate($agencyCurrency, $exchangeRate);

        return $exchangeRate;
    }

    /**
     * Update the exchange rates for the agency currency setting.
     *
     * @param AgencyCurrencySetting $agencyCurrency The agency currency setting to update
     * @param array $exchangeRate The exchange rates fetched from the provider
     * @return void
     */
    private function updateRate(AgencyCurrencySetting $agencyCurrency, $exchangeRate): void
    {
        $currencies = Currency::all();
        // Get the decimal setting from agency currency
        $decimal = $agencyCurrency->decimal ?? 2;

        // Function to cap exchange rates to the specified decimal places
        $capExchangeRate = function ($rate) use ($decimal) {
            return number_format((float)$rate, $decimal, '.', '');
        };

        // Apply decimal cap to all exchange rates
        foreach ($exchangeRate as $currencyCode => $rate) {
            $exchangeRate[$currencyCode] = $capExchangeRate($rate);
        }

        $currentRates = json_decode($agencyCurrency->exchange_rate, true) ?? [];
        $updatedRates = [];

        /**
         * If currentRates is empty, add all currencies with their exchange rates
         */
        if (blank($currentRates)) {
            foreach ($currencies as $currency) {
                $currencyCode = $currency->code;
                if (isset($exchangeRate[$currencyCode])) {
                    $updatedRates[] = [
                        'flag' => $currency->flag,
                        'currency_id' => $currency->id,
                        'exchange_rate' => (string) $exchangeRate[$currencyCode]
                    ];
                }
            }
        } else {
            /**
             * Only update currencies that exist in currentRates
             */
            foreach ($currentRates as $currentRate) {
                $currency = $currencies->firstWhere('id', $currentRate['currency_id']);
                if ($currency) {
                    $currencyCode = $currency->code;
                    if (isset($exchangeRate[$currencyCode])) {
                        $currentRate['exchange_rate'] = (string) $exchangeRate[$currencyCode];
                    }
                }
                $updatedRates[] = $currentRate;
            }
        }

        $agencyCurrency->exchange_rate = json_encode($updatedRates);
        $agencyCurrency->save();
    }
}

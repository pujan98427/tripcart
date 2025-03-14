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
     * @param AgencyCurrencySetting $agencyCurrency
     * @param array $exchangeRate
     * @return void
     */
    private function updateRate(AgencyCurrencySetting $agencyCurrency, $exchangeRate): void
    {
        $currencies = Currency::all();

        $currentRates = json_decode($agencyCurrency->exchange_rate, true) ?? [];
        $updatedRates = [];

        foreach ($currencies as $currency) {
            // Find the currency in the current rates
            $currentRate = collect($currentRates)->first(function ($rate) use ($currency) {
                return isset($rate['currency_id']) && $rate['currency_id'] == $currency->id;
            });

            $currencyCode = $currency->code;

            if ($currentRate) {
                // Update the exchange rate if it exists in the new exchange rates
                if (isset($exchangeRate[$currencyCode])) {
                    $currentRate['exchange_rate'] = (string) $exchangeRate[$currencyCode];
                }
                $updatedRates[] = $currentRate;
            } else if (isset($exchangeRate[$currencyCode])) {
                /**
                 * If currency doesn't exist in current rates but exists in new rates, add it to the updated rates
                 */
                $updatedRates[] = [
                    'flag' => $currency->flag,
                    'currency_id' => $currency->id,
                    'exchange_rate' => (string) $exchangeRate[$currencyCode]
                ];
            }
        }

        /**
         * Keep any other exchange rates that might not be in the currencies table
         */
        foreach ($currentRates as $rate) {
            if (!collect($updatedRates)->contains('currency_id', $rate['currency_id'])) {
                $updatedRates[] = $rate;
            }
        }

        $agencyCurrency->exchange_rate = json_encode($updatedRates);
        $agencyCurrency->save();
    }
}

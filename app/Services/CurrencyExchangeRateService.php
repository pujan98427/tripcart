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
    public function updateExchangeRate(AgencyCurrencySetting $agencyCurrency, $currencyCode = null)
    {
        $currencyExchange = CurrencyExchange::create($agencyCurrency);
        $provider = $currencyExchange->create($agencyCurrency);
        $exchangeRate = $provider->fetchExchangeRate($agencyCurrency);
        $this->updateRate($agencyCurrency, $exchangeRate, $currencyCode);

        return $exchangeRate;
    }

    /**
     * Update the exchange rates for the agency currency setting.
     *
     * @param AgencyCurrencySetting $agencyCurrency The agency currency setting to update
     * @param array $exchangeRate The exchange rates fetched from the provider
     * @return void
     */
    private function updateRate(AgencyCurrencySetting $agencyCurrency, $exchangeRate, $currencyCode = null): void
    {
        $currencies = Currency::all();
        $decimal = $agencyCurrency->decimal ?? 2;

        // Function to cap exchange rates to the specified decimal places
        $capExchangeRate = function ($rate) use ($decimal) {
            return number_format((float)$rate, $decimal, '.', '');
        };

        // Apply decimal cap to all exchange rates
        foreach ($exchangeRate as $code => $rate) {
            $exchangeRate[$code] = $capExchangeRate($rate);
        }

        $currentRates = json_decode($agencyCurrency->exchange_rate, true) ?? [];
        $updatedRates = [];

        if (blank($currentRates)) {
            // If updating single currency and currentRates is empty, only add that currency
            if ($currencyCode) {
                $currency = $currencies->firstWhere('code', $currencyCode);
                if ($currency && isset($exchangeRate[$currencyCode])) {
                    $updatedRates[] = [
                        'flag' => $currency->flag,
                        'currency_id' => $currency->id,
                        'exchange_rate' => (string) $exchangeRate[$currencyCode]
                    ];
                }
            } else {
                // ... existing code for adding all currencies ...
            }
        } else {
            foreach ($currentRates as $currentRate) {
                $currency = $currencies->firstWhere('id', $currentRate['currency_id']);
                if ($currency) {
                    $code = $currency->code;
                    // Only update the specified currency if currencyCode is provided
                    if ($currencyCode && $code !== $currencyCode) {
                        $updatedRates[] = $currentRate;
                        continue;
                    }

                    if (isset($exchangeRate[$code])) {
                        $currentRate['exchange_rate'] = (string) $exchangeRate[$code];
                    }
                }
                $updatedRates[] = $currentRate;
            }
        }

        $agencyCurrency->exchange_rate = json_encode($updatedRates);
        $agencyCurrency->save();
    }

    public function getExchangeRate($currencyId)
    {
        $agency = userAgency();
        $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->first();
        $currency = Currency::find($currencyId);
        $currencyCode = $currency->code;
        $provider = $agencyCurrency->provider;
        if ($provider) {
            $exchangeRateService = new CurrencyExchangeRateService($provider);
            dd($exchangeRateService);
            $exchangeRate = $exchangeRateService->updateExchangeRate($agencyCurrency);
            if ($exchangeRate) {
                return $exchangeRate;
            }
        }
        dd($currency);
        return $currency->exchange_rate;
    }
}

<?php

namespace App\Services;

use App\Models\CurrencyExchangeProvider;
use Exception;
use Illuminate\Support\Facades\Http;

class CurrencyExchangeRateService
{
    /**
     * Get the exchange rate for the given currency code.
     *
     * @param string $currencyCode
     * @return float
     */
    public function updateExchangeRate(CurrencyExchangeProvider $provider, string $currencyCode)
    {
        $exchangeRate = $this->fetchExchangeRate($provider, $currencyCode);

        $this->updateRate($provider, $exchangeRate);

        return $exchangeRate;
    }

    /**
     * Fetch the exchange rate for the given currency code.
     *
     * @param string $currencyCode
     * @return float
     */
    private function fetchExchangeRate(CurrencyExchangeProvider $provider, string $currencyCode)
    {
        $url = $provider->provider_url;
        $response = Http::get($url);

        if ($response->failed()) {
            throw new Exception('Failed to fetch exchange rate.');
        }

        $exchangeRate = $response->json('conversion_rates');
        if (!$exchangeRate) {
            throw new Exception('Invalid exchange rate.');
        }

        return $exchangeRate;
    }

    /**
     * Update the exchange rate for the given provider.
     *
     * @param CurrencyExchangeProvider $provider
     * @param float $exchangeRate
     * @return void
     */
    private function updateRate(CurrencyExchangeProvider $provider, $exchangeRate): void
    {
        $provider->update([
            'exchange_rate' => json_encode($exchangeRate),
        ]);
    }
}

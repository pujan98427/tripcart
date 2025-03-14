<?php

namespace App\Repositories\CurrencyExchange;

use App\Models\AgencyCurrencySetting;
use App\Models\CurrencyExchangeProvider;

class ExchangeRateApi extends CurrencyExchange
{
    public function fetchExchangeRate(AgencyCurrencySetting $agencyCurrency)
    {
        $apiKey = $agencyCurrency->currency_exchange_provider_api_key;

        if (!$apiKey) {
            throw new \Exception('Exchange rate API key not found');
        }

        $apiUrl = $agencyCurrency->provider->provider_url;
        $apiUrl = str_replace('{API_KEY}', $apiKey, $apiUrl);

        $response = file_get_contents($apiUrl);

        if (!$response) {
            throw new \Exception('Failed to fetch exchange rates');
        }

        $data = json_decode($response, true);

        if (!isset($data['conversion_rates'])) {
            throw new \Exception('Invalid response from exchange rate API');
        }

        return $data['conversion_rates'];
    }
}

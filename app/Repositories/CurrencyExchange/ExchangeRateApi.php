<?php

namespace App\Repositories\CurrencyExchange;

use App\Exceptions\ExchangeRateException;
use App\Models\AgencyCurrencySetting;
use App\Models\CurrencyExchangeProvider;
use Illuminate\Support\Facades\Http;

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

        /**
         * * Check if the agency currency is not USD
         * * If not, append the base currency to the API URL
         */
        $agencyCurrencyCode = $agencyCurrency->currency->code;
        if ($agencyCurrencyCode !== 'USD') {
            $apiUrl = str_replace('USD', $agencyCurrencyCode, $apiUrl);
        }

        $response = Http::get($apiUrl)->body();

        if (!$response) {
            throw new \Exception('Failed to fetch exchange rates');
        }

        $data = json_decode($response, true);
        if (!isset($data['conversion_rates'])) {
            throw new ExchangeRateException('ExchangeRateAPI: ' . $data['message'] ?? 'Invalid response from exchange rate API');
        }

        return $data['conversion_rates'];
    }
}

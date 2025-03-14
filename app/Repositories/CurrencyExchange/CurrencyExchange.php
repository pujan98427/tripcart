<?php

namespace App\Repositories\CurrencyExchange;

use App\Models\AgencyCurrencySetting;
use App\Models\CurrencyExchangeProvider;
use Exception;

abstract class CurrencyExchange
{
    protected array $config = [];
    // public function __construct()
    // {
    //     $this->setConfig();
    // }

    public static function create(AgencyCurrencySetting $agencyCurrency): CurrencyExchange
    {

        $provider = $agencyCurrency->provider;
        switch ($provider->provider_name) {
            case 'ExchangeRateApi':
                return new ExchangeRateApi();
            case 'CurrencyFreaks':
                return new CurrencyFreaks();
            default:
                throw new Exception("Invalid provider: $provider");
        }
    }

    // private function setConfig()
    // {
    //     $this->config = [
    //         'api_key' => $this->agencyCurrency->currency_exchange_provider_api_key,
    //         'provider_url' => $this->agencyCurrency->provider->provider_url,
    //     ];
    // }

    abstract public function fetchExchangeRate(AgencyCurrencySetting $agencyCurrency);
}

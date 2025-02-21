<?php

namespace App\Repositories\CurrencyExchange;

abstract class CurrencyExchange
{
    public function getExchangeRate($from, $to)
    {
        // Call API to get exchange rate
    }

    public function convert($from, $to, $amount)
    {
        // $exchangeRate = $this->getExchangeRate($from, $to);
        // return $amount * $exchangeRate;
    }

    public function convertToUSD($from, $amount)
    {
        return $this->convert($from, 'USD', $amount);
    }

    public function convertFromUSD($to, $amount)
    {
        return $this->convert('USD', $to, $amount);
    }
}

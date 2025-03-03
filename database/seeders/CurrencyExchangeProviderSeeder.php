<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CurrencyExchangeProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $providers = [
            [
                'provider_name' => 'ExchangeRate-API',
                'provider_url' => 'https://v6.exchangerate-api.com/v6/6dd98a11246430697fbaa43f/latest/USD',
                'api_key' => '6dd98a11246430697fbaa43f',
                'exchange_rate' => null,
                'base_currency' => 'USD'
            ]
        ];

        foreach ($providers as $provider) {
            \App\Models\CurrencyExchangeProvider::create($provider);
        }
    }
}

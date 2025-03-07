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
                'provider_url' => 'https://v6.exchangerate-api.com/v6/{API_KEY}/latest/USD',
            ]
        ];

        foreach ($providers as $provider) {
            \App\Models\CurrencyExchangeProvider::create($provider);
        }
    }
}

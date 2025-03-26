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
                'provider_name' => 'ExchangeRateApi',
                'provider_url' => 'https://v6.exchangerate-api.com/v6/{API_KEY}/latest/USD',
                'link' => 'https://www.exchangerate-api.com/',
            ],
            [
                'provider_name' => 'CurrencyFreaks',
                'provider_url' => 'https://api.currencyfreaks.com/v2.0/rates/latest?apikey={API_KEY}',
                'link' => 'https://currencyfreaks.com/',
            ]
        ];
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        \App\Models\CurrencyExchangeProvider::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
        foreach ($providers as $provider) {
            \App\Models\CurrencyExchangeProvider::updateOrCreate(
                ['provider_name' => $provider['provider_name']],
                $provider
            );
        }
    }
}

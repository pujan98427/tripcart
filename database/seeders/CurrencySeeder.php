<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = file_get_contents(public_path('js/currencies.json'));
        $currencies = json_decode($json, true);

        $oldCUrrenciesJson = file_get_contents(public_path('js/old_currencies.json'));
        $oldCurrencies = json_decode($oldCUrrenciesJson, true);

        $agencies = \App\Models\Agency::all();

        foreach ($agencies as $agency) {
            $matchingCurrency = array_filter($oldCurrencies, function ($currency) use ($agency) {
                return $currency['symbol'] === $agency->currency;
            });

            if (!empty($matchingCurrency)) {
                $matchingCurrency = array_values($matchingCurrency)[0];
            } else {
                continue;
            }
            $data[] = [
                'agency_id' => $agency->id,
                'old_currency_code' => strtoupper($matchingCurrency['code']),
            ];
        }

        foreach ($data as $agency) {
            $matchingNewCurrency = array_filter($currencies, function ($currency) use ($agency) {
                return $currency['code'] === $agency['old_currency_code'];
            });
            if (!empty($matchingNewCurrency)) {
                $matchingNewCurrency = array_values($matchingNewCurrency)[0];
                \App\Models\Agency::where('id', $agency['agency_id'])
                    ->update(['currency' => $matchingNewCurrency['symbol']]);
            }
        }
    }
}

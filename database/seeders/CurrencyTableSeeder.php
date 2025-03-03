<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CurrencyTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = file_get_contents(public_path('js/currencies.json'));
        $currencies = json_decode($json, true);
        foreach ($currencies as $currency) {
            Currency::insert([
                'code' => $currency['code'],
                'label' => $currency['label'],
                'symbol' => $currency['symbol'],
                'flag' => $currency['flag'] ?? null,
            ]);
        }
    }
}

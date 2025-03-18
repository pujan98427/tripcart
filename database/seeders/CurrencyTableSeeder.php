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
        \DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Currency::truncate();
        foreach ($currencies as $currency) {
            Currency::insert([
                'code' => $currency['code'],
                'label' => $currency['label'],
                'symbol' => $currency['symbol'],
                'flag' => $currency['flag'] ?? null,
                'country_code' => $currency['country_code'] ?? null,
            ]);
        }
        \DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}

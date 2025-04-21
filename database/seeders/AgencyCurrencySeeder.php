<?php

namespace Database\Seeders;

use App\Models\AgencyCurrencySetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgencyCurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agencies = DB::table('agencies')->get();
        $currencies = DB::table('currencies')->get()->keyBy('code');
        $currencieswithsymbol = DB::table('currencies')->whereNotNull('symbol')->get()->keyBy('symbol');
        foreach ($agencies as $agency) {
            $oldCurrency = trim(preg_replace('/^([A-Z]{3}).*$/', '$1', $agency->currency));
            if($oldCurrency == '$'){
                $oldCurrency = 'USD';
            }
            if (!empty($oldCurrency) && isset($currencies[$oldCurrency])) {
                $currencyId = $currencies[$oldCurrency]->id;
                // Check if record already exists before inserting
                $existingRecord = AgencyCurrencySetting::where('agency_id', $agency->id)
                    ->first();

                if (!$existingRecord) {
                    AgencyCurrencySetting::insert([
                        'agency_id' => $agency->id,
                        'currency_id' => $currencyId,
                        'decimal_separator' => '.',
                        'thousand_separator' => ',',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }elseif(!empty($oldCurrency) && isset($currencieswithsymbol[$oldCurrency])){
                $currencyId = $currencieswithsymbol[$oldCurrency]->id;
                $existingRecord = AgencyCurrencySetting::where('agency_id', $agency->id)
                    ->first();

                if (!$existingRecord) {
                    AgencyCurrencySetting::insert([
                        'agency_id' => $agency->id,
                        'currency_id' => $currencyId,
                        'decimal_separator' => '.',
                        'thousand_separator' => ',',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}

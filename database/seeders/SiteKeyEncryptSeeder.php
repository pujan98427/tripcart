<?php

namespace Database\Seeders;

use App\Models\Feature;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;

class SiteKeyEncryptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $features = Feature::all();
        foreach($features as $feature){
            $feature->update([
                'reCaptcha_site_key' => Crypt::encryptString(json_decode($feature->site_key)),
                'reCaptcha_secret_key' => Crypt::encryptString(json_decode($feature->secret_key)),
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddSupportedCountriesPaymentGateways extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $supportedCountries = [
            'stripe' => ['United States', 'United Kingdom', 'France', 'Germany','Australia','Canada','Italy'],
            'paypal' => ['United States','Germany','United Kingdom','Italy','France','Canada','Australia' ] ,
            'cybersource' =>['United States', 'United Kingdom', 'Australia', 'New Zealand' ] ,
            'authorize_net' =>['United States', 'United Kingdom', 'Australia', 'New Zealand' ] ,
            'nabil_bank' =>['Nepal'],
            'razor_pay' =>['India'],
            'himalayan_bank' =>['Nepal'],
            'xendit' =>['Indonesia','Philippines','Malaysia','Thailand','Vietnam'],
            'revolut' =>['Egypt', 'Saudi Arabia'],
            'global_ime' =>['Nepal'],
            'midtrans' =>['Nigeria'],
        ];
    }
}

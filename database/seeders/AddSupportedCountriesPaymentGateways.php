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
            'stripe' => ['America', 'Canada', 'United Kingdom', 'Australia',],
            'paypal' => ['United States', 'United Kingdom', 'Australia', 'New Zealand' ] ,
            'cybersource' =>['United States', 'United Kingdom', 'Australia', 'New Zealand' ] ,
            'authorize_net' =>['United States', 'United Kingdom', 'Australia', 'New Zealand' ] ,
            'nabil_bank' =>['Egypt', 'Saudi Arabia'],
            'razor_pay' =>['India'],
            'himalayan_bank' =>['Nepal'],
            'xendit' =>['Egypt', 'Saudi Arabia'],
            'revolut' =>['Egypt', 'Saudi Arabia'],
            'global_ime' =>['Egypt', 'Saudi Arabia'],
            'midtrans' =>['Nigeria'],
        ];
    }
}

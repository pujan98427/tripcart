<?php

namespace Database\Seeders;

use App\Models\GatewayMethod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
class GatewayMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('gateway_methods')->truncate();
        DB::table('gateway_method_consets')->truncate();
        Schema::enableForeignKeyConstraints();
        $methods = [
            [
                'name'=>'Mastercard', 'slug'=>'mastercard', 'icon'=>'images/payment/mastercard.png', 'is_active'=>true, 'sort_order'=>1
            ],
            [
                'name'=>'Visa', 'slug'=>'visa', 'icon'=>'images/payment/visa.png', 'is_active'=>true, 'sort_order'=>2
            ],
            [
                'name'=>'American Express', 'slug'=>'american-express', 'icon'=>'images/payment/americanExpress.png', 'is_active'=>true, 'sort_order'=>3
            ],
            [
                'name'=>'Discover', 'slug'=>'discover', 'icon'=>'images/payment/Discover.png', 'is_active'=>true, 'sort_order'=>4
            ],
            [
                'name'=>'Paypal', 'slug'=>'paypal', 'icon'=>'images/payment/paypal2.png', 'is_active'=>true, 'sort_order'=>5
            ]
        ];
        array_walk($methods, fn($method) => GatewayMethod::create($method));
    }
}

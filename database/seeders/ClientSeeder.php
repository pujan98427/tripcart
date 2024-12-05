<?php

namespace Database\Seeders;

use App\Models\Seo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seos = Seo::all();
        foreach ($seos as $seo) {
            $seo->update([
                "client_account"     => "my-account",
            ]);
        }
    }
}

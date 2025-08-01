<?php

namespace Database\Seeders;

use App\Models\AccessCredential;
use App\Models\Agency;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AccessCredentialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agencies = Agency::all();
        foreach ($agencies as $agency) {
            AccessCredential::create([
                'agency_id' => $agency->id,
                'name' => $agency->name,
                'access_type' => [],
                'api_key' => Str::random(32),
                'api_secret' => Str::random(32),
                'is_active' => true,
            ]);
        }
    }
}

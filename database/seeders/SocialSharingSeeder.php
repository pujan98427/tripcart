<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\SocialSharing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SocialSharingSeeder extends Seeder
{
    public function run(): void
    {
        $platforms = [
            ['name' => 'Facebook', 'order' => 1],
            ['name' => 'Twitter', 'order' => 2],
            ['name' => 'Pinterest', 'order' => 3],
            ['name' => 'LinkedIn', 'order' => 4],
            ['name' => 'WhatsApp', 'order' => 5],
            ['name' => 'Reddit', 'order' => 6],
            ['name' => 'Telegram', 'order' => 7],
            ['name' => 'Email', 'order' => 8],
        ];
        $agencies = Agency::all();
        foreach ($agencies as $agency) {
            if (!isset($agency->socialSharing) || count($agency->socialSharing) < 1) {
                foreach ($platforms as $platform) {
                    SocialSharing::updateOrCreate([
                        'agency_id' => $agency->id,
                        'name' => $platform['name'],
                    ], [
                        'order' => $platform['order'],
                        'enabled' => true,
                    ]);
                }
            }
                
        }
    }
}

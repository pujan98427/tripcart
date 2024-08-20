<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Services\InitialResourceCreatorService;
use Illuminate\Database\Seeder;

class ContactPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agencies = Agency::all();
        foreach ($agencies as $agency) {
            InitialResourceCreatorService::createContactForm($agency->user ,$agency);
        }
    }
}

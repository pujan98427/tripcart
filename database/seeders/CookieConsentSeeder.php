<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\CookieConsent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CookieConsentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agencies = Agency::all();
        foreach ($agencies as $agency) {
            if (!$agency->cookieConsent) {
                CookieConsent::create([
                    'agency_id' => $agency->id,
                    'consent_message' => 'We use cookies to ensure that we give you the best experience on our website.',
                    'button_label' => 'Got It',
                    'blog_page_id' => null,
                ]);
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\AccessCredential;
use App\Models\Agency;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AccessCredentialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accessTypesConfig = config('api_integrations.access_type_lists', []);
        if (!$accessTypesConfig) {
            return;
        }

        // Build a flat array of all event keys (e.g. booking.view_one, customer.view_all, etc.)
        $allAccessTypes = collect($accessTypesConfig)
            ->flatMap(function ($category, $resource) {
                return collect($category['events'] ?? [])
                    ->pluck('event')
                    ->map(fn($event) => $event);
            })
            ->values()
            ->toArray();

        Agency::query()->each(function ($agency) use ($allAccessTypes) {
            if (!AccessCredential::where('agency_id', $agency->id)->exists()) {
                $plainApiKey = Str::random(config('api_integrations.max_api_key_length', 32));
                $plainApiSecret = Str::random(config('api_integrations.max_api_secret_length', 32));

                $apiKeyToStore = encode($plainApiKey);
                $apiSecretToStore = encode($plainApiSecret);

                $accessCredential = AccessCredential::create([
                    'agency_id'   => $agency->id,
                    'uuid'        => (string) Str::uuid(),
                    'name'        => $agency->title,
                    'access_type' => $allAccessTypes,
                    'api_key'     => $apiKeyToStore,
                    'api_secret'  => $apiSecretToStore,
                    'is_active'   => true,
                ]);

                $this->command->info("AccessCredential created for agency: {$agency->title}");
                $this->command->info("  API Key:     {$plainApiKey}");
                $this->command->info("  API Secret:  {$plainApiSecret}");
            }
        });
    }
}

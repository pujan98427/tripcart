<?php

namespace Database\Seeders;

use App\Models\AccessCredential;
use App\Models\Agency;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class AccessCredentialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accessTypesConfig = config('private_api.access_type_lists', []);
        if (!$accessTypesConfig) {
            return;
        }

        $allAccessTypes = collect($accessTypesConfig)
            ->flatMap(fn($actions, $resource) =>
                collect($actions)->keys()->map(fn($action) => "{$resource}.{$action}")
            )
            ->values()
            ->toArray();

        Agency::query()->each(function ($agency) use ($allAccessTypes) {
            $agencyName = $agency->name ?? null;
            if (empty($agencyName)) {
                $agencyName = 'Agency ' . $agency->id;
            }

            if (!AccessCredential::where('agency_id', $agency->id)->exists()) {
                $plainApiKey = Str::random(config('private_api.max_api_key_length', 32));
                $plainApiSecret = Str::random(config('private_api.max_api_secret_length', 32));

                $accessCredential = AccessCredential::create([
                    'agency_id'   => $agency->id,
                    'uuid'        => (string) Str::uuid(),
                    'name'        => $agencyName,
                    'access_type' => $allAccessTypes,
                    'api_key'     => Hash::make($plainApiKey),
                    'api_secret'  => Hash::make($plainApiSecret),
                    'is_active'   => true,
                ]);

                // Output terminal info for the created credentials
                $this->command->info("AccessCredential created for agency: {$agencyName}");
                $this->command->info("  API Key:     {$plainApiKey}");
                $this->command->info("  API Secret:  {$plainApiSecret}");
                $this->command->info("  Credential ID: {$accessCredential->id}");
            }
        });
    }
}

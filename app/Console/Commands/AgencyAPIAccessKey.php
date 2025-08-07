<?php

namespace App\Console\Commands;

use App\Models\AccessCredential;
use Illuminate\Console\Command;

class AgencyAPIAccessKey extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'api:access-key {agency_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Display API access credentials for a given agency.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $agencyId = $this->argument('agency_id');

        $accessCredentials = AccessCredential::where('agency_id', $agencyId)->get();

        if ($accessCredentials->isEmpty()) {
            $this->warn("No access credentials found for agency ID: {$agencyId}");
            return;
        }

        foreach ($accessCredentials as $accessCredential) {
            $this->line('-----------------------------');
            $this->info('Name: ' . ($accessCredential->name ?? 'N/A'));
            $this->info('API Key: ' . ($this->decodeValue($accessCredential->api_key)));
            $this->info('API Secret: ' . ($this->decodeValue($accessCredential->api_secret)));

            $accessType = $accessCredential->access_type ?? 'N/A';
            if (is_array($accessType)) {
                $accessType = json_encode($accessType);
            }
            $this->info('Access Type: ' . $accessType);
        }
        $this->line('-----------------------------');
    }

    /**
     * Decode the given value if the decode function exists.
     *
     * @param string|null $value
     * @return string
     */
    protected function decodeValue($value)
    {
        if (function_exists('decode') && $value !== null) {
            return decode($value);
        }
        return $value ?? 'N/A';
    }
}

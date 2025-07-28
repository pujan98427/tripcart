<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class SyncReviewRating extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-review-rating {agency_id? : The ID of the agency (optional)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync review ratings for a specific agency or for all agencies if no agency_id is provided';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $agencyId = $this->argument('agency_id');

        $startMsg = str_repeat('#', 50) . ' Starting Review Sync Operation ' . str_repeat('#', 50);
        $endMsg = str_repeat('#', 50) . ' Review Sync Operation Completed ' . str_repeat('#', 50);

        $this->info($startMsg);
        Log::info($startMsg);

        $commands = [
            'app:sync-review-rating-for-google',
            'app:sync-review-rating-for-tripadvisor',
            'app:sync-review-rating-for-trustpilot',
        ];

        foreach ($commands as $command) {
            if ($agencyId) {
                $startCmdMsg = str_repeat('*', 10) . ' Starting ' . $command . ' for agency: ' . $agencyId . ' ' . str_repeat('*', 10);
                $endCmdMsg = str_repeat('*', 10) . ' ' . $command . ' completed for agency: ' . $agencyId . ' ' . str_repeat('*', 10);

                $this->info($startCmdMsg);
                Log::info($startCmdMsg);

                Artisan::call($command, ['agency_id' => $agencyId]);

                $this->info($endCmdMsg);
                Log::info($endCmdMsg);
            } else {
                $startCmdMsg = str_repeat('*', 10) . ' Starting ' . $command . ' ' . str_repeat('*', 10);
                $endCmdMsg = str_repeat('*', 10) . ' ' . $command . ' completed ' . str_repeat('*', 10);

                $this->info($startCmdMsg);
                Log::info($startCmdMsg);

                Artisan::call($command);

                $this->info($endCmdMsg);
                Log::info($endCmdMsg);
            }
        }

        $this->info($endMsg);
        Log::info($endMsg);
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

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

        $this->info(str_repeat('#', 33) . ' Starting Review Sync Operation ' . str_repeat('#', 33));

        $commands = [
            'app:sync-review-rating-for-google',
            'app:sync-review-rating-for-tripadvisor',
            'app:sync-review-rating-for-trustpilot',
        ];

        foreach ($commands as $command) {
            if ($agencyId) {
                Artisan::call($command, ['agency_id' => $agencyId]);
            } else {
                Artisan::call($command);
            }
        }

        $this->info(str_repeat('#', 33) . ' Review Sync Operation Completed ' . str_repeat('#', 33));
    }
}

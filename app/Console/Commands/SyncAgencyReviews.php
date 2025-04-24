<?php

namespace App\Console\Commands;

use App\Models\Agency;
use App\Jobs\SyncRatingReviews;
use Illuminate\Console\Command;

class SyncAgencyReviews extends Command
{
    protected $signature = 'reviews:sync {agency_id?}';
    protected $description = 'Sync reviews for specified agency or all agencies';

    public function handle()
    {
        $agencyId = $this->argument('agency_id');

        if ($agencyId) {
            $agency = Agency::findOrFail($agencyId);
            SyncRatingReviews::dispatch($agency);
            $this->info("Syncing reviews for agency: {$agency->title}");
        } else {
            $agencies = Agency::whereHas('review', function($query) {
                $query->where('show_google_review', true)
                    ->orWhere('show_tripadvisor_review', true)
                    ->orWhere('show_trustpilot_review', true);
            })->get();

            foreach ($agencies as $agency) {
                SyncRatingReviews::dispatch($agency);
                $this->info("Queued sync for agency: {$agency->title}");
            }
        }
    }
}
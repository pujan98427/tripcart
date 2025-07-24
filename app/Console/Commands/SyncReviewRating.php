<?php

namespace App\Console\Commands;

use App\Models\Agency;
use Illuminate\Console\Command;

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

        $this->info("################################# Starting Review Sync Operation #################################");

        if ($agencyId) {
            $this->syncReviewsForAgency($agencyId);
        } else {
            $this->syncReviewsForAllAgencies();
        }

        $this->info("################################# Review Sync Operation Completed #################################");
    }

    private function syncReviewsForAgency($agencyId)
    {
        $agency = Agency::find($agencyId);
        if (!$agency) {
            $this->error("Agency with ID {$agencyId} not found for review sync.");
            return 1;
        }
        $this->processSyncForAgency($agency);
    }

    private function syncReviewsForAllAgencies()
    {
        $agency = Agency::first();
        $this->processSyncForAgency($agency);
    }

    private function processSyncForAgency($agency)
    {
        $this->info("************************************* Syncing reviews for agency: {$agency->title} *************************************");
        $this->syncGoogleReviews($agency);
        $this->syncTripadvisorReviews($agency);
        $this->syncTrustpilotReviews($agency);
        $this->info("************************************* Review sync operation completed for agency: {$agency->title} *************************************");
    }

    private function syncGoogleReviews($agency)
    {
        if ($agency->review->show_google_review) {
            $this->info("***************** Syncing google reviews for agency: {$agency->title} ******************");
            $this->fetchGoogleReviews($agency);
            $this->info("***************** Google reviews synced for agency: {$agency->title} ******************");
        }
    }

    private function syncTripadvisorReviews($agency)
    {
        if ($agency->review->show_tripadvisor_review) {
            $this->info("***************** Syncing tripadvisor reviews for agency: {$agency->title} ******************");
            $this->fetchTripadvisorReviews($agency);
            $this->info("***************** Tripadvisor reviews synced for agency: {$agency->title} ******************");
        }
    }

    private function syncTrustpilotReviews($agency)
    {
        if ($agency->review->show_trustpilot_review) {
            $this->info("***************** Syncing trustpilot reviews for agency: {$agency->title} ******************");
            $this->fetchTrustpilotReviews($agency);
            $this->info("***************** Trustpilot reviews synced for agency: {$agency->title} ******************");
        }
    }

    private function fetchGoogleReviews($agency)
    {
        if ($agency->review->show_google_review) {
            $this->info("******** Fetching google reviews for agency: {$agency->title} ********");
            $this->info("******** Google reviews fetched for agency: {$agency->title} ********");
        }
    }

    private function fetchTripadvisorReviews($agency)
    {
        if ($agency->review->show_tripadvisor_review) {
            $this->info("******** Fetching tripadvisor reviews for agency: {$agency->title} ********");
            $this->info("******** Tripadvisor reviews fetched for agency: {$agency->title} ********");
        }
    }

    private function fetchTrustpilotReviews($agency)
    {
        if ($agency->review->show_trustpilot_review) {
            $this->info("******** Fetching trustpilot reviews for agency: {$agency->title} ********");
            $this->info("******** Trustpilot reviews fetched for agency: {$agency->title} ********");
        }
    }
}

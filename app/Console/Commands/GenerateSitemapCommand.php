<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\GenerateSitemap;

class GenerateSitemapCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-sitemap {agencyId? : The ID of the agency to generate sitemap for (optional)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dispatch the sitemap generation job, optionally for a specific agency';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $agencyId = $this->argument('agencyId');
        if ($agencyId) {
            GenerateSitemap::dispatch($agencyId);
            $this->info("Sitemap generation job dispatched for agency ID: {$agencyId}.");
        } else {
            GenerateSitemap::dispatch();
            $this->info('Sitemap generation job dispatched for all agencies.');
        }
    }
}

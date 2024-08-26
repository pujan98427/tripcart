<?php

namespace App\Console\Commands;

use App\Jobs\ProcessFactoryTripJob;
use Illuminate\Console\Command;

class ProcessFactoryTripCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'trip:factory';

    /**
     * The console Process factory data
     *
     * @var string
     */
    protected $description = 'Process factory data';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        ProcessFactoryTripJob::dispatch();
        $this->info('Processing factory data...');
    }
}

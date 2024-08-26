<?php

namespace App\Jobs;

use App\Models\Trip;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessFactoryTripJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $page = 1;
        $limit = 100;
        $offset = 0;

        $queryAgain = true;

        while ($queryAgain) {
            $trips = Trip::where('initial_factory', 1)
                ->where('is_active', 0)
                ->offset($offset)
                ->limit($limit * $page)
                ->get();

            if (!$trips->count()) {
                $queryAgain = false;
                break;
            }

            $trips->each(fn ($trip) => $trip->forceDelete());
            $offset = ($limit * $page) + 1;
            $page++;
        }
    }
}

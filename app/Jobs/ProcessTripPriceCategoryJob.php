<?php

namespace App\Jobs;

use App\Models\TripPriceCategory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessTripPriceCategoryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $agencyId;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $id, int $agencyId)
    {
        $this->agencyId = $agencyId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $categories = ['Adult', 'Child'];
        foreach ($categories as $category) {
            TripPriceCategory::create([
                'user_id'             => $this->id,
                'agency_id'           => $this->agencyId,
                'label'               => $category,
                'slug'                => strtolower($category),
                'is_default'          => $category === 'Adult',
                'is_system_populated' => 1,
                'status'              => $category === 'Adult' ? 1 : 0, // Only setting status of 'adult' category to active in default
            ]);
        }
    }
}

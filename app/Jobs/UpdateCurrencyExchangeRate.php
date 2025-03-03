<?php

namespace App\Jobs;

use App\Services\CurrencyExchangeRateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateCurrencyExchangeRate implements ShouldQueue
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
        // Fetch all currency exchange providers
        $providers = \App\Models\CurrencyExchangeProvider::all();

        // Update the exchange rate for each provider
        $providers->each(function ($provider) {
            $service = new CurrencyExchangeRateService();
            $service->updateExchangeRate($provider, $provider->base_currency);
        });
    }
}

<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\AgencyCurrencySetting;
use App\Services\CurrencyExchangeRateService;
use App\Services\ExchangeRateService;
use Illuminate\Support\Facades\Log;

class UpdateCurrencyExchangeRate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct() {}

    /**
     * Execute the job.
     */
    public function handle(CurrencyExchangeRateService $currencyExchangeRateService): void
    {
        $agencyCurrencyData = AgencyCurrencySetting::where('auto_update_rate', true)->with('provider')->get();
        foreach ($agencyCurrencyData as $agencyCurrency) {
            if (blank($agencyCurrency->exchange_provider_id) || blank($agencyCurrency->currency_exchange_provider_api_key)) {
                continue;
            }
            $currencyExchangeRateService->updateExchangeRate($agencyCurrency);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AgencyCurrencySetting;
use App\Models\Currency;
use App\Models\CurrencyExchangeProvider;
use App\Response\ApiResponse;
use App\Services\CurrencyExchangeRateService;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function index()
    {
        $agency = userAgency();
        $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->first();
        $providers = CurrencyExchangeProvider::all();
        $currencies = Currency::all();
        return response()->json([
            'agency_currency' => $agencyCurrency,
            'providers' => $providers,
            'currencies' => $currencies,
        ]);
    }

    public function updateAgencyCurrency(Request $request)
    {
        $request->validate([
            'currency' => 'required|exists:currencies,id',
            'display_format' => 'required|string',
            'decimal_separator' => 'required',
            'thousand_separator' => 'required',
        ]);
        $agency = userAgency();
        $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->firstOrNew();
        $agencyCurrency->agency_id = $agency->id;
        $agencyCurrency->currency_id = $request->currency;
        $agencyCurrency->display_format = $request->display_format;
        $agencyCurrency->decimal_separator = $request->decimal_separator;
        $agencyCurrency->thousand_separator = $request->thousand_separator;
        $agencyCurrency->save();
        return response()->json(['message' => 'Agency currency updated successfully.']);
    }

    public function updateRate()
    {
        // Fetch all currency exchange providers
        $providers = \App\Models\CurrencyExchangeProvider::all();

        // Update the exchange rate for each provider
        $providers->each(function ($provider) {
            $service = new CurrencyExchangeRateService();
            $service->updateExchangeRate($provider, $provider->base_currency);
        });

        return response()->json(['message' => 'Exchange rate updated successfully.']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Resources\AgencyCurrencyResource;
use App\Models\AgencyCurrencySetting;
use App\Models\Currency;
use App\Models\CurrencyExchangeProvider;
use App\Services\CurrencyExchangeRateService;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    private $currencyExchangeRateService;

    public function __construct(CurrencyExchangeRateService $currencyExchangeRateService)
    {
        $this->currencyExchangeRateService = $currencyExchangeRateService;
    }

    public function index()
    {
        $agency = userAgency();
        $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->first();
        $providers = CurrencyExchangeProvider::all();
        $currencies = Currency::all();
        return response()->json([
            'agency_currency' => new AgencyCurrencyResource($agencyCurrency),
            'providers' => $providers,
            'currencies' => $currencies,
        ]);
    }

    public function updateAgencyCurrency(Request $request)
    {
        $request->validate([
            'currency_id' => 'required|exists:currencies,id',
            'display_format' => 'required|string',
            'decimal_separator' => 'required',
            'thousand_separator' => 'required',
        ]);
        $agency = userAgency();
        $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->firstOrNew();
        $agencyCurrency->agency_id = $agency->id;
        $agencyCurrency->currency_id = $request->currency_id;
        $agencyCurrency->display_format = $request->display_format;
        $agencyCurrency->decimal_separator = $request->decimal_separator;
        $agencyCurrency->thousand_separator = $request->thousand_separator;
        $agencyCurrency->save();
        return response()->json(['message' => 'Agency currency updated successfully.']);
    }

    public function updateCurrencySwitcher(Request $request)
    {
        $request->validate([
            'currency_exchange_provider_api_key' => 'required',
            'auto_update_rate' => 'required|boolean',
            'decimal' => 'required|integer',
            'decimal_round' => 'required|boolean',
            'display_currency_switcher' => 'required|boolean',
            'geolocation' => 'required|boolean',
            'sticky_switcher' => 'required|boolean',
            'exchange_provider_id' => 'required|integer',
        ]);

        /**
         * Remove duplicate exchange rates
         * Remove null currency_id and exchange_rate
         */
        $uniqueCurrencies = [];
        $request->exchange_rate = array_filter($request->exchange_rate, function ($rate) use (&$uniqueCurrencies) {
            if (!is_null($rate['currency_id']) && !is_null($rate['exchange_rate'])) {
                if (!in_array($rate['currency_id'], $uniqueCurrencies)) {
                    $uniqueCurrencies[] = $rate['currency_id'];
                    return true;
                }
            }
            return false;
        });

        /**
         * Update agency currency
         */
        $agency = userAgency();
        $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->first();
        $agencyCurrency->display_currency_switcher = $request->display_currency_switcher;
        $agencyCurrency->geolocation = $request->geolocation;
        $agencyCurrency->sticky_switcher = $request->sticky_switcher;
        $agencyCurrency->exchange_provider_id = $request->exchange_provider_id;
        $agencyCurrency->decimal = $request->decimal;
        $agencyCurrency->decimal_round = $request->decimal_round;
        $agencyCurrency->auto_update_rate = $request->auto_update_rate;
        $agencyCurrency->currency_exchange_provider_api_key = $request->currency_exchange_provider_api_key;
        $agencyCurrency->exchange_rate = json_encode($request->exchange_rate);
        $agencyCurrency->save();

        return response()->json(['message' => 'Success']);
    }

    public function updateRates()
    {
        $agency = userAgency();
        $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->with('provider')->first();
        $this->currencyExchangeRateService->updateExchangeRate($agencyCurrency);
        return response()->json(['message' => 'Success']);
    }

    public function toggleDisplayCurrencySwitcher(Request $request)
    {
        $request->validate([
            'display_currency_switcher' => 'required|boolean',
        ]);
        $agency = userAgency();
        $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->first();
        $agencyCurrency->display_currency_switcher = (bool)$request->display_currency_switcher;
        $agencyCurrency->save();
        return response()->json(['message' => 'Success']);
    }
}

<?php

namespace App\Http\Controllers;

use App\CacheService\AgencyCacheService;
use App\Http\Requests\Currency\AgencyCurrencyRequest;
use App\Http\Requests\Currency\CurrencySwitcherRequest;
use App\Http\Resources\AgencyCurrencyResource;
use App\Models\Agency;
use App\Models\AgencyCurrencySetting;
use App\Models\Currency;
use App\Models\CurrencyExchangeProvider;
use App\Services\CurrencyExchangeRateService;
use Illuminate\Http\Request;
use App\Services\Redis\Agency\RedisService;

class CurrencyController extends Controller
{
    private $currencyExchangeRateService;
    private $redisService;
    public function __construct(CurrencyExchangeRateService $currencyExchangeRateService)
    {
        $this->currencyExchangeRateService = $currencyExchangeRateService;
        $this->redisService = new RedisService();
    }

    public function index()
    {
        $agency = userAgency();

        $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->first();
        if (!$agencyCurrency) {
            $agencyCurrency = new AgencyCurrencySetting();
            $agencyCurrency->agency_id = $agency->id;
            $agencyCurrency->currency_id = 149; // USD
            $agencyCurrency->display_format = '{currency_code} {currency_symbol}{amount}';
            $agencyCurrency->save();
        }
        $providers = CurrencyExchangeProvider::all();
        $currencies = Currency::all();
        return response()->json([
            'agency_currency' => new AgencyCurrencyResource($agencyCurrency),
            'providers' => $providers,
            'currencies' => $currencies,
        ]);
    }

    public function updateAgencyCurrency(AgencyCurrencyRequest $request)
    {
        $agency = userAgency();
        $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->firstOrNew();
        $agencyCurrency->agency_id = $agency->id;
        $agencyCurrency->currency_id = $request->currency_id;
        $agencyCurrency->display_format = $request->display_format;
        $agencyCurrency->decimal_separator = $request->decimal_separator;
        $agencyCurrency->thousand_separator = $request->thousand_separator;
        $agencyCurrency->save();

//        $redisService = new \App\Services\Redis\Agency\RedisService();
//        $redisService->flushAll();
        $agencyCacheService = new AgencyCacheService();
        $agencyCacheService->updateCache($agency);
        return response()->json(['message' => 'Agency currency updated successfully.']);
    }

    public function updateCurrencySwitcher(CurrencySwitcherRequest $request)
    {
        /**
         * Remove duplicate exchange rates
         * Remove null currency_id and exchange_rate
         */
        $uniqueCurrencies = [];
        if ($request->exchange_rate) {
            $request->exchange_rate = array_filter($request->exchange_rate, function ($rate) use (&$uniqueCurrencies) {
                if (!is_null($rate['currency_id'])) {
                    if (!in_array($rate['currency_id'], $uniqueCurrencies)) {
                        $uniqueCurrencies[] = $rate['currency_id'];
                        return true;
                    }
                }
                return false;
            });
        }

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

        $this->redisService->deleteMatching('selected-currency');

        return response()->json(['message' => 'Success']);
    }

    public function updateRates()
    {
        try {
            $agency = userAgency();
            $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->with('provider')->first();
            if (blank($agencyCurrency->exchange_provider_id) || blank($agencyCurrency->currency_exchange_provider_api_key)) {
                return response()->json(['message' => 'Please select exchange provider and enter api key'], 422);
            }
            $returnMessage = $this->currencyExchangeRateService->updateExchangeRate($agencyCurrency);
            return response()->json(['message' => 'Success']);
        } catch (\App\Exceptions\ExchangeRateException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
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

    public function resetCurrency(Request $request)
    {
        $request->validate([
            'currency_id' => 'required|exists:currencies,id',
            'exchange_rate' => 'required|numeric',
        ]);
        $agency = userAgency();
        $agencyCurrency = AgencyCurrencySetting::where('agency_id', $agency->id)->first();
        $currency = Currency::find($request->currency_id);
        $currencyCode = $currency->code;
        $this->currencyExchangeRateService->updateExchangeRate($agencyCurrency, $currencyCode);
        return response()->json(['message' => 'Success']);
    }
}

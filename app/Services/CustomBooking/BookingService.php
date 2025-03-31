<?php


namespace App\Services\CustomBooking;

use App\Models\Agency;
use App\Models\Currency;
use App\Models\CustomPayment\CustomPayment as PaymentModel;

class BookingService
{    
    public static function getCurrencyCode(PaymentModel $booking, bool $isCodeInUpperCase)
    {
        $agency = Agency::where('id', $booking->agency_id)->first();
        $currencySymbol = $agency->currency_symbol ?? '$';

        $requiredFormattedCurrencyCode = 'usd';
        $requiredFormattedCurrencyCode = self::getCodeBasedOnSymbol($currencySymbol);
        return $isCodeInUpperCase ? strtoupper($requiredFormattedCurrencyCode) : $requiredFormattedCurrencyCode;
    }

    public static function getCodeBasedOnSymbol($symbol)
    {
        // Getting the currency code of agency's currency
        $agency = auth()->check() ? userAgency() : agency();
        $currencyId = data_get($agency, 'currencySetting.currency_id');
        if ($currencyId) {
            $currency = Currency::where('id', $currencyId)->first();
            $currencyCode = $currency ? $currency->code : 'USD';
        } else {
            $currencyCode = 'USD';
        }
        return $currencyCode;
    }
}

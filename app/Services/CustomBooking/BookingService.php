<?php


namespace App\Services\CustomBooking;

use App\Models\Agency;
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
        $path = public_path('js/currencies.json');
        $currencies = \File::get($path);
        $currencyJson = json_decode($currencies, true);

        $currencyCode = 'usd';
        foreach ($currencyJson as $currency) {
            if ($currency['symbol'] === $symbol) {
                $currencyCode = $currency['code'];
                break;
            }
        }
        $domain = auth()->check() ? userAgency('domain') : agency('domain');
        return $currencyCode;
    }
}

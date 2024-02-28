<?php

namespace App\Traits\Checkout;

trait CheckoutURI
{
    public static function checkoutURIUsingStatic(string $url, string $tripSlug, string $dateSlug, string $on, string $referrer = 'self'): string
    {
        return $url . '/checkout?' . http_build_query([
            'trip' => $tripSlug,
            'reference' => $dateSlug,
            'on' => $on,
            'utm_referrer' => $referrer
        ]);
    }

    public function checkoutURI(
        string $url,
        string $tripSlug,
        string $dateSlug,
        string $on,
        string $referrer = 'self'
    ): string {
        return static::checkoutURIUsingStatic($url, $tripSlug, $dateSlug, $on, $referrer);
    }
}

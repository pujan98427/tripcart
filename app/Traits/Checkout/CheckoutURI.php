<?php

namespace App\Traits\Checkout;

trait CheckoutURI
{
    /**
     * Generates a checkout URI using static parameters.
     *
     * @param string $url
     * @param string $tripSlug
     * @param string $dateSlug
     * @param string $on
     * @param string $referrer
     * @return string
     */
    public static function checkoutURIUsingStatic(string $url, string $tripSlug, string $dateSlug, string $on, string $referrer = 'self'): string
    {
        return $url . '/checkout?' . http_build_query([
            'trip' => $tripSlug,
            'reference' => $dateSlug,
            'on' => $on,
            'utm_referrer' => $referrer
        ]);
    }

    /**
     * Generates a checkout URI.
     *
     * @param string $url
     * @param string $tripSlug
     * @param string $dateSlug
     * @param string $on
     * @param string $referrer
     * @return string
     */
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

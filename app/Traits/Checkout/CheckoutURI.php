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
    public static function checkoutURIUsingStatic(string $url, string $tripSlug, string $dateSlug, string $on, string $referrer = 'self', $counters = null, $pkg = null): string
    {
        $query = [
                'trip' => $tripSlug,
                'reference' => $dateSlug,
                'on' => $on,
                'utm_referrer' => $referrer,
            ];
            if ($counters !== null) {
                $query['counters'] = $counters;
            }
            if ($pkg !== null) {
                $query['pkg'] = $pkg;
            }
            return $url . '/checkout?' . http_build_query($query);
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
        string $referrer = 'self',
        string $counters = null,
        string $pkg = null
    ): string {
        return static::checkoutURIUsingStatic($url, $tripSlug, $dateSlug, $on, $referrer, $counters, $pkg);
    }
}

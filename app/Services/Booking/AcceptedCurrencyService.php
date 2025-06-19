<?php
namespace App\Services\Booking;

class AcceptedCurrencyService
{
    private static array $acceptedCurrencies;

    public static function initialize()
    {
        self::$acceptedCurrencies = [
            'stripe' => ['usd', 'aed', 'afn', 'all', 'amd', 'ang', 'aoa', 'ars', 'aud', 'awg', 'azn', 'bam', 'bbd', 'bdt', 'bgn', 'bhd', 'bif', 'bmd', 'bnd', 'bob', 'brl', 'bsd', 'bwp', 'byn', 'bzd', 'cad', 'cdf', 'chf', 'clp', 'cny', 'cop', 'crc', 'cve', 'czk', 'djf', 'dkk', 'dop', 'dzd', 'egp', 'etb', 'eur', 'fjd', 'fkp', 'gbp', 'gel', 'gip', 'gmd', 'gnf', 'gtq', 'gyd', 'hkd', 'hnl', 'hrk', 'htg', 'huf', 'idr', 'ils', 'inr', 'isk', 'jmd', 'jod', 'jpy', 'kes', 'kgs', 'khr', 'kmf', 'krw', 'kwd', 'kyd', 'kzt', 'lak', 'lbp', 'lkr', 'lrd', 'lsl', 'mad', 'mdl', 'mga', 'mkd', 'mmk', 'mnt', 'mop', 'mur', 'mvr', 'mwk', 'mxn', 'myr', 'mzn', 'nad', 'ngn', 'nio', 'nok', 'npr', 'nzd', 'omr', 'pab', 'pen', 'pgk', 'php', 'pkr', 'pln', 'pyg', 'qar', 'ron', 'rsd', 'rub', 'rwf', 'sar', 'sbd', 'scr', 'sek', 'sgd', 'shp', 'sle', 'sos', 'srd', 'std', 'szl', 'thb', 'tjs', 'tnd', 'top', 'try', 'ttd', 'twd', 'tzs', 'uah', 'ugx', 'uyu', 'uzs', 'vnd', 'vuv', 'wst', 'xaf', 'xcd', 'xof', 'xpf', 'yer', 'zar', 'zmw', 'usdc', 'btn', 'ghs', 'eek', 'lvl', 'svc', 'vef', 'ltl', 'sll', 'mro'],
            'paypal' => ['aud', 'brl', 'cad', 'cny', 'czk', 'dkk', 'eur', 'hkd', 'huf', 'ils', 'jpy', 'myr', 'mxn', 'twd', 'nzd', 'nok', 'php', 'pln', 'gbp', 'sgd', 'sek', 'chf', 'thb', 'usd'],
            'cybersource' => ['ars', 'aud', 'cad', 'clp', 'cny', 'cop', 'eur', 'hkd', 'inr', 'eur', 'kwd', 'myr', 'mxn', 'nzd', 'pen', 'eur', 'qar', 'sar', 'sgd', 'zar', 'eur', 'uah', 'aed', 'gbp', 'usd'],
            'himalayan_bank' => array_filter(['usd', 'npr', (config('travel-sass.himalayan_bank_checkout_url') === 'https://core.demo-paco.2c2p.com/') ? 'thb' : null]),
            'xendit' => ['idr', 'php', 'usd', 'vnd', 'thb', 'myr', 'sgd'],
            'global_ime' => ['npr', 'inr', 'usd'],
            'razor_pay' => [
                'aed', 'all', 'amd', 'ars', 'aud', 'awg', 'azn', 'bam', 'bbd', 'bdt',
                'bgn', 'bhd', 'bif', 'bmd', 'bnd', 'bob', 'brl', 'bsd', 'btn', 'bwp',
                'bzd', 'cad', 'chf', 'clp', 'cny', 'cop', 'crc', 'cup', 'cve', 'czk',
                'djf', 'dkk', 'dop', 'dzd', 'egp', 'etb', 'eur', 'fjd', 'gbp', 'ghs',
                'gip', 'gmd', 'gnf', 'gtq', 'gyd', 'hkd', 'hnl', 'hrk', 'htg', 'huf',
                'idr', 'ils', 'inr', 'iqd', 'isk', 'jmd', 'jod', 'jpy', 'kes', 'kgs',
                'khr', 'kmf', 'krw', 'kwd', 'kyd', 'kzt', 'lak', 'lkr', 'lrd', 'lsl',
                'mad', 'mdl', 'mga', 'mkd', 'mmk', 'mnt', 'mop', 'mur', 'mvr', 'mwk',
                'mxn', 'myr', 'mzn', 'nad', 'ngn', 'nio', 'nok', 'npr', 'nzd', 'omr',
                'pen', 'pgk', 'php', 'pkr', 'pln', 'pyg', 'qar', 'ron', 'rsd', 'rub',
                'rwf', 'sar', 'scr', 'sek', 'sgd', 'sll', 'sos', 'ssp', 'svc', 'szl',
                'thb', 'tnd', 'try', 'ttd', 'twd', 'tzs', 'uah', 'ugx', 'usd', 'uyu',
                'uzs', 'vnd', 'vuv', 'xaf', 'xcd', 'xof', 'xpf', 'yer', 'zar', 'zmw'
            ],
            'revolut' => ['aed', 'aud', 'bgn', 'cad', 'chf', 'clp', 'cop', 'czk', 'dkk', 'eur', 'gbp', 'hkd', 'huf', 'ils', 'inr', 'isk', 'jpy', 'krw', 'mxn', 'nok', 'nzd', 'php', 'pln', 'qar', 'ron', 'rsd', 'sar', 'sek', 'sgd', 'thb', 'try', 'usd', 'zar'],
            'midtrans' => ['idr'],
            'getnet' => ['clp'],
        ];
    }

    public static function isCurrencyAccepted($currencyCode, $paymentType): bool
    {
        self::initialize();
        if (isset(self::$acceptedCurrencies[$paymentType])) {
            return in_array($currencyCode, self::$acceptedCurrencies[$paymentType]);
        }
        return true;
    }
}

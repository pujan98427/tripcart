<?php

namespace App\Services;

/**
 * Encipher service
 * @link https://medium.com/@warodri.uk/vanilla-javascript-and-php-encryption-decryption-ec9a52fd1db7
 * @link https://web.archive.org/web/20230323072329/https://medium.com/@warodri.uk/vanilla-javascript-and-php-encryption-decryption-ec9a52fd1db7
 */
class EncipherService
{
    /**
     * Encipher text
     *
     * @param string $salt
     * @param string $textToEncipher
     * @return string|null
     */
    public static function encipher(string $salt = "", string $textToEncipher): string|null
    {
        if (!$salt) {
            $salt = config('travel-sass.signature');
        }
        $toBase64 = base64_encode($textToEncipher);
        $arrayFromEncipherText = str_split($toBase64);

        $arrayFromSalt = str_split($salt);
        $lastSaltLetter = 0;

        $encrypted = '';

        foreach ($arrayFromEncipherText as $encipherString) {
            $saltString = $arrayFromSalt[$lastSaltLetter];

            $temp = static::lookupTable($saltString, $encipherString);

            if ($temp !== null) {
                $encrypted .= $temp;
            } else {
                return null;
            }

            if ($lastSaltLetter === count($arrayFromSalt) - 1) {
                $lastSaltLetter = 0;
            } else {
                $lastSaltLetter++;
            }
        }

        return $encrypted;
    }

    /**
     * Encipher/decipher lookup table
     *
     * @param string $saltString
     * @param string $encipherString
     * @return string
     */
    private static function lookupTable(string $saltString, string $encipherString): string|null
    {
        $table = 'abcdefghijklmnopqrstuvwxyz0123456789=ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $saltPosition = strpos($table, $saltString);

        if ($saltPosition === false) {
            return null;
        }

        $encipherStringPosition = strpos($table, $encipherString);

        if ($encipherStringPosition === false) {
            return null;
        }

        $tableLength = strlen($table);

        $partOne = substr($table, $saltPosition, $tableLength);
        $partTwo = substr($table, 0, $saltPosition);
        $concatTwoParts = '' . $partOne . '' . $partTwo;

        return str_split($concatTwoParts)[$encipherStringPosition];
    }
}
<?php

namespace App\Helpers;

class EncryptionHelper

{
   private static $appHash = [
        '1' => 'L93BXJKQ6SC782IWUO.1TMA5VNDPFH4YEZ0GR',
        '2' => 'UXPFH3VNOJK42IAYT15.ZB0GRWDQSMC7L69E8',
        '5' => 'L93BXJKQ6SC78PFH4Y1TMA5VNDEZ0GR2IWUO.',
    ];


    public static function encrypt($value, $appId)
    {
        $string_length = strlen($value);
        $hash = self::$appHash[$appId];
        $hash_length = strlen($hash);
        $clave = '';
        $char = '';
        for ($i = 0; $i < $string_length; $i++) {
            $postion_inHash = strpos($hash, $value[$i]);
            if ($postion_inHash === false) {
                $char = '*';
            } else {
                $random_position = (pow($string_length + ($i * 7), 3) % $hash_length);
                $position = ($postion_inHash + (1 * $random_position) + $hash_length) % $hash_length;
                $char = $hash[$position];
            }
            $clave .= $char;
        }
        if (strpos($clave, '*') !== false) {
            $clave = str_repeat('*', $string_length);
        }

         return strrev($clave);
    }
}

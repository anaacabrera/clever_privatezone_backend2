<?php

namespace App\Services;

class LegacyAuthService
{
    /**
     * Verifica la contraseña usando el sistema antiguo de AuthMain
     */
    public function checkLegacyPassword($password, $usuario)
    {
        $dateTimeString = $usuario->createdAtDate . ' ' . $usuario->createdAtTime;
        // Intentar con el método principal de hash
        $hashedPassword = $this->hashPassword($password, $dateTimeString);
        if ($hashedPassword === $usuario->passwd) {
            return true;
        }

        // Si no funciona, intentar con el método legacy
        $legacyHash = $this->legacyHashPassword($password);
        if ($legacyHash === $usuario->passwd) {
            return true;
        }

        return false;
    }

    /**
     * Implementación del método hash_pass de AuthMain
     */
    protected function hashPassword($password, $regDate)
    {
        $regdate = strtotime($regDate);

        if (!$regdate) {
            return $this->legacyHashPassword($password);
        }

        $pre = $this->encode($regdate);
        $pos = substr($regdate, 5, 1);
        $post = $this->encode($regdate * (substr($regdate, $pos, 1)));
        return md5($pre . $password . $post);
    }

    /**
     * Implementación del método legacy_hash_pass de AuthMain
     */
    protected function legacyHashPassword($password)
    {
        $salt = "sd5a4"; // El mismo valor que en la constante AuthMain::salt
        return md5($salt . $password . $salt);
    }

    /**
     * Implementación del método encode de AuthMain
     */
    protected function encode($d)
    {
        $encoder = [
            "a", "b", "c", "d", "e", "f", "g", "h", "i", "j", "k", "l", "m",
            "n", "o", "p", "q", "r", "s", "t", "u", "v", "w", "x", "y", "z",
            "A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M",
            "N", "O", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z",
            0, 2, 3, 4, 5, 6, 7, 8, 9
        ];

        preg_match_all("/[1-9][0-9]|[0-9]/", $d, $a);
        $n = "";
        $o = count($encoder);

        foreach ($a[0] as $i) {
            if ($i < $o) {
                $n .= $encoder[$i];
            } else {
                $n .= "1" . $encoder[$i - $o];
            }
        }

        return $n;
    }
}

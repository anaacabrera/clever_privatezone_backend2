<?php

namespace App\Helpers;

use Carbon\Carbon;

class FechaHelper
{
    public static function normalizarFecha($fecha)
    {
        // ddmmaaaa
        if (preg_match('/^\d{8}$/', $fecha)) {
            // Detectar si es ddmmaaaa o yyyymmdd
            // Si los primeros 4 dígitos son un año válido, es yyyymmdd
            $anio = substr($fecha, 0, 4);
            if ($anio > 1900 && $anio < 2100) {
                return Carbon::createFromFormat('Ymd', $fecha)->format('Y-m-d');
            } else {
                return Carbon::createFromFormat('dmY', $fecha)->format('Y-m-d');
            }
        }
        // dd-mm-aaaa o dd/mm/aaaa
        if (preg_match('/^\d{2}[-\/]\d{2}[-\/]\d{4}$/', $fecha)) {
            return Carbon::createFromFormat('d-m-Y', str_replace('/', '-', $fecha))->format('Y-m-d');
        }
        return null;
    }
}

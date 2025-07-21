<?php
namespace App\Observers;

use App\Models\Factura;
use Illuminate\Support\Facades\File;

class FacturaObserver
{
    public function deleting(Factura $factura)
    {
        if ($factura->archivo) {
            $ruta = public_path('Biblioteca/facturas/' . $factura->archivo);
            if (File::exists($ruta)) {
                File::delete($ruta);
            }
        }
    }
}
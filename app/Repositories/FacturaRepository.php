<?php

namespace App\Repositories;

use App\Models\Factura;

class FacturaRepository
{
    public function create(array $data)
    {
        return Factura::create($data);
    }

    public function createMany(array $facturas)
    {
        $facturasCreadas = [];
        foreach ($facturas as $facturaData) {
            $factura = Factura::create($facturaData);
            $factura->load(['usuario' => function ($q) {
                $q->select('id', 'nombre');
            }]);
            $facturasCreadas[] = $factura;
        }
        return $facturasCreadas;
    }
}

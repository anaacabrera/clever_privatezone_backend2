<?php

namespace App\Repositories;

use App\Models\Seguimiento;

class SeguimientoRepository
{
    public function create(array $data)
    {
        return Seguimiento::create($data);
    }
}
<?php

namespace App\Services;

use App\Repositories\SoporteRepository;
use App\Mail\NuevoSoporteEmail;
use Illuminate\Support\Facades\Mail;

class SoporteService
{
    protected $soporteRepository;

    public function __construct(SoporteRepository $soporteRepository)
    {
        $this->soporteRepository = $soporteRepository;
    }

    public function createSoporte(array $data)
    {
        $soporte = $this->soporteRepository->create($data);

        return $soporte;
    }

      public function cerrarSoportesAnterioresAFecha($fecha)
    {
        return $this->soporteRepository->cerrarAnterioresAFecha($fecha);
    }
}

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

        // Cargar usuario con rol
        $usuario = \App\Models\Usuario::with('rol')->find($soporte->usuario_id);

        // Mail::to('anacabrerallorente11@gmail.com')->send(new NuevoSoporteEmail($soporte, $usuario, 'emails.nuevo_soporte_admin', 'Nuevo soporte'));
        return $soporte;
    }
}

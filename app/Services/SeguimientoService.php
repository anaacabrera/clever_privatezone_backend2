<?php

namespace App\Services;

use App\Repositories\SeguimientoRepository;
use App\Models\Soporte;
use App\Mail\NuevoSeguimientoEmail;
use Illuminate\Support\Facades\Mail;

class SeguimientoService
{
    protected $seguimientoRepository;

    public function __construct(SeguimientoRepository $seguimientoRepository)
    {
        $this->seguimientoRepository = $seguimientoRepository;
    }

    public function createSeguimiento(array $data)
    {
        $seguimiento = $this->seguimientoRepository->create($data);

        // Cargar usuario con rol
        $usuario = \App\Models\Usuario::with('rol')->find($seguimiento->usuario_id);
        $rol = $usuario ? $usuario->rol : null;

        // Buscar el soporte usando soporte_id
        $soporte = Soporte::find($seguimiento->soporte_id);

        if ($soporte) {
            if ($usuario && $usuario->rol && $usuario->rol->nombre === 'Admin') {
                $soporte->pendingRespuesta = 1;
            } else {
                $soporte->pendingRespuesta = 0;
            }
            $soporte->save();
        }

        return $seguimiento;
    }
}

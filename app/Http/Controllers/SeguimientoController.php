<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SeguimientoService;

class SeguimientoController extends Controller
{
    protected $seguimientoService;

    public function __construct(SeguimientoService $seguimientoService)
    {
        $this->seguimientoService = $seguimientoService;
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['usuario_id'] = auth()->id(); // Asigna el usuario autenticado

        $seguimiento = $this->seguimientoService->createSeguimiento($data);

        return response()->json([
            'success' => true,
            'data' => $seguimiento,
            'message' => 'Seguimiento creado correctamente'
        ]);
    }
}
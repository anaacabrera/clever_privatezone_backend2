<?php

namespace App\Http\Controllers;

use App\Http\Resources\SoporteResource;
use Illuminate\Http\Request;
use App\Services\SoporteService;

class SoporteController extends Controller
{
    protected $soporteService;

    public function __construct(SoporteService $soporteService)
    {
        $this->soporteService = $soporteService;
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['usuario_id'] = auth()->id(); // Asigna el usuario autenticado

        $soporte = $this->soporteService->createSoporte($data);

        return response()->json([
            'success' => true,
            'data' => new SoporteResource($soporte),
            'message' => 'Soporte creado correctamente'
        ]);
    }

     public function cerrarAnterioresAFecha(Request $request)
    {
        $request->validate([
            'fecha_corte' => 'required|date',
        ]);

        $total = $this->soporteService->cerrarSoportesAnterioresAFecha(
            $request->input('fecha_corte')
        );

        return response()->json([
            'success' => true,
            'message' => "Soportes cerrados correctamente",
            'total_cerrados' => $total
        ]);
    }
}
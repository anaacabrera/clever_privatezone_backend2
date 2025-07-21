<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SugerenciaService;
use App\Http\Resources\SugerenciaResource;

class SugerenciaController extends Controller
{
    protected $sugerenciaService;

    public function __construct(SugerenciaService $sugerenciaService)
    {
        $this->sugerenciaService = $sugerenciaService;
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['usuario_id'] = auth()->id();

        $sugerencia = $this->sugerenciaService->createSugerencia($data);

        return response()->json([
            'success' => true,
            'data' => new SugerenciaResource($sugerencia),
            'message' => 'Sugerencia creada correctamente'
        ]);
    }

    public function votar($id, Request $request)
    {
        $request->validate([
            'votado' => 'required|boolean'
        ]);

        $userId = auth()->id();
        $sugerencia = $this->sugerenciaService->votar($id, $userId, $request->input('votado'));

        return response()->json([
            'success' => true,
            'message' => $request->input('votado') ? __('Voto registrado') : __('Voto eliminado'),
            'sugerencia' => new SugerenciaResource($sugerencia)
        ]);
    }
}
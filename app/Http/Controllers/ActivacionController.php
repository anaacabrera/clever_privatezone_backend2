<?php

namespace App\Http\Controllers;

use App\Services\ActivacionService;
use App\Http\Resources\ActivacionResource;
use Illuminate\Http\Request;

class ActivacionController extends Controller
{
    protected $activacionService;

    public function __construct(ActivacionService $activacionService)
    {
        $this->activacionService = $activacionService;
    }

    // Listar todas las activaciones
    public function index()
    {
        $activaciones = $this->activacionService->getAllActivaciones();
        return view('activaciones.index', compact('activaciones'));
    }

    // Mostrar detalles de una activación específica
    public function show($id)
    {
        $activacion = $this->activacionService->getActivacionById($id);
        return new ActivacionResource($activacion);
    }

    // Crear una nueva activación
    public function store(Request $request)
    {
        // $validated = $request->validate([
        //     'idInstalacion' => 'required|string',
        //     'descripcion' => 'required|string',
        //     'aplicacion_id' => 'required|integer|exists:aplicaciones,id',
        //     // otras validaciones
        // ]);

        $activacion = $this->activacionService->createActivacion($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Activación creada exitosamente',
            'data' => new ActivacionResource($activacion),
        ]);
    }

    // Actualizar una activación
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'codigo' => 'required|string|max:255',
            'fecha_activacion' => 'required|date',
            // otras validaciones
        ]);

        $activacion = $this->activacionService->updateActivacion($id, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Activación actualizada',
            'activacion' => new ActivacionResource($activacion),
        ]);
    }

    // Eliminar una activación
    public function destroy($id)
    {
        $this->activacionService->deleteActivacion($id);
        return response()->json([
            'success' => true,
            'message' => 'Activación eliminada',
        ]);
    }

    public function getActivacionesPorUsuario(Request $request)
    {
        $userId = $request->query('user_id');
        $appId = $request->query('appId');

        $activacionesCount = $this->activacionService->getActivacionesCountByUserAndApp($userId, $appId);

        return response()->json($activacionesCount);
    }

    public function regenerar($id)
    {
        $activacion = $this->activacionService->getActivacionById($id);

        if (!$activacion) {
            return response()->json([
                'success' => false,
                'message' => 'Activación no encontrada',
            ], 404);
        }

        $result = $this->activacionService->regenerar($activacion);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], $result['status'] ?? 400);
        }

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'data' => new ActivacionResource($result['data']),
        ], $result['status'] ?? 200);
    }
}

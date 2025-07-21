<?php
namespace App\Http\Controllers;

use App\Services\NovedadService;
use App\Http\Resources\NovedadResource;
use Illuminate\Http\Request;

class NovedadController extends Controller
{
    protected $novedadService;

    public function __construct(NovedadService $novedadService)
    {
        $this->novedadService = $novedadService;
    }

    // Listar todas las novedades
    public function index()
    {
        $novedades = $this->novedadService->getAllNovedades();
        return view('novedades.index', compact('novedades'));
    }

    // Mostrar detalles de una novedad específica
    public function show($id)
    {
        $novedad = $this->novedadService->getNovedadById($id);
        return new NovedadResource($novedad);
    }

    // Crear una nueva novedad
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            // otras validaciones
        ]);

        $novedad = $this->novedadService->createNovedad($validated);

        return response()->json([
            'success' => true,
            'message' => 'Novedad creada exitosamente',
            'novedad' => new NovedadResource($novedad),
        ]);
    }

    // Actualizar una novedad
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            // otras validaciones
        ]);

        $novedad = $this->novedadService->updateNovedad($id, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Novedad actualizada',
            'novedad' => new NovedadResource($novedad),
        ]);
    }

    // Eliminar una novedad
    public function destroy($id)
    {
        $this->novedadService->deleteNovedad($id);
        return response()->json([
            'success' => true,
            'message' => 'Novedad eliminada',
        ]);
    }
}

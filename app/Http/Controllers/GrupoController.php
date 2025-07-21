<?php
namespace App\Http\Controllers;

use App\Services\GrupoService;
use App\Http\Resources\GrupoResource;
use Illuminate\Http\Request;

class GrupoController extends Controller
{
    protected $grupoService;

    public function __construct(GrupoService $grupoService)
    {
        $this->grupoService = $grupoService;
    }

    public function index()
    {
        $grupos = $this->grupoService->getAllGrupos();
        return view('grupos.index', compact('grupos'));
    }

    public function show($id)
    {
        $grupo = $this->grupoService->getGrupoById($id);
        return $grupo;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string'
        ]);

        $grupo = $this->grupoService->createGrupo($validated);

        return response()->json([
            'success' => true,
            'message' => 'Grupo creado exitosamente',
            'grupo' => $grupo,
        ]);
    }

    // Actualizar una grupo
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            // otras validaciones
        ]);

        $grupo = $this->grupoService->updateGrupo($id, $validated);

        return response()->json([
            'success' => true,
            'message' => 'Grupo actualizado',
            'grupo' => $grupo,
        ]);
    }
    public function destroy($id)
    {
        $this->grupoService->deleteGrupo($id);
        return response()->json([
            'success' => true,
            'message' => 'Grupo eliminado',
        ]);
    }
}
